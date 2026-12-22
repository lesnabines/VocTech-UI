<?php

namespace App\Domain\Reporting;

use App\Domain\Accounting\Money as M;
use App\Models\Account;
use App\Models\JournalLine;
use App\Models\Program;

class Reports
{
    public function build(string $type, string $start, string $end, ?int $account = null): array
    {
        $lines = JournalLine::with('entry', 'account')->whereHas('entry', fn ($q) => $q->whereIn('status', ['posted', 'reversed'])->where('date', '<=', $end))->get();
        $activity = $lines->filter(fn ($l) => ! $l->entry->opening && ! $l->entry->closing && $l->entry->date >= $start);
        $balances = [];
        $movement = [];
        foreach ($lines as $l) {
            $balances[$l->account_id] = bcadd($balances[$l->account_id] ?? '0.00', bcsub($l->debit, $l->credit, 2), 2);
        }
        foreach ($activity as $l) {
            $movement[$l->account_id] = bcadd($movement[$l->account_id] ?? '0.00', bcsub($l->debit, $l->credit, 2), 2);
        }
        $accounts = Account::orderBy('code')->get();
        $rows = [];
        $headers = ['Particulars', 'Amount (PHP)'];
        $sum = function ($selected) {
            $n = '0.00';
            foreach ($selected as $l) {
                $n = bcadd($n, bcsub($l->debit, $l->credit, 2), 2);
            }

return $n;
        };
        $group = function ($label, $predicate, $source, $sign = '1') use (&$rows, $accounts) {
            $n = '0.00';
            $rows[] = [$label, ''];
            foreach ($accounts->filter($predicate) as $a) {
                $v = bcmul($source[$a->id] ?? '0.00', $sign, 2);
                if (bccomp($v, '0', 2) !== 0) {
                    $rows[] = [$a->code.' · '.$a->title, M::format($v)];
                }$n = bcadd($n, $v, 2);
            }$rows[] = ['Total '.$label, M::format($n)];

            return $n;
        };
        if ($type === 'trial') {
            $headers = ['Code', 'Account title', 'Debit (PHP)', 'Credit (PHP)'];
            $d = '0.00';
            $c = '0.00';
            foreach ($accounts as $a) {
                $v = $balances[$a->id] ?? '0.00';
                if (bccomp($v, '0', 2) === 0) {
                    continue;
                }$dr = bccomp($v, '0', 2) > 0 ? $v : '0.00';
                $cr = bccomp($v, '0', 2) < 0 ? bcsub('0', $v, 2) : '0.00';
                $rows[] = [$a->code, $a->title, M::format($dr), M::format($cr)];
                $d = bcadd($d, $dr, 2);
                $c = bcadd($c, $cr, 2);
            }$rows[] = ['', 'Total', M::format($d), M::format($c)];
            $rows[] = ['', 'Difference', M::format(bcsub($d, $c, 2)), ''];
        } elseif ($type === 'income') {
            $r = $group('Revenue', fn ($a) => $a->class === 'Revenue', $movement, '-1');
            $cost = $group('Direct costs', fn ($a) => $a->class === 'Direct Cost', $movement);
            $gross = bcsub($r, $cost, 2);
            $rows[] = ['Gross profit / (loss)', M::format($gross)];
            $tax = fn ($a) => $a->presentation === 'tax';
            $op = $group('Operating expenses', fn ($a) => $a->class === 'Operating Expense' && ! $tax($a), $movement);
            $operating = bcsub($gross, $op, 2);
            $rows[] = ['Operating income / (loss)', M::format($operating)];
            $other = $group('Other income', fn ($a) => $a->class === 'Other Income', $movement, '-1');
            $expense = $group('Other expenses', fn ($a) => $a->class === 'Other Expense' && ! $tax($a), $movement);
            $pretax = bcsub(bcadd($operating, $other, 2), $expense, 2);
            $rows[] = ['Income / (loss) before tax', M::format($pretax)];
            $taxes = $group('Income tax expense', fn ($a) => in_array($a->class, ['Operating Expense', 'Other Expense']) && $tax($a), $movement);
            $rows[] = ['Net income / (loss)', M::format(bcsub($pretax, $taxes, 2))];
        } elseif ($type === 'position') {
            $assets = '0.00';
            $liabilities = '0.00';
            foreach (['current' => 'Current', 'noncurrent' => 'Non-current'] as $k => $label) {
                $assets = bcadd($assets, $group($label.' assets', fn ($a) => $a->class === 'Asset' && $a->presentation === $k, $balances), 2);
            }
            $rows[] = ['TOTAL ASSETS', M::format($assets)];
            foreach (['current' => 'Current', 'noncurrent' => 'Non-current'] as $k => $label) {
                $liabilities = bcadd($liabilities, $group($label.' liabilities', fn ($a) => $a->class === 'Liability' && $a->presentation === $k, $balances, '-1'), 2);
            }
            $equity = $group('Equity', fn ($a) => $a->class === 'Equity', $balances, '-1');
            $profit = '0.00';
            foreach ($accounts->whereIn('class', ['Revenue', 'Direct Cost', 'Operating Expense', 'Other Income', 'Other Expense']) as $a) {
                $profit = bcsub($profit, $balances[$a->id] ?? '0.00', 2);
            }
            $rows[] = ['Unclosed earnings', M::format($profit)];
            $le = bcadd(bcadd($liabilities, $equity, 2), $profit, 2);
            $rows[] = ['TOTAL LIABILITIES AND EQUITY', M::format($le)];
            $control = $group('Unresolved clearing / control balances', fn ($a) => $a->class === 'Control', $balances);
            $rows[] = ['Reconciliation: assets + controls − liabilities and equity', M::format(bcsub(bcadd($assets, $control, 2), $le, 2))];
        } elseif ($type === 'ledger') {
            $headers = ['Date', 'Reference', 'Particulars', 'Debit', 'Credit', 'Balance (Dr − Cr)'];
            $selected = $lines->where('account_id', $account)->sortBy(fn ($l) => $l->entry->date.'-'.str_pad((string) $l->id, 16, '0', STR_PAD_LEFT));
            $running = $sum($selected->filter(fn ($l) => $l->entry->date < $start || $l->entry->opening));
            $rows[] = ['', 'Brought forward', '', '', '', M::format($running)];
            foreach ($selected->filter(fn ($l) => ! $l->entry->opening && $l->entry->date >= $start) as $l) {
                $running = bcadd($running, bcsub($l->debit, $l->credit, 2), 2);
                $rows[] = [$l->entry->date, $l->entry->reference, $l->memo ?: $l->entry->memo, M::format($l->debit), M::format($l->credit), M::format($running)];
            }
        } elseif ($type === 'cashflow') {
            $cash = $lines->filter(fn ($l) => $l->account->cash);
            $opening = $sum($cash->filter(fn ($l) => $l->entry->opening || $l->entry->date < $start));
            $rows[] = ['Opening / brought-forward cash', M::format($opening)];
            $cashActivity = $activity->filter(fn ($l) => $l->account->cash);
            foreach (['Operating', 'Investing', 'Financing', 'Internal transfer'] as $flow) {
                $rows[] = [$flow, M::format($sum($cashActivity->where('flow', $flow)))];
            }$change = $sum($cashActivity);
            $ending = $sum($cash);
            $rows[] = ['Net change', M::format($change)];
            $rows[] = ['Ending cash', M::format($ending)];
            $rows[] = ['Reconciliation difference', M::format(bcsub(bcadd($opening, $change, 2), $ending, 2))];
        } elseif ($type === 'programs') {
            $headers = ['Program', 'Revenue and other income', 'Direct costs', 'Expenses', 'Net contribution'];
            $programs = Program::orderBy('code')->get()->map(fn ($p) => [$p->id, $p->name])->all();
            $programs[] = [null, 'Unassigned'];
            foreach ($programs as [$id,$name]) {
                $ls = $activity->where('program_id', $id);
                $r = bcsub('0', $sum($ls->filter(fn ($l) => in_array($l->account->class, ['Revenue', 'Other Income']))), 2);
                $d = $sum($ls->filter(fn ($l) => $l->account->class === 'Direct Cost'));
                $e = $sum($ls->filter(fn ($l) => in_array($l->account->class, ['Operating Expense', 'Other Expense'])));
                $rows[] = [$name, M::format($r), M::format($d), M::format($e), M::format(bcsub(bcsub($r, $d, 2), $e, 2))];
            }
        } else {
            $headers = ['Date', 'Reference', 'Account', 'Debit', 'Credit', 'Program'];
            foreach ($activity->sortBy(fn ($l) => $l->entry->date) as $l) {
                $rows[] = [$l->entry->date, $l->entry->reference, $l->account->code.' '.$l->account->title, M::format($l->debit), M::format($l->credit), $l->program_id ? Program::find($l->program_id)?->code : ''];
            }
        }

        return compact('headers','rows');
    }
}
