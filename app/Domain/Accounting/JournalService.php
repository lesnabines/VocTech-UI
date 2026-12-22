<?php

namespace App\Domain\Accounting;

use App\Domain\Audit\Audit;
use App\Models\Account;
use App\Models\AccountingPeriod;
use App\Models\CostCenter;
use App\Models\JournalEntry;
use App\Models\Program;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class JournalService
{
    public function fail(string $s): never
    {
        throw ValidationException::withMessages(['journal' => $s]);
    }

    public function period(string $date): AccountingPeriod
    {
        $p = AccountingPeriod::where('start', '<=', $date)->where('end', '>=', $date)->lockForUpdate()->first();
        if (! $p || $p->closed) {
            $this->fail('The accounting period is missing or closed.');
        }

return $p;
    }

    public function validateLines(array $lines, bool $opening, bool $reversal = false): array
    {
        if (count($lines) < 2 || count($lines) > 200) {
            $this->fail('Use between 2 and 200 lines.');
        }$d = '0.00';
        $c = '0.00';
        $transfer = '0.00';
        $out = [];
        foreach ($lines as $line) {
            $a = Account::lockForUpdate()->find($line['account_id'] ?? 0);
            if (! $a || (! $a->active && ! $reversal)) {
                $this->fail('Choose an active account.');
            }
            $debit = Money::parse($line['debit'] ?? '0');
            $credit = Money::parse($line['credit'] ?? '0');
            if ((bccomp($debit, '0', 2) > 0) === (bccomp($credit, '0', 2) > 0)) {
                $this->fail('Each line must have a debit or a credit, never both.');
            }
            if ($opening && ! in_array($a->class, ['Asset', 'Liability', 'Equity', 'Control'])) {
                $this->fail('Opening balances must use balance-sheet accounts.');
            }
            $flow = $line['flow'] ?? null;
            if ($flow && ! in_array($flow, ['Operating', 'Investing', 'Financing', 'Internal transfer'])) {
                $this->fail('Invalid cash-flow classification.');
            }
            if (! $opening && $a->cash && ! $flow) {
                $this->fail('Classify each cash line for the cash-flow report.');
            }
            if ($a->cash && $flow === 'Internal transfer') {
                $transfer = bcadd($transfer, bcsub($debit, $credit, 2), 2);
            }
            foreach (['program_id' => Program::class, 'cost_center_id' => CostCenter::class] as $k => $model) {
                if (! empty($line[$k]) && ! $model::find($line[$k])) {
                    $this->fail('Invalid program or cost center.');
                }
            }
            $out[] = ['account_id' => $a->id, 'debit' => $debit, 'credit' => $credit, 'program_id' => ($line['program_id'] ?? null) ?: null, 'cost_center_id' => ($line['cost_center_id'] ?? null) ?: null, 'flow' => $flow ?: null, 'memo' => $line['memo'] ?? null];
            $d = bcadd($d, $debit, 2);
            $c = bcadd($c, $credit, 2);
        }
        if (bccomp($d, $c, 2) !== 0) {
            $this->fail('Debits and credits must match exactly.');
        }if (bccomp($transfer, '0', 2) !== 0) {
            $this->fail('Internal cash transfers must net to zero.');
        }

return $out;
    }

    public function save(array $data, ?JournalEntry $entry = null): JournalEntry
    {
        return DB::transaction(function () use ($data, $entry) {
            if ($entry) {
                $entry = JournalEntry::lockForUpdate()->findOrFail($entry->id);
                Gate::authorize('update', $entry);
                if ((int) $data['version'] !== $entry->version) {
                    $this->fail('Another change was saved. Reload this entry.');
                }
            } else {
                Gate::authorize('create', JournalEntry::class);
            }
            $this->period($data['date']);
            $opening = (bool) ($data['opening'] ?? false);
            $lines = $this->validateLines($data['lines'], $opening);
            if (JournalEntry::where('reference', $data['reference'])->when($entry, fn ($q) => $q->where('id', '!=', $entry->id))->exists()) {
                $this->fail('This entry reference already exists.');
            }
            $before = $entry?->load('lines')->toArray();
            $fields = collect($data)->only(['reference', 'date', 'payee', 'document', 'memo'])->all();
            $fields['opening'] = $opening;
            $fields['closing'] = (bool) ($data['closing'] ?? false);
            if ($opening && $fields['closing']) {
                $this->fail('An entry cannot be both opening and year-end closing.');
            }if ($fields['closing']) {
                foreach ($lines as $line) {
                    $a = Account::find($line['account_id']);
                    if (! in_array($a->class, ['Equity', 'Revenue', 'Direct Cost', 'Operating Expense', 'Other Income', 'Other Expense'])) {
                        $this->fail('Year-end closing entries can use income, expense and equity accounts only.');
                    }
                }
            }
            if ($entry) {
                $entry->update($fields + ['version' => $entry->version + 1]);
                $entry->lines()->delete();
            } else {
                $entry = JournalEntry::create($fields + ['created_by' => auth()->id(), 'status' => 'draft']);
            }
            $entry->lines()->createMany($lines);
            Audit::record('journal.saved', 'journal', $entry->id, $before, $entry->fresh('lines')->toArray());

            return $entry;
        }, 3);
    }

    public function transition(JournalEntry $entry, string $action, ?string $reason = null): void
    {
        DB::transaction(function () use ($entry, $action, $reason) {
            $e = JournalEntry::lockForUpdate()->findOrFail($entry->id);
            if (! in_array($action, ['submit', 'approve', 'post', 'reject'])) {
                abort(404);
            }
            Gate::authorize($action === 'reject' ? 'approve' : $action, $e);
            $this->period($e->date);
            $before = $e->toArray();
            $this->validateLines($e->lines->toArray(), $e->opening, (bool) $e->reverses_id);
            if ($action === 'reject') {
                if (! $reason) {
                    $this->fail('Enter a reason for returning the entry.');
                }$e->status = 'draft';
            } elseif ($action === 'submit') {
                $e->status = 'submitted';
            } elseif ($action === 'approve') {
                $e->status = 'approved';
                $e->approved_by = auth()->id();
                $e->approved_at = now();
            } else {
                if ($e->approved_by === $e->created_by) {
                    $this->fail('The maker cannot approve their own entry.');
                }
                if ($e->reverses_id) {
                    $original = JournalEntry::lockForUpdate()->findOrFail($e->reverses_id);
                    if ($original->status !== 'posted') {
                        $this->fail('Original is not available for reversal.');
                    }$old = $original->toArray();
                    $original->update(['status' => 'reversed', 'version' => $original->version + 1]);
                    Audit::record('journal.reversed', 'journal', $original->id, $old, $original->toArray(), $e->reason);
                }
                $e->status = 'posted';
                $e->posted_at = now();
            }
            $e->version++;
            $e->save();
            Audit::record('journal.'.$action, 'journal', $e->id, $before, $e->toArray(), $reason);
        }, 3);
    }


    public function void(JournalEntry $entry,string $reason):void {
        DB::transaction(function()use($entry,$reason){$e=JournalEntry::lockForUpdate()->findOrFail($entry->id);Gate::authorize('void',$e);if(strlen(trim($reason))<5)$this->fail('Give a reason for voiding this draft.');$before=$e->toArray();$e->update(['status'=>'voided','cancelled_reverses_id'=>$e->reverses_id,'reverses_id'=>null,'reason'=>$reason,'version'=>$e->version+1]);Audit::record('journal.voided','journal',$e->id,$before,$e->toArray(),$reason);},3);
    }

    public function reverse(JournalEntry $entry, array $data): JournalEntry
    {
        return DB::transaction(function () use ($entry, $data) {
            $e = JournalEntry::lockForUpdate()->findOrFail($entry->id);
            Gate::authorize('reverse', $e);
            $this->period($data['date']);
            if (JournalEntry::where('reverses_id', $e->id)->exists()) {
                $this->fail('A reversal already exists for this entry.');
            }
            if (JournalEntry::where('reference', $data['reference'])->exists()) {
                $this->fail('This reference is already used.');
            }
            $r = JournalEntry::create(['reference' => $data['reference'], 'date' => $data['date'], 'payee' => $e->payee, 'document' => $e->document, 'memo' => 'Reversal of '.$e->reference, 'opening' => $e->opening, 'closing' => $e->closing, 'created_by' => auth()->id(), 'reverses_id' => $e->id, 'reason' => $data['reason']]);
            foreach ($e->lines as $l) {
                $r->lines()->create(collect($l->toArray())->except(['id', 'journal_entry_id'])->merge(['debit' => $l->credit, 'credit' => $l->debit])->all());
            }
            Audit::record('journal.reversal_created','journal',$r->id,null,$r->load('lines')->toArray(),$data['reason']);

            return $r;
        }, 3);
    }
}
