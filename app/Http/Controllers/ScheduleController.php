<?php
namespace App\Http\Controllers;
use App\Models\{SupportRecord,Account,Program,CostCenter};
use App\Domain\Accounting\{Schedules,Money};
use App\Domain\Audit\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Gate,DB};
class ScheduleController extends Controller {
 public function index(Request $request,string $kind,Schedules $service){
  abort_unless(isset(Schedules::TITLES[$kind]),404);$records=SupportRecord::where('kind',$kind)->orderBy('reference')->get();$headers=['Reference','As of'];foreach(Schedules::fields($kind) as [$key,$label,$type])$headers[]=$label;$rows=[];$calculations=[];
  foreach($records as $r){$calc=$service->calculate($r);$calculations[$r->id]=$calc;$row=[$r->reference,$r->as_of];foreach(Schedules::fields($kind) as [$key,$label,$type])$row[]=in_array($type,['money','signed'])?Money::format($r->data[$key]):$r->data[$key];foreach($calc as $v)$row[]=Money::format($v);$rows[]=$row;}
  if($records->isNotEmpty())foreach(array_keys($calculations[$records->first()->id]) as $key)$headers[]=ucwords(str_replace('_',' ',$key));
  $reconciliation=[];if(in_array($kind,['ar','ap']))foreach($records->groupBy(fn($r)=>$r->as_of.'|'.$r->data['account']) as $group){$r=$group->first();$balance='0.00';foreach($group as $item)$balance=bcadd($balance,$calculations[$item->id]['outstanding'],2);$gl=$service->ledger($r->data['account'],$r->as_of);if($kind==='ap')$gl=bcsub('0',$gl,2);$reconciliation[]=[$r->as_of,$r->data['account'],Money::format($balance),Money::format($gl),Money::format(bcsub($balance,$gl,2))];}
  Audit::record($request->input('export')==='csv'?'schedule.export':'schedule.view',$kind,null,null,['records'=>$records->count()]);
  if($request->input('export')==='csv')return response()->streamDownload(function()use($headers,$rows,$kind){$f=fopen('php://output','w');fwrite($f,"\xEF\xBB\xBF");foreach([[config('accounting.company')],[Schedules::TITLES[$kind]],['Current saved manual records; individual as-of dates apply'],$headers,...$rows] as $row)fputcsv($f,array_map(fn($v)=>preg_match('/^[=+@\-\t\r]/',(string)$v)?"'".$v:$v,$row),',','"','');fclose($f);},'Voctech_'.$kind.'.csv');
  return view('schedules.index',compact('kind','records','headers','rows','reconciliation','calculations')+['title'=>Schedules::TITLES[$kind]]);
 }
 public function form(string $kind,?SupportRecord $record=null){abort_unless(isset(Schedules::TITLES[$kind]),404);Gate::authorize('schedules');if($record)abort_unless($record->kind===$kind,404);return view('schedules.form',['kind'=>$kind,'record'=>$record??new SupportRecord,'fields'=>Schedules::fields($kind),'title'=>Schedules::TITLES[$kind],'accounts'=>Account::orderBy('title')->get(),'programs'=>Program::all(),'centers'=>CostCenter::all()]);}
 public function save(Request $r,string $kind,Schedules $service,?SupportRecord $record=null){abort_unless(isset(Schedules::TITLES[$kind]),404);$service->save($kind,$r->all(),$record);return redirect('/schedules/'.$kind)->with('status','Schedule saved. No journal entry was posted.');}
 public function delete(Request $r,string $kind,SupportRecord $record){Gate::authorize('schedules');abort_unless($record->kind===$kind,404);$d=$r->validate(['reason'=>'required|string|min:5|max:2000','version'=>'required|integer']);DB::transaction(function()use($record,$d,$kind){$record=SupportRecord::lockForUpdate()->findOrFail($record->id);abort_unless($record->version===(int)$d['version'],409);Audit::record('schedule.deleted',$kind,$record->id,$record->toArray(),null,$d['reason']);$record->delete();});return redirect('/schedules/'.$kind)->with('status','Manual schedule record removed; its prior values remain in the audit trail.');}
}
