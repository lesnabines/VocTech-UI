<?php
namespace App\Domain\Accounting;
use App\Models\{Account,Program,CostCenter,SupportRecord,JournalLine};
use App\Domain\Audit\Audit;
use Illuminate\Support\Facades\{DB,Gate};
use Illuminate\Validation\ValidationException;
class Schedules {
 const TITLES=['ppe'=>'PPE Register','ar'=>'Receivables','ap'=>'Payables','fund'=>'Fund Controls','bank'=>'Bank Reconciliation'];
 public static function fields(string $kind):array {
  $common=[['name','Description / name','text'],['account','Account code','account']];
  return match($kind){
   'ppe'=>[['name','Asset description','text'],['category','Category','text'],['date','Acquisition date','date'],['cost','Opening cost','money'],['additions','Additions','money'],['disposals','Disposals at cost','money'],['residual','Residual value','money'],['life','Useful life (years)','integer'],['months','Months depreciated (0–12)','integer'],['accum','Opening accumulated depreciation','money'],['disposalAccum','Accumulated depreciation on disposals','money'],['custodian','Location / custodian','text'],['program','Program','program'],['center','Cost center','center'],['remarks','Remarks','text']],
   'ar','ap'=>[...$common,['date','Transaction date','date'],['program','Program','program'],['original','Original amount','money'],['paid','Collections / payments','money'],['adjustment','Adjustments reducing balance (+/−)','signed'],['remarks','Remarks','text']],
   'fund'=>[...$common,['authorized','Authorized fund','money'],['count','Cash counted','money'],['receipts','Unreplenished supported receipts','money'],['remarks','Remarks','text']],
   'bank'=>[...$common,['statement','Statement ending balance (+/−)','signed'],['bankAdjust','Other bank adjustments (+/−)','signed'],['bookAdjust','Unposted book adjustments (+/−)','signed'],['remarks','Remarks','text']],
   default=>throw new \InvalidArgumentException('Unknown schedule')
  };
 }
 private function fail(string $message):never{throw ValidationException::withMessages(['schedule'=>$message]);}
 public function validate(string $kind,array $data):array {
  $out=[];
  foreach(self::fields($kind) as [$key,$label,$type]){
   $v=$data[$key]??'';
   if(in_array($type,['money','signed'])){$v=$v===''?'0.00':$v;$negative=$type==='signed'&&is_string($v)&&str_starts_with($v,'-');$out[$key]=Money::parse($negative?substr($v,1):$v);if($negative)$out[$key]=bcsub('0',$out[$key],2);}
   elseif($type==='integer'){$out[$key]=validator([$key=>$v],[$key=>'required|integer|min:0|max:1000'])->validate()[$key];}
   else{$out[$key]=validator([$key=>$v],[$key=>($key==='name'?'required':'nullable').'|string|max:1000'.($type==='date'?'|date_format:Y-m-d':'')])->validate()[$key]??'';}
   if($type==='account'){$a=Account::where('code',$out[$key])->first();if(!$a)$this->fail('Select a valid account.');if(($kind==='ar'&&$a->class!=='Asset')||($kind==='ap'&&$a->class!=='Liability')||(in_array($kind,['fund','bank'])&&!$a->cash))$this->fail('Account does not match this schedule type.');}
   if($type==='program'&&$out[$key]&&!Program::where('code',$out[$key])->exists())$this->fail('Unknown program.');
   if($type==='center'&&$out[$key]&&!CostCenter::where('code',$out[$key])->exists())$this->fail('Unknown cost center.');
  }
  if($kind==='ppe'){
   if($out['life']<1||$out['months']>12)$this->fail('Useful life must be at least one year; months must be 0–12.');
   $v=$this->ppe($out);if(bccomp($v['cost'],'0',2)<0||bccomp($out['residual'],$v['cost'],2)>0||bccomp($v['accumulated'],'0',2)<0||bccomp($v['nbv'],$out['residual'],2)<0)$this->fail('Review asset cost, residual value, disposals and accumulated depreciation.');
  }
  if($kind==='bank'){
   $items=$data['items']??[];validator(['items'=>$items],['items'=>'array|max:500','items.*.type'=>'required|in:Deposit in Transit,Outstanding Check','items.*.ref'=>'required|string|max:80','items.*.date'=>'required|date_format:Y-m-d','items.*.amount'=>'required|string','items.*.remarks'=>'nullable|string|max:255'])->validate();$out['items']=[];
   foreach($items as $i){$i['amount']=Money::parse($i['amount']);if(bccomp($i['amount'],'0',2)<=0)$this->fail('Reconciling items must be positive.');$out['items'][]=collect($i)->only(['type','ref','date','amount','remarks'])->all();}
  }
  return $out;
 }
 public function save(string $kind,array $input,?SupportRecord $record=null):SupportRecord {
  Gate::authorize('schedules');
  return DB::transaction(function()use($kind,$input,$record){
   $validated=validator($input,['reference'=>'required|string|max:80','as_of'=>'required|date_format:Y-m-d','version'=>'sometimes|integer|min:1','data'=>'required|array'])->validate();
   $r=$record?SupportRecord::lockForUpdate()->findOrFail($record->id):null;
   if($r&&($r->kind!==$kind||(int)($input['version']??0)!==$r->version))$this->fail('This record changed. Reload before saving.');
   if(SupportRecord::where('kind',$kind)->where('reference',$input['reference'])->when($r,fn($q)=>$q->where('id','!=',$r->id))->exists())$this->fail('Reference already exists in this schedule.');
   $data=$this->validate($kind,$input['data']);
   if($kind==='bank')foreach($data['items'] as $item)if($item['date']>$input['as_of'])$this->fail('Reconciling item dates cannot be after the reconciliation date.');
   if(isset($data['account'])){$a=Account::where('code',$data['account'])->first();if(!$a->active&&(!$r||($r->data['account']??null)!==$data['account']))$this->fail('Reactivate this account before using it for a new schedule record.');}
   $before=$r?->toArray();$fields=['kind'=>$kind,'reference'=>$input['reference'],'as_of'=>$input['as_of'],'data'=>$data];
   if($r)$r->update($fields+['version'=>$r->version+1]);else $r=SupportRecord::create($fields);
   Audit::record('schedule.saved',$kind,$r->id,$before,$r->toArray());return $r;
  },3);
 }
 public function ppe(array $d):array {
  $cost=bcsub(bcadd($d['cost'],$d['additions'],2),$d['disposals'],2);
  $base=bcsub($cost,$d['residual'],2);$annual=bcdiv(bccomp($base,'0',2)<0?'0':$base,(string)max(1,(int)$d['life']),8);
  $calculated=bcdiv(bcmul($annual,(string)$d['months'],8),'12',8);$remaining=bcsub($base,$d['accum'],2);if(bccomp($remaining,'0',2)<0)$remaining='0.00';
  $current=bccomp($calculated,$remaining,8)>0?$remaining:bcadd($calculated,'0.005',2);
  $accumulated=bcsub(bcadd($d['accum'],$current,2),$d['disposalAccum'],2);$nbv=bcsub($cost,$accumulated,2);
  return ['cost'=>$cost,'annual'=>bcadd($annual,'0.005',2),'current'=>$current,'accumulated'=>$accumulated,'nbv'=>$nbv];
 }
 public function ledger(string $code,string $date):string {
  $a=Account::where('code',$code)->first();$v='0.00';if(!$a)return $v;
  $lines=JournalLine::where('account_id',$a->id)->whereHas('entry',fn($q)=>$q->whereIn('status',['posted','reversed'])->where('date','<=',$date))->get();foreach($lines as $l)$v=bcadd($v,bcsub($l->debit,$l->credit,2),2);return $v;
 }
 public function calculate(SupportRecord $r):array {
  $d=$r->data;$kind=$r->kind;
  if($kind==='ppe')return $this->ppe($d);
  if(in_array($kind,['ar','ap']))return ['outstanding'=>bcsub(bcsub($d['original'],$d['paid'],2),$d['adjustment'],2)];
  $gl=$this->ledger($d['account'],$r->as_of);
  if($kind==='fund'){$accountability=bcadd($d['count'],$d['receipts'],2);return ['accountability'=>$accountability,'short_or_over'=>bcsub($d['authorized'],$accountability,2),'ledger'=>$gl,'authorized_less_ledger'=>bcsub($d['authorized'],$gl,2)];}
  $deposits='0.00';$checks='0.00';foreach($d['items'] as $i){if($i['type']==='Deposit in Transit')$deposits=bcadd($deposits,$i['amount'],2);else $checks=bcadd($checks,$i['amount'],2);}
  $bank=bcadd(bcsub(bcadd($d['statement'],$deposits,2),$checks,2),$d['bankAdjust'],2);$book=bcadd($gl,$d['bookAdjust'],2);
  return ['deposits_in_transit'=>$deposits,'outstanding_checks'=>$checks,'ledger'=>$gl,'adjusted_bank'=>$bank,'adjusted_book'=>$book,'difference'=>bcsub($bank,$book,2)];
 }
}
