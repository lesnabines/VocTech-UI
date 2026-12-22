<?php

namespace App\Domain\Accounting;

use App\Domain\Audit\Audit;
use App\Http\Requests\JournalRequest;
use App\Models\Account;
use App\Models\CostCenter;
use App\Models\Program;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class LegacyImport
{
    public function run(string $json, ?string $asOf = null): int
    {
        Gate::authorize('admin');
        $fail = fn ($s) => throw ValidationException::withMessages(['backup' => $s]);
        try {
            $source = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            $fail('Invalid JSON file.');
        }
        if (($source['schema'] ?? null) !== 1 || ! is_array($source['entries'] ?? null) || ! is_array($source['accounts'] ?? null)) {
            $fail('Use a schema 1 backup from the original Voctech app.');
        }
        if (count($source['entries']) > 5000) {
            $fail('Import at most 5,000 entries per rehearsal.');
        }
        validator($source, ['accounts' => 'array|max:5000', 'accounts.*.code' => 'required|string', 'accounts.*.title' => 'required|string', 'accounts.*.cls' => 'required|string', 'accounts.*.section' => 'required|string', 'entries.*.id' => 'required|string|max:80', 'entries.*.date' => 'required|date_format:Y-m-d', 'entries.*.memo' => 'nullable|string|max:4000', 'entries.*.lines' => 'required|array|min:2|max:200', 'entries.*.lines.*' => 'required|array', 'entries.*.opening' => 'sometimes|boolean'])->validate();
        $hash = hash('sha256', $json);

        return DB::transaction(function () use ($source, $hash, $fail, $asOf) {
            if (DB::table('import_batches')->where('sha256', $hash)->exists()) {
                $fail('This backup has already been imported.');
            }
            foreach ($source['accounts'] as $old) {
                $a = Account::where('code', $old['code'] ?? '')->first();
                if (! $a || $a->title !== ($old['title'] ?? null) || $a->class !== ($old['cls'] ?? null) || $a->cash !== (($old['cash'] ?? 'No') === 'Yes') || $a->section !== ($old['section'] ?? null)) {
                    $fail('Account definitions differ. Reconcile the chart of accounts before importing.');
                }
            }
            $service = new JournalService;
            $count = 0;
            foreach ($source['entries'] as $old) {
                $lines = [];
                foreach ($old['lines'] ?? [] as $l) {
                    foreach (['debit', 'credit'] as $k) {
                        if (! is_int($l[$k] ?? null) || $l[$k] < 0 || $l[$k] > 9007199254740991) {
                            $fail('Legacy amounts must be nonnegative integer centavos.');
                        }
                    }
                    $program = empty($l['program']) ? null : Program::where('code', $l['program'])->first();
                    $center = empty($l['center']) ? null : CostCenter::where('code', $l['center'])->first();
                    if ((! empty($l['program']) && ! $program) || (! empty($l['center']) && ! $center)) {
                        $fail('Unknown program or cost center.');
                    }
                    $lines[] = ['account_id' => Account::where('code', $l['account'] ?? '')->value('id'), 'debit' => bcdiv((string) $l['debit'], '100', 2), 'credit' => bcdiv((string) $l['credit'], '100', 2), 'program_id' => $program?->id, 'cost_center_id' => $center?->id, 'flow' => $l['flow'] ?? null, 'memo' => $l['memo'] ?? null];
                }
                $data = ['reference' => $old['id'] ?? '', 'date' => $old['date'] ?? '', 'memo' => ($old['memo'] ?? '') ?: 'Imported legacy entry', 'payee' => $old['payee'] ?? null, 'document' => $old['doc'] ?? null, 'opening' => $old['opening'] ?? false, 'lines' => $lines];
                validator($data, (new JournalRequest)->rules())->validate();
                $service->save($data);
                $count++;
            }

            $schedules = new Schedules;
            $scheduleCount = 0;
            $date = $asOf;
            $convert = function ($value) use ($fail) {if(!is_int($value)||abs($value)>9007199254740991)$fail('Schedule money must use integer centavos.');return bcdiv((string)$value,'100',2);};
            foreach (['ppe','ar','ap'] as $kind) {
                foreach ($source[$kind] ?? [] as $old) {
                    if(!$date)$fail('Enter the verified as-of date for legacy supporting schedules.');
                    $data = $old;
                    $data['name'] = $kind==='ppe' ? ($old['description']??'') : ($old['name']??'');
                    foreach(Schedules::fields($kind) as [$key,$label,$type])if(in_array($type,['money','signed']))$data[$key]=$convert($old[$key]??0);
                    $schedules->save($kind,['reference'=>$old['id']??'','as_of'=>$date,'data'=>$data]);$scheduleCount++;
                }
            }
            foreach($source['funds']??[] as $code=>$old){
                if(!array_filter($old,fn($v)=>$v!==0))continue;
                if(!$date)$fail('Enter the verified as-of date for legacy fund counts.');
                $data=['name'=>Account::where('code',(string)$code)->value('title')??'Fund','account'=>(string)$code,'remarks'=>'Imported legacy fund count'];
                foreach(['authorized','count','receipts'] as $key)$data[$key]=$convert($old[$key]??0);
                $schedules->save('fund',['reference'=>'LEGACY-FUND-'.$code,'as_of'=>$date,'data'=>$data]);$scheduleCount++;
            }
            $old=$source['bank']??[];
            if(!empty($old['statement'])||!empty($old['bankAdjust'])||!empty($old['bookAdjust'])||!empty($old['items'])){
                $data=['name'=>'Imported bank reconciliation','account'=>(string)($old['account']??''),'remarks'=>'Imported from legacy backup','items'=>[]];
                foreach(['statement','bankAdjust','bookAdjust'] as $key)$data[$key]=$convert($old[$key]??0);
                foreach($old['items']??[] as $i){$i['amount']=$convert($i['amount']);$data['items'][]=$i;}
                $schedules->save('bank',['reference'=>'LEGACY-BANK-'.($old['date']??''),'as_of'=>$old['date']??'','data'=>$data]);$scheduleCount++;
            }
            Audit::record('legacy.schedules_imported','import',$hash,null,['records'=>$scheduleCount,'as_of'=>$asOf]);
            DB::table('import_batches')->insert(['sha256' => $hash, 'entries' => $count, 'actor_id' => auth()->id(), 'created_at' => now()]);
            Audit::record('legacy.imported', 'import', $hash, null, ['draft_entries' => $count]);

            return $count;
        }, 3);
    }
}
