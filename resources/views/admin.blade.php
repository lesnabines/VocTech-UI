<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>VocTech Accounting</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>:root{
  --bg:#040c0d;--bg2:#071416;--card:#0b191b;--card2:#0f2326;--line:rgba(45,212,212,.15);--line2:rgba(255,255,255,.07);
  --text:#e9f5f5;--muted:#8aa5a8;--accent:#2dd4d4;--accent2:#14a8b0;--accent-ink:#031416;
  --danger:#f87171;--warn:#fbbf24;--ok:#34d399;--info:#60a5fa;
  --radius:14px;--font:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;--mono:'Courier New',Courier,monospace;
}
*{box-sizing:border-box}
html,body{margin:0;min-height:100%}
body{font-family:var(--font);color:var(--text);background:var(--bg);font-size:15px;line-height:1.5;-webkit-font-smoothing:antialiased}
body::before{content:"";position:fixed;inset:0;z-index:-1;background:
  radial-gradient(900px 420px at 50% -8%,rgba(45,212,212,.20),transparent 70%),
  repeating-linear-gradient(115deg,rgba(255,255,255,.012) 0 2px,transparent 2px 14px),
  linear-gradient(180deg,#061a1c 0%,#040c0d 60%)}
a{color:var(--accent);text-decoration:none}
button,input,select,textarea{font:inherit;color:inherit}
h1,h2,h3{margin:0;line-height:1.2}
.mono{font-family:var(--mono)}
.muted{color:var(--muted)}
.small{font-size:13px}
.right{text-align:right}
.hidden{display:none!important}

.app{display:grid;grid-template-columns:260px 1fr;min-height:100vh}
.side{position:sticky;top:0;height:100vh;overflow:auto;padding:26px 18px;background:linear-gradient(180deg,rgba(6,24,26,.96),rgba(4,12,13,.98));border-right:1px solid var(--line)}
.brand{padding:0 10px 22px;border-bottom:1px solid var(--line2);margin-bottom:16px}
.brand .logo{display:flex;align-items:center;gap:10px}
.brand .mark{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:grid;place-items:center;box-shadow:0 0 22px rgba(45,212,212,.35)}
.brand .mark svg{width:18px;height:18px;stroke:#031416;fill:none;stroke-width:2}
.brand b{font-family:var(--mono);font-size:17px;letter-spacing:.2px}
.brand .sub{font-size:11px;letter-spacing:.22em;color:var(--accent);margin-top:10px}
.brand .by{font-size:12px;color:var(--muted);margin-top:8px}
.brand .by span{color:var(--accent)}
.nav{display:flex;flex-direction:column;gap:2px}
.nav a{display:block;padding:10px 14px;border-radius:10px;color:#b8d0d2;font-weight:500;border:1px solid transparent;transition:.15s}
.nav a:hover{background:rgba(45,212,212,.07);color:#fff}
.nav a.on{background:linear-gradient(90deg,rgba(45,212,212,.18),rgba(45,212,212,.04));color:#fff;border-color:var(--line);box-shadow:inset 3px 0 0 var(--accent)}
.nav .sep{height:1px;background:var(--line2);margin:10px 6px}
.main{padding:26px 36px 60px;min-width:0;max-width:1320px;width:100%}
.topbar{display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-bottom:6px;flex-wrap:wrap}
.chip{display:inline-flex;align-items:center;gap:9px;padding:5px 14px 5px 6px;border:1px solid var(--line);border-radius:999px;background:rgba(255,255,255,.03)}
.chip .av{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));color:var(--accent-ink);font-weight:700;display:grid;place-items:center;font-size:13px}
.chip .who{line-height:1.15;font-size:13px}
.chip .who small{display:block;color:var(--muted);font-size:11px}
.pagehead{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;margin:14px 0 24px;flex-wrap:wrap}
.eyebrow{font-size:11px;letter-spacing:.2em;text-transform:uppercase;color:var(--accent);margin-bottom:6px}
.pagehead h1{font-size:30px;font-weight:700;letter-spacing:-.01em}
.pagehead p{margin:6px 0 0;color:var(--muted)}
.pill{display:inline-block;padding:4px 12px;border-radius:999px;font-size:12px;background:rgba(45,212,212,.1);border:1px solid var(--line);color:var(--accent)}

.card{background:linear-gradient(180deg,rgba(15,35,38,.72),rgba(10,24,26,.72));border:1px solid var(--line);border-radius:var(--radius);padding:22px;backdrop-filter:blur(6px)}
.card h2{font-size:17px;margin-bottom:4px}
.card .hint{color:var(--muted);font-size:13px;margin:0 0 14px}
.grid{display:grid;gap:16px}
.g4{grid-template-columns:repeat(4,1fr)}.g3{grid-template-columns:repeat(3,1fr)}.g2{grid-template-columns:repeat(2,1fr)}
.stack{display:flex;flex-direction:column;gap:16px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 18px;border-radius:10px;border:1px solid var(--line);background:rgba(255,255,255,.04);cursor:pointer;font-weight:600;transition:.15s;font-size:14px}
.btn:hover{background:rgba(45,212,212,.1);border-color:rgba(45,212,212,.4)}
.btn.primary{background:linear-gradient(180deg,#19b9c2,#0f9aa3);border-color:transparent;color:#021214;box-shadow:0 6px 22px rgba(20,168,176,.28)}
.btn.primary:hover{filter:brightness(1.1)}
.btn.danger{color:var(--danger);border-color:rgba(248,113,113,.35)}
.btn.danger:hover{background:rgba(248,113,113,.1)}
.btn.sm{padding:6px 12px;font-size:13px;border-radius:8px}
.btn:disabled{opacity:.45;cursor:not-allowed}
.icon-btn{border:0;background:transparent;color:var(--muted);cursor:pointer;font-size:20px;line-height:1;padding:4px 8px;border-radius:8px}
.icon-btn:hover{color:var(--danger);background:rgba(248,113,113,.1)}
.row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.row.between{justify-content:space-between}

.hero{padding:34px;border-radius:20px;border:1px solid var(--line);background:linear-gradient(135deg,rgba(45,212,212,.16),rgba(20,168,176,.05) 55%,rgba(4,12,13,.2));margin-bottom:18px;position:relative;overflow:hidden}
.hero::after{content:"";position:absolute;right:-80px;top:-80px;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(45,212,212,.22),transparent 70%)}
.hero h2{font-size:38px;line-height:1.12;margin:10px 0 14px;letter-spacing:-.02em}
.hero h2 span{color:var(--accent)}
.hero p{color:#bcd3d5;max-width:620px;margin:0 0 22px}
.stat{cursor:pointer;transition:.15s;display:block;color:inherit}
.stat:hover{border-color:rgba(45,212,212,.45);transform:translateY(-2px)}
.stat .lbl{color:var(--muted);font-size:13px}
.stat .num{font-size:38px;font-weight:700;margin-top:6px;letter-spacing:-.02em}
.stat .num.accent{color:var(--accent)}

.tablewrap{overflow-x:auto;border:1px solid var(--line2);border-radius:12px}
table{width:100%;border-collapse:collapse;font-size:14px}
th{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);text-align:left;padding:11px 14px;background:rgba(255,255,255,.025);white-space:nowrap}
td{padding:11px 14px;border-top:1px solid var(--line2);vertical-align:top}
tr.click{cursor:pointer}
tr.click:hover td{background:rgba(45,212,212,.05)}
td.num,th.num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
tr.total td{font-weight:700;background:rgba(45,212,212,.06);border-top:1px solid var(--line)}
tr.group td{font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);background:rgba(255,255,255,.02);font-weight:600}
.empty{padding:34px 12px;text-align:center;color:var(--muted)}

.badge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;border:1px solid;white-space:nowrap}
.b-draft{color:#9db6b8;border-color:rgba(157,182,184,.4);background:rgba(157,182,184,.08)}
.b-await{color:var(--warn);border-color:rgba(251,191,36,.4);background:rgba(251,191,36,.08)}
.b-ready{color:var(--info);border-color:rgba(96,165,250,.4);background:rgba(96,165,250,.08)}
.b-posted,.b-open,.b-active{color:var(--ok);border-color:rgba(52,211,153,.4);background:rgba(52,211,153,.08)}
.b-closed,.b-off{color:var(--danger);border-color:rgba(248,113,113,.4);background:rgba(248,113,113,.08)}
.b-role{color:var(--accent);border-color:var(--line);background:rgba(45,212,212,.08)}

label.f{display:block;font-size:13px;font-weight:500;margin-bottom:6px;color:#cfe3e4}
.field{margin-bottom:14px}
input[type=text],input[type=password],input[type=date],input[type=month],input[type=email],select,textarea,input:not([type]){width:100%;padding:10px 12px;border-radius:10px;border:1px solid var(--line2);background:rgba(0,0,0,.35);outline:none;transition:.15s}
input:focus,select:focus,textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(45,212,212,.15)}
select option{background:#0b1b1d}
textarea{min-height:110px;resize:vertical;font-family:var(--mono);font-size:13px}
input[type=file]{font-size:13px;color:var(--muted)}
.cols2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.cols3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px}
.tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px}
.tab{padding:8px 15px;border-radius:999px;border:1px solid var(--line2);background:transparent;cursor:pointer;font-size:13px;font-weight:500;color:#b8d0d2}
.tab:hover{border-color:var(--line)}
.tab.on{background:rgba(45,212,212,.16);border-color:rgba(45,212,212,.5);color:#fff}
.tab em{font-style:normal;opacity:.65;margin-left:4px}
.tools{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px}
.tools .field{margin:0;min-width:150px}

.note{padding:12px 16px;border-radius:10px;border:1px solid var(--line);background:rgba(45,212,212,.06);font-size:14px;margin-bottom:14px}
.note.warn{border-color:rgba(251,191,36,.4);background:rgba(251,191,36,.07)}
.note.err{border-color:rgba(248,113,113,.4);background:rgba(248,113,113,.07)}
.note.ok{border-color:rgba(52,211,153,.4);background:rgba(52,211,153,.07)}
.errlist{margin:6px 0 0;padding-left:18px}

.overlay{position:fixed;inset:0;background:rgba(0,6,7,.72);backdrop-filter:blur(4px);display:flex;align-items:flex-start;justify-content:center;padding:4vh 16px;z-index:50;overflow:auto}
.modal{width:100%;max-width:760px;background:#0a1719;border:1px solid var(--line);border-radius:18px;box-shadow:0 30px 80px rgba(0,0,0,.6)}
.modal.wide{max-width:980px}.modal.narrow{max-width:460px}
.mhead{display:flex;justify-content:space-between;align-items:center;padding:18px 24px;border-bottom:1px solid var(--line2)}
.mhead h2{font-size:19px}
.mbody{padding:22px 24px}
.mfoot{padding:16px 24px;border-top:1px solid var(--line2);display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;align-items:center}
.kv{display:grid;grid-template-columns:repeat(3,1fr);gap:12px 18px;margin-bottom:18px}
.kv div small{display:block;color:var(--muted);font-size:11px;letter-spacing:.1em;text-transform:uppercase}
.timeline{list-style:none;padding:0;margin:0}
.timeline li{padding:0 0 12px 18px;border-left:2px solid var(--line);position:relative;font-size:13px}
.timeline li::before{content:"";position:absolute;left:-6px;top:4px;width:10px;height:10px;border-radius:50%;background:var(--accent)}
.timeline li small{color:var(--muted);display:block}
#toasts{position:fixed;right:20px;bottom:20px;display:flex;flex-direction:column;gap:10px;z-index:90}
.toast{padding:12px 18px;border-radius:12px;background:#0d2326;border:1px solid var(--line);box-shadow:0 12px 40px rgba(0,0,0,.5);max-width:360px;font-size:14px;animation:in .2s}
.toast.err{border-color:rgba(248,113,113,.5)}.toast.ok{border-color:rgba(52,211,153,.5)}
@keyframes in{from{opacity:0;transform:translateY(8px)}}
.lines input,.lines select{padding:8px 9px;font-size:13px}
.lines td{padding:6px 6px;border-top:0}
.lines input.num{text-align:right}
.balance{display:flex;justify-content:flex-end;gap:26px;margin-top:12px;font-variant-numeric:tabular-nums;font-size:14px}
.balance .bad{color:var(--danger)}.balance .good{color:var(--ok)}
.rolecard h3{font-size:15px;margin-bottom:6px}
.rolecard p{margin:0;color:var(--muted);font-size:13px}
.list{list-style:none;margin:0;padding:0}
.list li{padding:12px 0;border-top:1px solid var(--line2);display:flex;justify-content:space-between;gap:12px;align-items:center}
.list li:first-child{border-top:0}

@media(max-width:1000px){.g4{grid-template-columns:repeat(2,1fr)}.g3{grid-template-columns:1fr 1fr}.kv{grid-template-columns:1fr 1fr}}
@media(max-width:860px){
  .app{grid-template-columns:1fr}
  .side{position:static;height:auto;padding:16px}
  .nav{flex-direction:row;overflow-x:auto;gap:6px;padding-bottom:4px}
  .nav a{white-space:nowrap}.nav .sep{display:none}
  .main{padding:18px 16px 50px}
  .g2,.g3,.cols2,.cols3{grid-template-columns:1fr}
  .hero h2{font-size:28px}.pagehead h1{font-size:24px}
}
@media(max-width:560px){.g4{grid-template-columns:1fr 1fr}.kv{grid-template-columns:1fr}}
@media print{
  body::before,.side,.topbar,.tabs,.tools,.btn,#toasts{display:none!important}
  body{background:#fff;color:#000}.app{display:block}.main{padding:0}
  .card{background:#fff;border:0;color:#000;padding:0}th,td{color:#000;border-color:#bbb}
  .pagehead h1,.eyebrow{color:#000}.tablewrap{border:0}
}
</style></head>
<body><div id="root"></div>
<script>(function(){
'use strict';
const KEY='voctech_acct_v3',SKEY='voctech_session_v3';
const PAGES={login:'/login',home:'/home',admin:'/admin'};
const mem={};
const store={
  get(k){try{return localStorage.getItem(k)}catch(e){return mem[k]||null}},
  set(k,v){try{localStorage.setItem(k,v)}catch(e){mem[k]=v}},
  del(k){try{localStorage.removeItem(k)}catch(e){delete mem[k]}}
};
const hash=s=>{let x=5381;s=String(s);for(let i=0;i<s.length;i++)x=((x<<5)+x+s.charCodeAt(i))>>>0;return 'h'+x.toString(36)};
const uid=()=>Math.random().toString(36).slice(2,10);
const nowISO=()=>new Date().toISOString();
const round=n=>Math.round((+n||0)*100)/100;
const todayStr=()=>{const d=new Date();return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0')};
const PERMS={Admin:['prepare','review','post','manage','import'],Preparer:['prepare'],Approver:['review','post'],Viewer:[]};
const ROLE_INFO={
  Admin:'Full control of users, accounts, periods and imports. Can prepare, review and post, but never approve their own entry.',
  Preparer:'Prepares journal entries and submits them to a different approver.',
  Approver:'Reviews entries prepared by others, approves or rejects them, and posts approved entries to the ledger.',
  Viewer:'Read-only access to entries, reports, schedules and the audit trail.'
};
const STATUSES=['Draft','Awaiting review','Ready to post','Posted'];
const TYPES=['Asset','Liability','Equity','Revenue','Expense'];

function seed(){
  const ts=nowISO();
  return {v:3,seq:0,
    users:[
      {id:'u1',username:'admin',name:'Administrator',role:'Admin',pass:hash('admin123'),active:true,created:ts},
      {id:'u2',username:'maker',name:'Maria Santos',role:'Preparer',pass:hash('maker123'),active:true,created:ts},
      {id:'u3',username:'approver',name:'Carlo Reyes',role:'Approver',pass:hash('approver123'),active:true,created:ts},
      {id:'u4',username:'viewer',name:'Lea Cruz',role:'Viewer',pass:hash('viewer123'),active:true,created:ts}
    ],
    accounts:[
      ['1000','Cash and bank','Asset'],['1100','Receivables','Asset'],['1200','Prepaid expenses','Asset'],['1500','Equipment','Asset'],
      ['2000','Accounts payable','Liability'],['2100','Accrued expenses','Liability'],
      ['3000','Fund balance','Equity'],
      ['4000','Grants and donations','Revenue'],['4100','Tuition and training fees','Revenue'],
      ['5000','Salaries and wages','Expense'],['5100','Supplies and materials','Expense'],['5200','Utilities','Expense'],['5300','Rent','Expense']
    ].map(a=>({code:a[0],name:a[1],type:a[2],active:true})),
    programs:[{code:'GEN',name:'General operations',active:true},{code:'TRN',name:'Training programs',active:true},{code:'RES',name:'Research and development',active:true}],
    periods:[{id:'2026-10',status:'Closed'},{id:'2026-11',status:'Open'},{id:'2026-12',status:'Open'},{id:'2027-01',status:'Open'}],
    journals:[],schedules:[],
    audit:[{id:uid(),ts,user:'system',action:'System',detail:'Workspace created'}]
  };
}
let DB=load();
function load(){let d=null;try{d=JSON.parse(store.get(KEY))}catch(e){}if(!d||d.v!==3){d=seed();store.set(KEY,JSON.stringify(d))}return d}
function save(){store.set(KEY,JSON.stringify(DB))}
const refresh=()=>{DB=load();return DB};
const tx=fn=>(...a)=>{DB=load();const r=fn(...a);save();return r};

const currentUser=()=>{const id=store.get(SKEY);return DB.users.find(u=>u.id===id&&u.active)||null};
const can=(p,u)=>{u=u||currentUser();return !!u&&PERMS[u.role].includes(p)};
const userName=id=>{const u=DB.users.find(x=>x.id===id);return u?u.name:'—'};
function log(action,detail,u){const cu=u||currentUser();DB.audit.push({id:uid(),ts:nowISO(),user:cu?cu.username:'anonymous',action,detail:detail||''})}
const addHist=(j,action,note)=>{const u=currentUser();j.history.push({ts:nowISO(),user:u?u.name:'system',action,note:note||''})};
const fmtMoney=n=>(+n||0).toLocaleString('en-US',{minimumFractionDigits:2,maximumFractionDigits:2});

const login=tx((username,password)=>{
  const u=DB.users.find(x=>x.username.toLowerCase()===String(username).trim().toLowerCase());
  if(!u||u.pass!==hash(password)){log('Login failed','Username: '+String(username).trim(),{username:'anonymous'});return{ok:false,error:'Incorrect username or password.'}}
  if(!u.active){log('Login blocked','Deactivated account: '+u.username,u);return{ok:false,error:'This account is deactivated. Please contact an administrator.'}}
  store.set(SKEY,u.id);log('Login','Signed in',u);return{ok:true,user:u};
});
const logout=tx(()=>{log('Logout','Signed out');store.del(SKEY)});

const totals=j=>{let d=0,c=0;j.lines.forEach(l=>{d+=+l.debit||0;c+=+l.credit||0});return{d:round(d),c:round(c)}};
function validate(j,strict){
  const e=[];
  if(!/^\d{4}-\d{2}-\d{2}$/.test(j.date||''))e.push('Choose a valid date.');
  if(!j.memo)e.push('Add a memo that describes the entry.');
  j.lines.forEach((l,i)=>{if(l.debit<0||l.credit<0)e.push('Line '+(i+1)+': amounts cannot be negative.')});
  if(strict){
    j.lines.forEach((l,i)=>{const n='Line '+(i+1)+': ';
      if(!l.acct)e.push(n+'choose an account.');
      else if(!DB.accounts.find(a=>a.code===l.acct&&a.active))e.push(n+'account '+l.acct+' is not available.');
      if(l.debit>0&&l.credit>0)e.push(n+'use either debit or credit, not both.');
      if(!(l.debit>0)&&!(l.credit>0))e.push(n+'enter an amount.');
    });
    if(j.lines.length<2)e.push('An entry needs at least two lines.');
    const t=totals(j);
    if(t.d!==t.c)e.push('Debits ('+fmtMoney(t.d)+') and credits ('+fmtMoney(t.c)+') do not balance.');
    else if(t.d<=0)e.push('The entry has no amount.');
    if(/^\d{4}-\d{2}-\d{2}$/.test(j.date||'')){
      const p=DB.periods.find(p=>p.id===j.date.slice(0,7));
      if(!p)e.push('No accounting period exists for '+j.date.slice(0,7)+'. Ask an administrator to add it.');
      else if(p.status!=='Open')e.push('The accounting period '+p.id+' is closed.');
    }
  }
  return e;
}
const saveJournal=tx(d=>{
  const u=currentUser();
  if(!can('prepare'))return{ok:false,errors:['You do not have permission to prepare entries.']};
  let j=d.id?DB.journals.find(x=>x.id===d.id):null;
  if(j&&j.status!=='Draft')return{ok:false,errors:['Only drafts can be edited.']};
  if(j&&j.preparedBy!==u.id&&u.role!=='Admin')return{ok:false,errors:['Only the preparer can edit this draft.']};
  const clean={date:d.date,memo:(d.memo||'').trim(),ref:(d.ref||'').trim(),
    lines:d.lines.filter(l=>l.acct||+l.debit||+l.credit).map(l=>({acct:l.acct,program:l.program||'',desc:(l.desc||'').trim(),debit:round(l.debit),credit:round(l.credit)}))};
  const errs=validate(clean,!!d.strict);
  if(errs.length)return{ok:false,errors:errs};
  if(!j){DB.seq++;j={id:uid(),no:'JE-'+String(DB.seq).padStart(4,'0'),status:'Draft',preparedBy:u.id,created:nowISO(),history:[]};DB.journals.push(j);addHist(j,'Created draft');log('Entry created',j.no+' · '+clean.memo)}
  else{addHist(j,'Edited draft');log('Entry edited',j.no)}
  Object.assign(j,clean,{periodId:clean.date.slice(0,7),note:''});
  return{ok:true,journal:j};
});
const find=id=>DB.journals.find(j=>j.id===id);
const submit=tx((id,reviewerId)=>{
  const u=currentUser(),j=find(id);
  if(!j||j.status!=='Draft')return{ok:false,error:'Only drafts can be submitted.'};
  if(!can('prepare')||(j.preparedBy!==u.id&&u.role!=='Admin'))return{ok:false,error:'Only the preparer can submit this entry.'};
  const errs=validate(j,true);if(errs.length)return{ok:false,error:errs[0],errors:errs};
  const r=DB.users.find(x=>x.id===reviewerId&&x.active);
  if(!r||!PERMS[r.role].includes('review'))return{ok:false,error:'Choose an approver to review this entry.'};
  if(r.id===j.preparedBy)return{ok:false,error:'The approver must be a different person from the preparer.'};
  j.status='Awaiting review';j.reviewer=r.id;j.note='';
  addHist(j,'Submitted for review','Assigned to '+r.name);log('Entry submitted',j.no+' → '+r.name);
  return{ok:true};
});
function reviewCheck(j,u){
  if(!j||j.status!=='Awaiting review')return'This entry is not awaiting review.';
  if(!can('review'))return'You do not have permission to review entries.';
  if(j.preparedBy===u.id)return'You cannot review an entry you prepared. A different approver is required.';
  if(j.reviewer&&j.reviewer!==u.id&&u.role!=='Admin')return'This entry is assigned to '+userName(j.reviewer)+'.';
  return'';
}
const approve=tx((id,note)=>{
  const u=currentUser(),j=find(id),e=reviewCheck(j,u);if(e)return{ok:false,error:e};
  j.status='Ready to post';j.approvedBy=u.id;addHist(j,'Approved',note);log('Entry approved',j.no);return{ok:true};
});
const reject=tx((id,reason)=>{
  const u=currentUser(),j=find(id),e=reviewCheck(j,u);if(e)return{ok:false,error:e};
  if(!String(reason||'').trim())return{ok:false,error:'Please give a reason for returning the entry.'};
  j.status='Draft';j.note=reason.trim();j.reviewer=null;addHist(j,'Returned to preparer',reason.trim());log('Entry returned',j.no+' · '+reason.trim());return{ok:true};
});
const post=tx(id=>{
  const u=currentUser(),j=find(id);
  if(!j||j.status!=='Ready to post')return{ok:false,error:'Only approved entries can be posted.'};
  if(!can('post'))return{ok:false,error:'You do not have permission to post entries.'};
  const p=DB.periods.find(p=>p.id===j.periodId);
  if(!p||p.status!=='Open')return{ok:false,error:'The accounting period '+j.periodId+' is closed. Reopen it to post this entry.'};
  j.status='Posted';j.postedBy=u.id;j.postedAt=nowISO();addHist(j,'Posted to ledger');log('Entry posted',j.no+' · '+fmtMoney(totals(j).d));return{ok:true};
});
const removeJournal=tx(id=>{
  const u=currentUser(),j=find(id);
  if(!j||j.status!=='Draft')return{ok:false,error:'Only drafts can be deleted.'};
  if(j.preparedBy!==u.id&&u.role!=='Admin')return{ok:false,error:'Only the preparer can delete this draft.'};
  DB.journals=DB.journals.filter(x=>x.id!==id);log('Draft deleted',j.no);return{ok:true};
});
const reverse=tx(id=>{
  const u=currentUser(),j=find(id);
  if(!j||j.status!=='Posted')return{ok:false,error:'Only posted entries can be reversed.'};
  if(!can('prepare'))return{ok:false,error:'You do not have permission to prepare entries.'};
  DB.seq++;
  const n={id:uid(),no:'JE-'+String(DB.seq).padStart(4,'0'),status:'Draft',preparedBy:u.id,created:nowISO(),history:[],
    date:todayStr(),periodId:todayStr().slice(0,7),memo:'Reversal of '+j.no+' · '+j.memo,ref:j.no,note:'',
    lines:j.lines.map(l=>({acct:l.acct,program:l.program,desc:l.desc,debit:l.credit,credit:l.debit}))};
  DB.journals.push(n);addHist(n,'Created as reversal of '+j.no);log('Reversal drafted',n.no+' reverses '+j.no);
  return{ok:true,journal:n};
});

function ledger(o){
  o=o||{};const out=[];
  DB.journals.filter(j=>j.status==='Posted').forEach(j=>{
    if(o.only&&j.periodId!==o.only)return;
    if(o.through&&j.periodId>o.through)return;
    j.lines.forEach(l=>{if(o.program&&l.program!==o.program)return;out.push({acct:l.acct,program:l.program,desc:l.desc,debit:+l.debit||0,credit:+l.credit||0,j})});
  });
  return out;
}
function balances(lines){const m={};lines.forEach(l=>{const b=m[l.acct]||(m[l.acct]={d:0,c:0});b.d+=l.debit;b.c+=l.credit});return m}
const acct=code=>DB.accounts.find(a=>a.code===code);
const debitNormal=t=>t==='Asset'||t==='Expense';

const need=p=>can(p)?null:{ok:false,error:'Only an administrator can do this.'};
const saveAccount=tx(d=>{
  const n=need('manage');if(n)return n;
  const code=String(d.code||'').trim().toUpperCase(),name=String(d.name||'').trim();
  if(!/^[A-Z0-9]{3,8}$/.test(code))return{ok:false,error:'Account code must be 3–8 letters or numbers.'};
  if(!name)return{ok:false,error:'Enter an account name.'};
  if(!TYPES.includes(d.type))return{ok:false,error:'Choose an account type.'};
  let a=DB.accounts.find(x=>x.code===code);
  if(d.isNew){if(a)return{ok:false,error:'Account code '+code+' already exists.'};DB.accounts.push({code,name,type:d.type,active:!!d.active});log('Account added',code+' · '+name)}
  else{if(!a)return{ok:false,error:'Account not found.'};
    const used=DB.journals.some(j=>j.lines.some(l=>l.acct===code));
    if(used&&a.type!==d.type)return{ok:false,error:'The type cannot change because this account has entries.'};
    Object.assign(a,{name,type:d.type,active:!!d.active});log('Account updated',code+' · '+name)}
  DB.accounts.sort((x,y)=>x.code.localeCompare(y.code));return{ok:true};
});
const saveProgram=tx(d=>{
  const n=need('manage');if(n)return n;
  const code=String(d.code||'').trim().toUpperCase(),name=String(d.name||'').trim();
  if(!/^[A-Z0-9]{2,8}$/.test(code))return{ok:false,error:'Program code must be 2–8 letters or numbers.'};
  if(!name)return{ok:false,error:'Enter a program name.'};
  let p=DB.programs.find(x=>x.code===code);
  if(d.isNew){if(p)return{ok:false,error:'Program code '+code+' already exists.'};DB.programs.push({code,name,active:!!d.active});log('Program added',code+' · '+name)}
  else{if(!p)return{ok:false,error:'Program not found.'};Object.assign(p,{name,active:!!d.active});log('Program updated',code+' · '+name)}
  return{ok:true};
});
const saveUser=tx(d=>{
  const n=need('manage');if(n)return n;
  const username=String(d.username||'').trim().toLowerCase(),name=String(d.name||'').trim();
  if(!/^[a-z0-9._-]{3,20}$/.test(username))return{ok:false,error:'Username must be 3–20 letters, numbers, dots or dashes.'};
  if(!name)return{ok:false,error:'Enter the full name.'};
  if(!PERMS[d.role])return{ok:false,error:'Choose a role.'};
  const me=currentUser();
  let u=d.id?DB.users.find(x=>x.id===d.id):null;
  if(DB.users.some(x=>x.username===username&&(!u||x.id!==u.id)))return{ok:false,error:'That username is already taken.'};
  if(!u){
    if(!d.password||d.password.length<6)return{ok:false,error:'Set a password of at least 6 characters.'};
    DB.users.push({id:uid(),username,name,role:d.role,pass:hash(d.password),active:!!d.active,created:nowISO()});log('User added',username+' · '+d.role);
  }else{
    if(d.password&&d.password.length<6)return{ok:false,error:'The new password needs at least 6 characters.'};
    const admins=DB.users.filter(x=>x.role==='Admin'&&x.active&&x.id!==u.id).length;
    if(u.role==='Admin'&&(d.role!=='Admin'||!d.active)&&admins===0)return{ok:false,error:'There must be at least one active administrator.'};
    if(u.id===me.id&&!d.active)return{ok:false,error:'You cannot deactivate your own account.'};
    Object.assign(u,{username,name,role:d.role,active:!!d.active});
    if(d.password)u.pass=hash(d.password);
    log('User updated',username+' · '+d.role+(d.active?'':' · deactivated')+(d.password?' · password reset':''));
  }
  return{ok:true};
});
const addPeriod=tx(id=>{
  const n=need('manage');if(n)return n;
  if(!/^\d{4}-(0[1-9]|1[0-2])$/.test(id||''))return{ok:false,error:'Choose a month.'};
  if(DB.periods.some(p=>p.id===id))return{ok:false,error:'That period already exists.'};
  DB.periods.push({id,status:'Open'});DB.periods.sort((a,b)=>a.id.localeCompare(b.id));log('Period added',id);return{ok:true};
});
const setPeriod=tx((id,status)=>{
  const n=need('manage');if(n)return n;
  const p=DB.periods.find(x=>x.id===id);if(!p)return{ok:false,error:'Period not found.'};
  if(status==='Closed'){
    const pend=DB.journals.filter(j=>j.periodId===id&&j.status!=='Posted').length;
    if(pend)return{ok:false,error:pend+' entr'+(pend>1?'ies are':'y is')+' still unposted in '+id+'. Post or delete '+(pend>1?'them':'it')+' before closing.'};
  }
  p.status=status;log(status==='Closed'?'Period closed':'Period reopened',id);return{ok:true};
});
const addSchedule=tx(d=>{
  if(!can('prepare')&&!can('manage'))return{ok:false,error:'You do not have permission to add schedules.'};
  if(!String(d.title||'').trim())return{ok:false,error:'Enter a title for the schedule.'};
  const u=currentUser();
  DB.schedules.push({id:uid(),date:d.date||todayStr(),title:d.title.trim(),ref:d.ref||'',notes:(d.notes||'').trim(),by:u.id});
  log('Schedule added',d.title.trim());return{ok:true};
});
const delSchedule=tx(id=>{
  const u=currentUser(),s=DB.schedules.find(x=>x.id===id);if(!s)return{ok:false,error:'Not found.'};
  if(s.by!==u.id&&!can('manage'))return{ok:false,error:'Only the author or an administrator can remove this.'};
  DB.schedules=DB.schedules.filter(x=>x.id!==id);log('Schedule removed',s.title);return{ok:true};
});

const csv=rows=>rows.map(r=>r.map(c=>{c=c==null?'':String(c);return /[",\n]/.test(c)?'"'+c.replace(/"/g,'""')+'"':c}).join(',')).join('\r\n');
function download(name,text,mime){const b=new Blob([text],{type:mime||'text/csv;charset=utf-8'});const a=document.createElement('a');a.href=URL.createObjectURL(b);a.download=name;document.body.appendChild(a);a.click();setTimeout(()=>{URL.revokeObjectURL(a.href);a.remove()},500)}
function parseCSV(t){
  const rows=[];let r=[],c='',q=false;t=String(t).replace(/^\uFEFF/,'');
  for(let i=0;i<t.length;i++){const ch=t[i];
    if(q){if(ch==='"'){if(t[i+1]==='"'){c+='"';i++}else q=false}else c+=ch}
    else if(ch==='"')q=true;
    else if(ch===','){r.push(c);c=''}
    else if(ch==='\n'||ch==='\r'){if(ch==='\r'&&t[i+1]==='\n')i++;r.push(c);c='';if(r.some(x=>x.trim()!==''))rows.push(r);r=[]}
    else c+=ch;
  }
  r.push(c);if(r.some(x=>x.trim()!==''))rows.push(r);return rows;
}

function normDate(s){
  s=String(s||'').trim();let m;
  if(m=s.match(/^(\d{4})-(\d{1,2})-(\d{1,2})$/))return m[1]+'-'+m[2].padStart(2,'0')+'-'+m[3].padStart(2,'0');
  if(m=s.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/))return m[3]+'-'+m[1].padStart(2,'0')+'-'+m[2].padStart(2,'0');
  return'';
}
function importCheck(text){
  const rows=parseCSV(text);const res={groups:[],errors:[],lineCount:0};
  if(rows.length<2){res.errors.push('No data rows found. Include a header row and at least one line.');return res}
  const head=rows[0].map(h=>h.trim().toLowerCase());
  const col=n=>head.indexOf(n);
  const ci={date:col('date'),ref:col('reference'),acct:col('account'),prog:col('program'),desc:col('description'),dr:col('debit'),cr:col('credit')};
  if(ci.date<0||ci.acct<0||ci.dr<0||ci.cr<0){res.errors.push('Header must include: date, account, debit, credit (optional: reference, program, description).');return res}
  const groups={};
  rows.slice(1).forEach((r,i)=>{
    const n='Row '+(i+2)+': ';res.lineCount++;
    const date=normDate(r[ci.date]);if(!date){res.errors.push(n+'invalid date "'+r[ci.date]+'" (use YYYY-MM-DD).');return}
    const aRaw=String(r[ci.acct]||'').trim();
    const a=DB.accounts.find(x=>x.code.toLowerCase()===aRaw.toLowerCase())||DB.accounts.find(x=>x.name.toLowerCase()===aRaw.toLowerCase());
    if(!a){res.errors.push(n+'unknown account "'+aRaw+'".');return}
    let prog=ci.prog>=0?String(r[ci.prog]||'').trim().toUpperCase():'';
    if(prog&&!DB.programs.find(p=>p.code===prog)){res.errors.push(n+'unknown program "'+prog+'".');return}
    const dr=round(String(r[ci.dr]||'').replace(/[,₱\s]/g,'')),cr=round(String(r[ci.cr]||'').replace(/[,₱\s]/g,''));
    if(!(dr>0)&&!(cr>0)){res.errors.push(n+'enter a debit or credit amount.');return}
    if(dr>0&&cr>0){res.errors.push(n+'use either debit or credit, not both.');return}
    const ref=ci.ref>=0&&String(r[ci.ref]||'').trim()?String(r[ci.ref]).trim():'Imported '+date;
    const key=ref+'|'+date;
    (groups[key]||(groups[key]={ref,date,lines:[]})).lines.push({acct:a.code,program:prog,desc:ci.desc>=0?String(r[ci.desc]||'').trim():'',debit:dr,credit:cr});
  });
  Object.values(groups).forEach(g=>{
    const t=totals(g);g.d=t.d;g.c=t.c;
    if(t.d!==t.c){res.errors.push('Entry "'+g.ref+'" does not balance (debits '+fmtMoney(t.d)+' vs credits '+fmtMoney(t.c)+').');g.bad=true}
    else if(DB.journals.some(j=>j.imported&&j.ref===g.ref&&j.date===g.date)){g.dup=true}
    res.groups.push(g);
  });
  return res;
}
const importApply=tx(text=>{
  const n=need('import');if(n)return n;
  const res=importCheck(text);
  if(res.errors.length)return{ok:false,error:'Fix the '+res.errors.length+' problem(s) listed before importing.'};
  const u=currentUser();let made=0,skipped=0;
  res.groups.forEach(g=>{
    if(g.dup){skipped++;return}
    const pid=g.date.slice(0,7);
    if(!DB.periods.find(p=>p.id===pid)){DB.periods.push({id:pid,status:'Closed'});DB.periods.sort((a,b)=>a.id.localeCompare(b.id))}
    DB.seq++;
    DB.journals.push({id:uid(),no:'JE-'+String(DB.seq).padStart(4,'0'),status:'Posted',preparedBy:u.id,postedBy:u.id,created:nowISO(),postedAt:nowISO(),
      date:g.date,periodId:pid,memo:'Imported record · '+g.ref,ref:g.ref,imported:true,note:'',lines:g.lines,
      history:[{ts:nowISO(),user:u.name,action:'Imported from legacy records',note:''}]});
    made++;
  });
  log('Records imported',made+' entr'+(made===1?'y':'ies')+' imported'+(skipped?', '+skipped+' duplicate(s) skipped':''));
  return{ok:true,made,skipped};
});

const loadSample=tx(()=>{
  const n=need('manage');if(n)return n;
  const mk=(date,memo,lines,status,prep,rev,appr)=>{
    DB.seq++;const U=id=>DB.users.find(x=>x.id===id).name;
    const j={id:uid(),no:'JE-'+String(DB.seq).padStart(4,'0'),status,preparedBy:prep,created:nowISO(),date,periodId:date.slice(0,7),memo,ref:'',note:'',history:[],
      lines:lines.map(l=>({acct:l[0],program:l[1],desc:l[2]||'',debit:l[3]||0,credit:l[4]||0}))};
    j.history.push({ts:nowISO(),user:U(prep),action:'Created draft',note:''});
    if(status!=='Draft'){j.reviewer=rev;j.history.push({ts:nowISO(),user:U(prep),action:'Submitted for review',note:'Assigned to '+U(rev)})}
    if(status==='Ready to post'||status==='Posted'){j.approvedBy=appr;j.history.push({ts:nowISO(),user:U(appr),action:'Approved',note:''})}
    if(status==='Posted'){j.postedBy=appr;j.postedAt=nowISO();j.history.push({ts:nowISO(),user:U(appr),action:'Posted to ledger',note:''})}
    DB.journals.push(j);return j;
  };
  mk('2026-10-05','Grant received for the year',[['1000','GEN','Bank deposit',500000,0],['4000','GEN','Annual grant',0,500000]],'Posted','u2','u3','u3');
  mk('2026-10-20','Tuition and training fees collected',[['1000','TRN','Collections',120000,0],['4100','TRN','Fees',0,120000]],'Posted','u2','u3','u3');
  mk('2026-11-03','November payroll',[['5000','GEN','Admin staff',100000,0],['5000','TRN','Trainers',80000,0],['1000','GEN','Payroll release',0,180000]],'Posted','u2','u3','u3');
  mk('2026-11-10','Training supplies purchased on account',[['5100','TRN','Workshop materials',15000,0],['2000','TRN','Supplier invoice',0,15000]],'Posted','u2','u3','u3');
  mk('2026-11-25','Office rent for November',[['5300','GEN','Rent',40000,0],['1000','GEN','Bank transfer',0,40000]],'Posted','u2','u3','u3');
  mk('2026-12-02','December tuition collections',[['1000','TRN','Collections',90000,0],['4100','TRN','Fees',0,90000]],'Ready to post','u2','u3','u3');
  mk('2026-12-08','Utilities accrued for December',[['5200','GEN','Electricity and water',12500,0],['2100','GEN','Accrual',0,12500]],'Awaiting review','u2','u3');
  mk('2026-12-12','Research equipment purchase',[['1500','RES','Lab equipment',85000,0],['1000','RES','Bank payment',0,85000]],'Draft','u2');
  log('Sample data loaded','8 sample entries added');return{ok:true};
});
const resetAll=tx(()=>{
  const n=need('manage');if(n)return n;
  const keep=currentUser().id;DB=seed();store.set(SKEY,keep);log('System reset','All data restored to defaults');return{ok:true};
});
const backup=()=>JSON.stringify(DB,null,1);
const restore=tx(text=>{
  const n=need('manage');if(n)return n;
  let d;try{d=JSON.parse(text)}catch(e){return{ok:false,error:'That file is not a valid backup.'}}
  if(!d||d.v!==3||!Array.isArray(d.users)||!Array.isArray(d.journals)||!Array.isArray(d.accounts))return{ok:false,error:'That file is not a VocTech backup.'};
  if(!d.users.some(u=>u.id===currentUser().id))return{ok:false,error:'The backup does not contain your account, so it was not restored.'};
  DB=d;log('Backup restored','Data restored from backup file');return{ok:true};
});

window.VT={PAGES,STATUSES,TYPES,PERMS,ROLE_INFO,get db(){return DB},refresh,hash,round,todayStr,fmtMoney,store,
  currentUser,can,userName,login,logout,totals,validate,saveJournal,submit,approve,reject,post,removeJournal,reverse,
  ledger,balances,acct,debitNormal,saveAccount,saveProgram,saveUser,addPeriod,setPeriod,addSchedule,delSchedule,
  csv,download,parseCSV,importCheck,importApply,loadSample,resetAll,backup,restore,find};
})();
</script>
<script>window.VT_MODE='admin';</script>
<script>(function(){
'use strict';
const VT=window.VT,MODE=window.VT_MODE||'home',IS_ADMIN_PAGE=MODE==='admin';
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const $=(s,r)=>(r||document).querySelector(s);
const $$=(s,r)=>Array.from((r||document).querySelectorAll(s));
const money=VT.fmtMoney;
const P=n=>'₱'+money(n);
const MONTHS=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const fmtDate=d=>{const m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(d||'');return m?MONTHS[+m[2]-1]+' '+(+m[3])+', '+m[1]:'—'};
const fmtTs=i=>{const d=new Date(i);return isNaN(d)?'—':d.toLocaleString('en-US',{month:'short',day:'numeric',year:'numeric',hour:'numeric',minute:'2-digit'})};
const perLabel=id=>{const m=/^(\d{4})-(\d{2})$/.exec(id||'');return m?MONTHS[+m[2]-1]+' '+m[1]:'All periods'};
const badgeFor=s=>({'Draft':'b-draft','Awaiting review':'b-await','Ready to post':'b-ready','Posted':'b-posted','Open':'b-open','Closed':'b-closed'}[s]||'b-draft');
const badge=s=>`<span class="badge ${badgeFor(s)}">${esc(s)}</span>`;

let user=VT.currentUser()||{id:'u1',name:'{{ Auth::user()->name ?? "Admin" }}',email:'{{ Auth::user()->email ?? "admin@voctech.edu" }}',role:'Admin',active:true};


const NAV=[['overview','Overview'],['journals','Journal entries'],['reports','Reports'],['schedules','Supporting schedules'],['accounts','Accounts & programs'],['periods','Accounting periods'],['users','Users & roles'],['import','Import old records'],['audit','Audit trail']];
if(IS_ADMIN_PAGE)NAV.push(['system','System tools']);
const TITLES={
  overview:['Finance & administration',IS_ADMIN_PAGE?'Administration console':'Your accounting workspace',''],
  journals:['Ledger','Journal entries','Prepare, review and post every entry through a clear approval path.'],
  reports:['Reporting','Reports','Trial balance, income statement, balance sheet and general ledger from posted entries.'],
  schedules:['Support','Supporting schedules','Working papers that back up the numbers in the books.'],
  accounts:['Setup','Accounts & programs','The chart of accounts and the programs you track spending against.'],
  periods:['Setup','Accounting periods','Open a month to post into it; close it once everything is posted.'],
  users:['Setup','Users & roles','Who can prepare, review, post and manage the books.'],
  import:['Migration','Import old records','Bring earlier posted records into the books from a CSV file.'],
  audit:['Control','Audit trail','Every sign-in and change, recorded with who did it and when.'],
  system:['Administration','System tools','Sample data, backups and reset for this workspace.']
};
const S={jf:{status:'All',q:''},rep:{tab:'tb',period:'all',program:'',account:''},repRows:[],aud:{q:'',action:''},impOk:false,impText:''};
let me=user;
const view=()=>{const h=(location.hash||'').replace(/^#\/?/,'').split('?')[0];return NAV.some(n=>n[0]===h)?h:'overview'};
const manage=()=>VT.can('manage');

function shell(){
  const v=view(),t=TITLES[v];
  const admin=me.role==='Admin';
  const other=admin?(IS_ADMIN_PAGE?`<a class="btn sm" href="/home">Go to Home page</a>`:`<a class="btn sm" href="/admin">Go to Admin page</a>`):'';
  document.title=t[1]+' · VocTech Accounting'+(IS_ADMIN_PAGE?' Admin':'');
  $('#root').innerHTML=`<div class="app">
  <aside class="side">
    <div class="brand">
      <div class="logo"><div class="mark"><svg viewBox="0 0 24 24"><path d="M6 3h9l4 4v14H6z"/><path d="M9 11h7M9 15h7"/></svg></div><b>VocTech${IS_ADMIN_PAGE?' Admin':''}</b></div>
      <div class="sub">ACCOUNTING</div>
      <div class="by">Created by <span>Ords V. Sandalo Jr.</span></div>
    </div>
    <nav class="nav">${NAV.map(n=>`<a href="#/${n[0]}" class="${n[0]===v?'on':''}">${n[1]}</a>`).join('')}</nav>
  </aside>
  <main class="main">
    <div class="topbar">${other}
      <div class="chip"><div class="av">${esc(me.name[0]||'?')}</div><div class="who">${esc(me.name)}<small>${esc(me.role)}</small></div></div>
      <button class="btn sm" data-act="signout">Sign out</button>
    </div>
    <div class="pagehead"><div><div class="eyebrow">${esc(t[0])}</div><h1>${esc(t[1])}</h1>${t[2]?`<p>${esc(t[2])}</p>`:''}</div>
      ${v==='overview'?'<span class="pill">v2 · Review release</span>':''}</div>
    <div id="view"></div>
  </main></div><div id="toasts"></div>`;
  $('#view').innerHTML=VIEWS[v]();
  const f=AFTER[v];if(f)f();
  window.scrollTo(0,0);
}
function rerender(keepScroll){const y=window.scrollY;VT.refresh();me=VT.currentUser();if(!me){location.replace(VT.PAGES.login);return}
  const v=view();$('#view').innerHTML=VIEWS[v]();const f=AFTER[v];if(f)f();if(keepScroll)window.scrollTo(0,y)}

function toast(msg,kind){const el=document.createElement('div');el.className='toast '+(kind||'');el.textContent=msg;$('#toasts').appendChild(el);setTimeout(()=>el.remove(),4200)}
function openModal(html,cls){closeModal();const o=document.createElement('div');o.className='overlay';o.id='ovl';o.innerHTML=`<div class="modal ${cls||''}">${html}</div>`;
  o.addEventListener('mousedown',e=>{if(e.target===o)closeModal()});document.body.appendChild(o);const f=$('input:not([type=hidden]),select',o);if(f&&cls!=='wide')f.focus()}
function closeModal(){const o=$('#ovl');if(o)o.remove()}
function ask(title,msg,okLabel,cb,onCancel,danger){
  openModal(`<div class="mhead"><h2>${esc(title)}</h2></div><div class="mbody"><p style="margin:0">${msg}</p></div>
  <div class="mfoot"><button class="btn" data-act="ask-no">Cancel</button><button class="btn ${danger?'danger':'primary'}" data-act="ask-yes">${esc(okLabel)}</button></div>`,'narrow');
  ask.cb=cb;ask.no=onCancel;
}
function fail(r){toast(r.error||(r.errors&&r.errors[0])||'Something went wrong.','err')}

function canReview(j){return VT.can('review')&&j.preparedBy!==me.id&&(!j.reviewer||j.reviewer===me.id||me.role==='Admin')}
const VIEWS={};const AFTER={};
VIEWS.overview=()=>{
  const db=VT.db,c=s=>db.journals.filter(j=>j.status===s).length;
  const todo=[];
  db.journals.forEach(j=>{
    if(j.status==='Draft'&&j.preparedBy===me.id)todo.push([j,j.note?'Returned: '+j.note:'Draft — finish and submit it']);
    if(j.status==='Awaiting review'&&canReview(j))todo.push([j,'Waiting for your review']);
    if(j.status==='Ready to post'&&VT.can('post'))todo.push([j,'Approved — ready to post']);
  });
  const act=db.audit.slice(-7).reverse();
  const admin=IS_ADMIN_PAGE?`<div class="grid g4" style="margin-top:16px">
    ${statCard('Active users',db.users.filter(u=>u.active).length,'#/users')}
    ${statCard('Active accounts',db.accounts.filter(a=>a.active).length,'#/accounts')}
    ${statCard('Open periods',db.periods.filter(p=>p.status==='Open').length,'#/periods')}
    ${statCard('Audit events',db.audit.length,'#/audit')}</div>`:'';
  return `<div class="hero"><div class="eyebrow">One set of books. A clear review process.</div>
    <h2>Record with care.<br><span>Review with confidence.</span></h2>
    <p>Prepare a journal, submit it to a different approver, then post it to the ledger.</p>
    <div class="row">${VT.can('prepare')?'<button class="btn primary" data-act="new-entry">+ Prepare an entry</button>':''}
    <a class="btn" href="#/reports" data-act="tb">View trial balance</a></div></div>
  <div class="grid g4">${statCard('Draft entries',c('Draft'),'#/journals','Draft')}${statCard('Awaiting review',c('Awaiting review'),'#/journals','Awaiting review')}
    ${statCard('Ready to post',c('Ready to post'),'#/journals','Ready to post')}${statCard('Posted entries',c('Posted'),'#/journals','Posted')}</div>${admin}
  <div class="grid g2" style="margin-top:16px">
    <div class="card"><h2>Needs your attention</h2><p class="hint">Entries waiting on you.</p>
      ${todo.length?`<ul class="list">${todo.slice(0,6).map(([j,m])=>`<li><div><b>${esc(j.no)}</b> · ${esc(j.memo)}<div class="small muted">${esc(m)}</div></div><button class="btn sm" data-act="open-entry" data-id="${j.id}">Open</button></li>`).join('')}</ul>`:'<div class="empty">Nothing is waiting on you. Nicely done.</div>'}</div>
    <div class="card"><h2>Recent activity</h2><p class="hint">The latest events in the audit trail.</p>
      <ul class="list">${act.map(a=>`<li><div>${esc(a.action)}<div class="small muted">${esc(a.detail)}</div></div><div class="small muted right">${esc(a.user)}<br>${fmtTs(a.ts)}</div></li>`).join('')}</ul></div></div>`;
};
function statCard(l,n,href,filter){return `<a class="card stat" href="${href}" ${filter?`data-act="goto-filter" data-f="${filter}"`:''}><div class="lbl">${l}</div><div class="num ${n?'accent':''}">${n}</div></a>`}

VIEWS.journals=()=>{
  const db=VT.db,q=S.jf.q.toLowerCase(),st=S.jf.status;
  const counts={All:db.journals.length};VT.STATUSES.forEach(s=>counts[s]=db.journals.filter(j=>j.status===s).length);
  return `<div class="row between" style="margin-bottom:16px"><div class="tabs" style="margin:0">${['All',...VT.STATUSES].map(s=>`<button class="tab ${s===st?'on':''}" data-act="jtab" data-s="${s}">${s}<em>${counts[s]}</em></button>`).join('')}</div>
    <div class="row"><input id="jq" placeholder="Search entries…" value="${esc(S.jf.q)}" style="width:220px">${VT.can('prepare')?'<button class="btn primary" data-act="new-entry">+ Prepare an entry</button>':''}</div></div>
    <div class="card" style="padding:0" id="jlist">${journalTable()}</div>`;
};
function journalTable(){
  const q=S.jf.q.toLowerCase(),st=S.jf.status;
  const rows=VT.db.journals.filter(j=>(st==='All'||j.status===st)&&(!q||(j.no+' '+j.memo+' '+j.ref+' '+VT.userName(j.preparedBy)).toLowerCase().includes(q))).sort((a,b)=>b.no.localeCompare(a.no));
  if(!rows.length)return `<div class="empty">${VT.db.journals.length?'No entries match this filter.':'No entries yet. '+(VT.can('prepare')?'Prepare your first entry to get started.':'')}</div>`;
  return `<div class="tablewrap" style="border:0"><table><thead><tr><th>No.</th><th>Date</th><th>Memo</th><th>Prepared by</th><th class="num">Amount</th><th>Status</th></tr></thead><tbody>
  ${rows.map(j=>`<tr class="click" data-act="open-entry" data-id="${j.id}"><td><b>${esc(j.no)}</b></td><td>${fmtDate(j.date)}</td><td>${esc(j.memo)}${j.note&&j.status==='Draft'?'<div class="small" style="color:var(--warn)">Returned: '+esc(j.note)+'</div>':''}</td><td>${esc(VT.userName(j.preparedBy))}</td><td class="num">${P(VT.totals(j).d)}</td><td>${badge(j.status)}</td></tr>`).join('')}</tbody></table></div>`;
}
function openEntry(id){
  VT.refresh();const j=VT.find(id);if(!j){toast('Entry not found.','err');return}
  const t=VT.totals(j),isPrep=j.preparedBy===me.id||me.role==='Admin';
  let actions='';
  if(j.status==='Draft'&&VT.can('prepare')&&isPrep){
    const revs=VT.db.users.filter(u=>u.active&&VT.PERMS[u.role].includes('review')&&u.id!==j.preparedBy);
    actions=`<select id="rev" style="width:auto;min-width:210px"><option value="">Choose an approver…</option>${revs.map(u=>`<option value="${u.id}">${esc(u.name)} (${u.role})</option>`).join('')}</select>
      <button class="btn primary" data-act="submit" data-id="${j.id}">Submit for review</button><button class="btn" data-act="edit-entry" data-id="${j.id}">Edit</button><button class="btn danger" data-act="del-entry" data-id="${j.id}">Delete</button>`;
  }else if(j.status==='Awaiting review'){
    actions=canReview(j)?`<button class="btn primary" data-act="approve" data-id="${j.id}">Approve</button><button class="btn danger" data-act="return" data-id="${j.id}">Return to preparer</button>`
      :`<span class="muted small">${j.preparedBy===me.id?'Waiting for ':'Assigned to '}${esc(VT.userName(j.reviewer))}. ${j.preparedBy===me.id?'You cannot review your own entry.':''}</span>`;
  }else if(j.status==='Ready to post'){
    actions=VT.can('post')?`<button class="btn primary" data-act="post" data-id="${j.id}">Post to ledger</button>`:`<span class="muted small">Approved. An approver or administrator can post it.</span>`;
  }else if(j.status==='Posted'&&VT.can('prepare')){
    actions=`<button class="btn" data-act="reverse" data-id="${j.id}">Create reversing entry</button>`;
  }
  openModal(`<div class="mhead"><h2>${esc(j.no)} ${badge(j.status)}</h2><button class="icon-btn" data-act="close">×</button></div><div class="mbody">
    <div class="kv"><div><small>Date</small>${fmtDate(j.date)}</div><div><small>Period</small>${perLabel(j.periodId)}</div><div><small>Reference</small>${esc(j.ref)||'—'}</div>
      <div><small>Prepared by</small>${esc(VT.userName(j.preparedBy))}</div><div><small>Approver</small>${esc(VT.userName(j.reviewer))}</div><div><small>Posted by</small>${j.postedBy?esc(VT.userName(j.postedBy)):'—'}</div></div>
    <p style="margin:0 0 14px"><b>${esc(j.memo)}</b></p>
    ${j.note&&j.status==='Draft'?`<div class="note warn"><b>Returned by approver:</b> ${esc(j.note)}</div>`:''}
    <div class="tablewrap"><table><thead><tr><th>Account</th><th>Program</th><th>Note</th><th class="num">Debit</th><th class="num">Credit</th></tr></thead><tbody>
    ${j.lines.map(l=>{const a=VT.acct(l.acct);return `<tr><td>${esc(l.acct)} · ${esc(a?a.name:'Unknown')}</td><td>${esc(l.program)||'—'}</td><td>${esc(l.desc)}</td><td class="num">${l.debit?money(l.debit):''}</td><td class="num">${l.credit?money(l.credit):''}</td></tr>`}).join('')||'<tr><td colspan="5" class="empty">No lines yet.</td></tr>'}
    <tr class="total"><td colspan="3">Total</td><td class="num">${money(t.d)}</td><td class="num">${money(t.c)}</td></tr></tbody></table></div>
    <h3 style="margin:22px 0 12px;font-size:15px">History</h3><ul class="timeline">${j.history.slice().reverse().map(h=>`<li><b>${esc(h.action)}</b> — ${esc(h.user)}${h.note?'<br>'+esc(h.note):''}<small>${fmtTs(h.ts)}</small></li>`).join('')}</ul>
  </div><div class="mfoot">${actions}<button class="btn" data-act="close">Close</button></div>`,'wide');
}
const accOpts=sel=>'<option value="">Select account…</option>'+VT.db.accounts.filter(a=>a.active||a.code===sel).map(a=>`<option value="${esc(a.code)}" ${a.code===sel?'selected':''}>${esc(a.code)} · ${esc(a.name)}</option>`).join('');
const progOpts=sel=>'<option value="">No program</option>'+VT.db.programs.filter(p=>p.active||p.code===sel).map(p=>`<option value="${esc(p.code)}" ${p.code===sel?'selected':''}>${esc(p.code)} · ${esc(p.name)}</option>`).join('');
const lineRow=(l,i)=>`<tr data-i="${i}"><td style="min-width:200px"><select class="l-acct">${accOpts(l.acct)}</select></td><td style="min-width:130px"><select class="l-prog">${progOpts(l.program)}</select></td><td><input class="l-desc" value="${esc(l.desc)}" placeholder="Line note"></td><td style="width:120px"><input class="l-dr num" inputmode="decimal" value="${l.debit||''}" placeholder="0.00"></td><td style="width:120px"><input class="l-cr num" inputmode="decimal" value="${l.credit||''}" placeholder="0.00"></td><td style="width:40px"><button class="icon-btn" data-act="del-line" title="Remove line">×</button></td></tr>`;
function openEditor(id){
  VT.refresh();let j=id?VT.find(id):null;
  const d=j||{date:VT.todayStr(),ref:'',memo:'',lines:[{acct:'',program:'',desc:'',debit:0,credit:0},{acct:'',program:'',desc:'',debit:0,credit:0}]};
  const lines=d.lines.length?d.lines:[{acct:'',program:'',desc:'',debit:0,credit:0},{acct:'',program:'',desc:'',debit:0,credit:0}];
  openModal(`<div class="mhead"><h2>${j?'Edit '+esc(j.no):'Prepare an entry'}</h2><button class="icon-btn" data-act="close">×</button></div><div class="mbody" data-id="${j?j.id:''}">
    <div id="ederr"></div>
    <div class="cols3"><div class="field"><label class="f">Date</label><input type="date" id="e-date" value="${esc(d.date)}"></div><div class="field"><label class="f">Reference (optional)</label><input id="e-ref" value="${esc(d.ref)}" placeholder="Invoice or voucher no."></div><div class="field"><label class="f">Period</label><input id="e-per" disabled value="${perLabel((d.date||'').slice(0,7))}"></div></div>
    <div class="field"><label class="f">Memo</label><input id="e-memo" value="${esc(d.memo)}" placeholder="What is this entry for?"></div>
    <div class="tablewrap"><table class="lines"><thead><tr><th>Account</th><th>Program</th><th>Note</th><th class="num">Debit</th><th class="num">Credit</th><th></th></tr></thead><tbody id="e-lines">${lines.map(lineRow).join('')}</tbody></table></div>
    <div class="row between" style="margin-top:12px"><button class="btn sm" data-act="add-line">+ Add line</button><div class="balance" id="e-bal"></div></div>
  </div><div class="mfoot"><span class="muted small" style="margin-right:auto">Debits must equal credits before you can submit.</span><button class="btn" data-act="close">Cancel</button><button class="btn primary" data-act="save-draft">Save draft</button></div>`,'wide');
  updBal();
}
const num=v=>VT.round(parseFloat(String(v).replace(/,/g,''))||0);
function collectLines(){return $$('#e-lines tr').map(tr=>({acct:$('.l-acct',tr).value,program:$('.l-prog',tr).value,desc:$('.l-desc',tr).value,debit:num($('.l-dr',tr).value),credit:num($('.l-cr',tr).value)}))}
function updBal(){const el=$('#e-bal');if(!el)return;const t=VT.totals({lines:collectLines()});const ok=t.d===t.c&&t.d>0;
  el.innerHTML=`<span>Debits <b>${money(t.d)}</b></span><span>Credits <b>${money(t.c)}</b></span><span class="${ok?'good':'bad'}">${ok?'Balanced':'Difference '+money(Math.abs(t.d-t.c))}</span>`}

VIEWS.reports=()=>{
  const r=S.rep,db=VT.db;
  const tabs=[['tb','Trial balance'],['is','Income statement'],['bs','Balance sheet'],['gl','General ledger']];
  return `<div class="tabs">${tabs.map(t=>`<button class="tab ${t[0]===r.tab?'on':''}" data-act="rtab" data-t="${t[0]}">${t[1]}</button>`).join('')}</div>
  <div class="tools">
    <div class="field"><label class="f">${r.tab==='is'?'Period':'Up to period'}</label><select id="r-per"><option value="all">All periods</option>${db.periods.map(p=>`<option value="${p.id}" ${p.id===r.period?'selected':''}>${perLabel(p.id)}</option>`).join('')}</select></div>
    ${r.tab!=='bs'?`<div class="field"><label class="f">Program</label><select id="r-prog"><option value="">All programs</option>${db.programs.map(p=>`<option value="${p.code}" ${p.code===r.program?'selected':''}>${esc(p.code)} · ${esc(p.name)}</option>`).join('')}</select></div>`:''}
    ${r.tab==='gl'?`<div class="field"><label class="f">Account</label><select id="r-acc">${db.accounts.map(a=>`<option value="${a.code}" ${(r.account||db.accounts[0].code)===a.code?'selected':''}>${esc(a.code)} · ${esc(a.name)}</option>`).join('')}</select></div>`:''}
    <div style="margin-left:auto" class="row"><button class="btn sm" data-act="export-rep">Export CSV</button><button class="btn sm" data-act="print">Print</button></div></div>
  <div class="card" id="rep-body">${reportBody()}</div>`;
};
function reportBody(){
  const r=S.rep,through=r.period==='all'?undefined:r.period;
  const opt=r.tab==='is'?{only:through,program:r.program}:{through,program:r.tab==='bs'?'':r.program};
  const lines=VT.ledger(opt),bal=VT.balances(lines);
  const accts=VT.db.accounts;const sub=perLabel(r.period)+(r.program?' · Program '+r.program:'');
  const net=code=>{const b=bal[code]||{d:0,c:0};return b.d-b.c};
  let html='',rows=[];
  const head=(t,s)=>`<div class="row between" style="margin-bottom:14px"><div><h2>${t}</h2><div class="muted small">${s}</div></div></div>`;
  if(r.tab==='tb'){
    let D=0,C=0;const body=[];
    accts.filter(a=>bal[a.code]).forEach(a=>{const n=VT.round(net(a.code));const d=n>0?n:0,c=n<0?-n:0;D+=d;C+=c;body.push([a.code,a.name,a.type,d,c])});
    D=VT.round(D);C=VT.round(C);rows=[['Code','Account','Type','Debit','Credit'],...body.map(b=>[b[0],b[1],b[2],b[3]||'',b[4]||'']),['','Total','',D,C]];
    html=head('Trial balance','As at '+sub)+(body.length?`<div class="tablewrap"><table><thead><tr><th>Code</th><th>Account</th><th>Type</th><th class="num">Debit</th><th class="num">Credit</th></tr></thead><tbody>${body.map(b=>`<tr><td>${esc(b[0])}</td><td>${esc(b[1])}</td><td class="muted">${b[2]}</td><td class="num">${b[3]?money(b[3]):''}</td><td class="num">${b[4]?money(b[4]):''}</td></tr>`).join('')}<tr class="total"><td colspan="3">Total</td><td class="num">${money(D)}</td><td class="num">${money(C)}</td></tr></tbody></table></div>
      <div class="note ${D===C?'ok':'err'}" style="margin:14px 0 0">${D===C?'The trial balance is in balance.':'Out of balance by '+money(Math.abs(D-C))}</div>`:'<div class="empty">No posted entries for this selection yet.</div>');
  }else if(r.tab==='is'){
    const sec=(type,sign)=>accts.filter(a=>a.type===type&&bal[a.code]).map(a=>[a.code,a.name,VT.round(sign*net(a.code))]);
    const rev=sec('Revenue',-1),exp=sec('Expense',1);const R=VT.round(rev.reduce((s,x)=>s+x[2],0)),E=VT.round(exp.reduce((s,x)=>s+x[2],0)),N=VT.round(R-E);
    rows=[['Section','Code','Account','Amount'],...rev.map(x=>['Revenue',...x]),['Revenue','','Total revenue',R],...exp.map(x=>['Expenses',...x]),['Expenses','','Total expenses',E],['','','Net surplus (deficit)',N]];
    const part=(t,arr,tot,lbl)=>`<tr class="group"><td colspan="3">${t}</td></tr>${arr.map(x=>`<tr><td>${x[0]}</td><td>${esc(x[1])}</td><td class="num">${money(x[2])}</td></tr>`).join('')||'<tr><td colspan="3" class="muted">None</td></tr>'}<tr class="total"><td colspan="2">${lbl}</td><td class="num">${money(tot)}</td></tr>`;
    html=head('Income statement','For '+sub)+`<div class="tablewrap"><table><tbody>${part('Revenue',rev,R,'Total revenue')}${part('Expenses',exp,E,'Total expenses')}<tr class="total"><td colspan="2">Net surplus (deficit)</td><td class="num" style="color:${N<0?'var(--danger)':'var(--ok)'}">${N<0?'('+money(-N)+')':money(N)}</td></tr></tbody></table></div>`;
  }else if(r.tab==='bs'){
    const A=accts.filter(a=>a.type==='Asset'&&bal[a.code]).map(a=>[a.code,a.name,VT.round(net(a.code))]);
    const Lb=accts.filter(a=>a.type==='Liability'&&bal[a.code]).map(a=>[a.code,a.name,VT.round(-net(a.code))]);
    const Eq=accts.filter(a=>a.type==='Equity'&&bal[a.code]).map(a=>[a.code,a.name,VT.round(-net(a.code))]);
    const sur=VT.round(accts.filter(a=>a.type==='Revenue').reduce((s,a)=>s-net(a.code),0)-accts.filter(a=>a.type==='Expense').reduce((s,a)=>s+net(a.code),0));
    const TA=VT.round(A.reduce((s,x)=>s+x[2],0)),TL=VT.round(Lb.reduce((s,x)=>s+x[2],0)),TE=VT.round(Eq.reduce((s,x)=>s+x[2],0)+sur);
    rows=[['Section','Code','Account','Amount'],...A.map(x=>['Assets',...x]),['Assets','','Total assets',TA],...Lb.map(x=>['Liabilities',...x]),['Liabilities','','Total liabilities',TL],...Eq.map(x=>['Fund balance',...x]),['Fund balance','','Surplus (deficit) to date',sur],['Fund balance','','Total fund balance',TE]];
    const part=(t,arr,tot,lbl,extra)=>`<tr class="group"><td colspan="3">${t}</td></tr>${arr.map(x=>`<tr><td>${x[0]}</td><td>${esc(x[1])}</td><td class="num">${money(x[2])}</td></tr>`).join('')}${extra||''}${!arr.length&&!extra?'<tr><td colspan="3" class="muted">None</td></tr>':''}<tr class="total"><td colspan="2">${lbl}</td><td class="num">${money(tot)}</td></tr>`;
    html=head('Balance sheet','As at '+sub)+`<div class="tablewrap"><table><tbody>${part('Assets',A,TA,'Total assets')}${part('Liabilities',Lb,TL,'Total liabilities')}${part('Fund balance',Eq,TE,'Total fund balance',`<tr><td></td><td>Surplus (deficit) to date</td><td class="num">${money(sur)}</td></tr>`)}</tbody></table></div>
      <div class="note ${VT.round(TA-TL-TE)===0?'ok':'err'}" style="margin:14px 0 0">${VT.round(TA-TL-TE)===0?'Assets equal liabilities plus fund balance.':'Out of balance by '+money(Math.abs(TA-TL-TE))}</div>`;
  }else{
    const code=r.account||accts[0].code,a=VT.acct(code),dn=VT.debitNormal(a.type);
    const ls=lines.filter(l=>l.acct===code).sort((x,y)=>x.j.date.localeCompare(y.j.date)||x.j.no.localeCompare(y.j.no));
    let run=0;const body=ls.map(l=>{run=VT.round(run+(dn?l.debit-l.credit:l.credit-l.debit));return[l.j.date,l.j.no,l.j.memo,l.desc,l.debit,l.credit,run]});
    rows=[['Date','Entry','Memo','Note','Debit','Credit','Balance'],...body];
    html=head('General ledger · '+esc(code)+' '+esc(a.name),'Through '+sub+' · '+a.type)+(body.length?`<div class="tablewrap"><table><thead><tr><th>Date</th><th>Entry</th><th>Memo</th><th class="num">Debit</th><th class="num">Credit</th><th class="num">Balance</th></tr></thead><tbody>${body.map(b=>`<tr><td>${fmtDate(b[0])}</td><td>${b[1]}</td><td>${esc(b[2])}${b[3]?'<div class="small muted">'+esc(b[3])+'</div>':''}</td><td class="num">${b[4]?money(b[4]):''}</td><td class="num">${b[5]?money(b[5]):''}</td><td class="num">${money(b[6])}</td></tr>`).join('')}</tbody></table></div>`:'<div class="empty">No posted activity on this account.</div>');
  }
  S.repRows=rows;return html;
}

VIEWS.schedules=()=>{
  const db=VT.db;
  const unposted=db.journals.filter(j=>j.status!=='Posted');
  const pr={};db.programs.forEach(p=>pr[p.code]={n:p.name,r:0,e:0});pr['']={n:'No program',r:0,e:0};
  VT.ledger().forEach(l=>{const a=VT.acct(l.acct),k=pr[l.program]?l.program:'';if(a.type==='Revenue')pr[k].r+=l.credit-l.debit;if(a.type==='Expense')pr[k].e+=l.debit-l.credit});
  const prRows=Object.entries(pr).filter(([k,v])=>v.r||v.e);
  const bnk=VT.ledger().filter(l=>l.acct==='1000');
  return `<div class="grid g2">
   <div class="card"><h2>Program summary</h2><p class="hint">Posted revenue and spending per program.</p>
    ${prRows.length?`<div class="tablewrap"><table><thead><tr><th>Program</th><th class="num">Revenue</th><th class="num">Expenses</th><th class="num">Net</th></tr></thead><tbody>${prRows.map(([k,v])=>`<tr><td>${esc(k||'—')} · ${esc(v.n)}</td><td class="num">${money(v.r)}</td><td class="num">${money(v.e)}</td><td class="num">${money(v.r-v.e)}</td></tr>`).join('')}</tbody></table></div>`:'<div class="empty">No posted activity yet.</div>'}</div>
   <div class="card"><h2>Entries not yet posted</h2><p class="hint">Work still moving through review.</p>
    ${unposted.length?`<div class="tablewrap"><table><thead><tr><th>No.</th><th>Memo</th><th class="num">Amount</th><th>Status</th></tr></thead><tbody>${unposted.map(j=>`<tr class="click" data-act="open-entry" data-id="${j.id}"><td>${esc(j.no)}</td><td>${esc(j.memo)}</td><td class="num">${money(VT.totals(j).d)}</td><td>${badge(j.status)}</td></tr>`).join('')}</tbody></table></div>`:'<div class="empty">Everything is posted.</div>'}</div></div>
  <div class="card" style="margin-top:16px"><div class="row between"><div><h2>Cash and bank movements</h2><p class="hint">Every posted line against account 1000.</p></div></div>
    ${bnk.length?`<div class="tablewrap"><table><thead><tr><th>Date</th><th>Entry</th><th>Note</th><th class="num">In</th><th class="num">Out</th></tr></thead><tbody>${bnk.sort((a,b)=>a.j.date.localeCompare(b.j.date)).map(l=>`<tr><td>${fmtDate(l.j.date)}</td><td>${l.j.no}</td><td>${esc(l.desc||l.j.memo)}</td><td class="num">${l.debit?money(l.debit):''}</td><td class="num">${l.credit?money(l.credit):''}</td></tr>`).join('')}</tbody></table></div>`:'<div class="empty">No posted cash movements.</div>'}</div>
  <div class="card" style="margin-top:16px"><div class="row between"><div><h2>Working notes</h2><p class="hint">Reconciliations, explanations and anything a reviewer should know.</p></div></div>
    ${db.schedules.length?`<ul class="list">${db.schedules.slice().reverse().map(s=>`<li><div><b>${esc(s.title)}</b>${s.ref?` · <span class="muted">${esc(s.ref)}</span>`:''}<div class="small muted">${fmtDate(s.date)} · ${esc(VT.userName(s.by))}</div>${s.notes?`<div style="margin-top:4px">${esc(s.notes)}</div>`:''}</div>${(s.by===me.id||manage())?`<button class="btn sm danger" data-act="sched-del" data-id="${s.id}">Remove</button>`:''}</li>`).join('')}</ul>`:'<div class="empty">No notes yet.</div>'}
    ${(VT.can('prepare')||manage())?`<div style="margin-top:18px;padding-top:18px;border-top:1px solid var(--line2)"><h3 style="font-size:15px;margin-bottom:12px">Add a note</h3>
     <div class="cols3"><div class="field"><label class="f">Title</label><input id="s-title" placeholder="e.g. Bank reconciliation"></div><div class="field"><label class="f">Date</label><input type="date" id="s-date" value="${VT.todayStr()}"></div><div class="field"><label class="f">Related entry</label><select id="s-ref"><option value="">None</option>${db.journals.map(j=>`<option value="${j.no}">${j.no} · ${esc(j.memo.slice(0,34))}</option>`).join('')}</select></div></div>
     <div class="field"><label class="f">Notes</label><textarea id="s-notes" style="min-height:70px;font-family:inherit;font-size:14px"></textarea></div><button class="btn primary" data-act="sched-add">Save note</button></div>`:''}</div>`;
};

const ro=()=>!manage()?'<div class="note">You have view-only access here. Ask an administrator to make changes.</div>':'';
VIEWS.accounts=()=>{
  const db=VT.db;
  return `${ro()}<div class="grid g2" style="align-items:start">
  <div class="card"><div class="row between" style="margin-bottom:12px"><div><h2>Chart of accounts</h2><p class="hint" style="margin:0">${db.accounts.length} accounts</p></div>${manage()?'<button class="btn sm primary" data-act="acct-new">+ Account</button>':''}</div>
   <div class="tablewrap"><table><thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Status</th>${manage()?'<th></th>':''}</tr></thead><tbody>${db.accounts.map(a=>`<tr><td><b>${esc(a.code)}</b></td><td>${esc(a.name)}</td><td class="muted">${a.type}</td><td>${badge2(a.active)}</td>${manage()?`<td><button class="btn sm" data-act="acct-edit" data-id="${esc(a.code)}">Edit</button></td>`:''}</tr>`).join('')}</tbody></table></div></div>
  <div class="card"><div class="row between" style="margin-bottom:12px"><div><h2>Programs</h2><p class="hint" style="margin:0">${db.programs.length} programs</p></div>${manage()?'<button class="btn sm primary" data-act="prog-new">+ Program</button>':''}</div>
   <div class="tablewrap"><table><thead><tr><th>Code</th><th>Name</th><th>Status</th>${manage()?'<th></th>':''}</tr></thead><tbody>${db.programs.map(p=>`<tr><td><b>${esc(p.code)}</b></td><td>${esc(p.name)}</td><td>${badge2(p.active)}</td>${manage()?`<td><button class="btn sm" data-act="prog-edit" data-id="${esc(p.code)}">Edit</button></td>`:''}</tr>`).join('')}</tbody></table></div></div></div>`;
};
const badge2=a=>`<span class="badge ${a?'b-active':'b-off'}">${a?'Active':'Inactive'}</span>`;
function acctModal(code){
  const a=code?VT.acct(code):{code:'',name:'',type:'Asset',active:true};
  openModal(`<div class="mhead"><h2>${code?'Edit account':'New account'}</h2><button class="icon-btn" data-act="close">×</button></div><div class="mbody"><div id="merr"></div>
   <div class="cols2"><div class="field"><label class="f">Code</label><input id="a-code" value="${esc(a.code)}" ${code?'disabled':''} placeholder="e.g. 5400"></div><div class="field"><label class="f">Type</label><select id="a-type">${VT.TYPES.map(t=>`<option ${t===a.type?'selected':''}>${t}</option>`).join('')}</select></div></div>
   <div class="field"><label class="f">Name</label><input id="a-name" value="${esc(a.name)}"></div>
   <label class="row small"><input type="checkbox" id="a-act" ${a.active?'checked':''} style="width:auto"> Active (available for new entries)</label></div>
   <div class="mfoot"><button class="btn" data-act="close">Cancel</button><button class="btn primary" data-act="save-acct" data-new="${code?'':'1'}" data-id="${esc(code||'')}">Save account</button></div>`,'narrow');
}
function progModal(code){
  const p=code?VT.db.programs.find(x=>x.code===code):{code:'',name:'',active:true};
  openModal(`<div class="mhead"><h2>${code?'Edit program':'New program'}</h2><button class="icon-btn" data-act="close">×</button></div><div class="mbody"><div id="merr"></div>
   <div class="field"><label class="f">Code</label><input id="p-code" value="${esc(p.code)}" ${code?'disabled':''} placeholder="e.g. SCH"></div>
   <div class="field"><label class="f">Name</label><input id="p-name" value="${esc(p.name)}"></div>
   <label class="row small"><input type="checkbox" id="p-act" ${p.active?'checked':''} style="width:auto"> Active</label></div>
   <div class="mfoot"><button class="btn" data-act="close">Cancel</button><button class="btn primary" data-act="save-prog" data-new="${code?'':'1'}" data-id="${esc(code||'')}">Save program</button></div>`,'narrow');
}

VIEWS.periods=()=>{
  const db=VT.db;
  return `${ro()}<div class="card"><div class="row between" style="margin-bottom:14px"><div><h2>Accounting periods</h2><p class="hint" style="margin:0">Entries can only be saved for posting into an open period.</p></div>
   ${manage()?`<div class="row"><input type="month" id="per-new" style="width:170px"><button class="btn primary" data-act="period-add">Add period</button></div>`:''}</div>
   <div class="tablewrap"><table><thead><tr><th>Period</th><th>Status</th><th class="num">Entries</th><th class="num">Posted</th>${manage()?'<th></th>':''}</tr></thead><tbody>
   ${db.periods.slice().reverse().map(p=>{const js=db.journals.filter(j=>j.periodId===p.id);return `<tr><td><b>${perLabel(p.id)}</b></td><td>${badge(p.status)}</td><td class="num">${js.length}</td><td class="num">${js.filter(j=>j.status==='Posted').length}</td>${manage()?`<td class="right"><button class="btn sm" data-act="period-set" data-id="${p.id}" data-s="${p.status==='Open'?'Closed':'Open'}">${p.status==='Open'?'Close period':'Reopen'}</button></td>`:''}</tr>`}).join('')}</tbody></table></div></div>`;
};

VIEWS.users=()=>{
  const db=VT.db;
  return `${ro()}<div class="card"><div class="row between" style="margin-bottom:14px"><div><h2>People</h2><p class="hint" style="margin:0">${db.users.filter(u=>u.active).length} active of ${db.users.length}</p></div>${manage()?'<button class="btn primary" data-act="user-new">+ Add user</button>':''}</div>
   <div class="tablewrap"><table><thead><tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Added</th>${manage()?'<th></th>':''}</tr></thead><tbody>
   ${db.users.map(u=>`<tr><td><b>${esc(u.name)}</b>${u.id===me.id?' <span class="muted small">(you)</span>':''}</td><td class="mono">${esc(u.username)}</td><td><span class="badge b-role">${u.role}</span></td><td>${badge2(u.active)}</td><td class="muted">${fmtDate((u.created||'').slice(0,10))}</td>${manage()?`<td><button class="btn sm" data-act="user-edit" data-id="${u.id}">Edit</button></td>`:''}</tr>`).join('')}</tbody></table></div></div>
  <h3 style="margin:26px 0 12px">What each role can do</h3>
  <div class="grid g4">${Object.keys(VT.ROLE_INFO).map(r=>`<div class="card rolecard"><h3>${r}</h3><p>${VT.ROLE_INFO[r]}</p></div>`).join('')}</div>`;
};
function userModal(id){
  const u=id?VT.db.users.find(x=>x.id===id):{username:'',name:'',role:'Preparer',active:true};
  openModal(`<div class="mhead"><h2>${id?'Edit user':'Add user'}</h2><button class="icon-btn" data-act="close">×</button></div><div class="mbody"><div id="merr"></div>
   <div class="field"><label class="f">Full name</label><input id="u-name" value="${esc(u.name)}"></div>
   <div class="cols2"><div class="field"><label class="f">Username</label><input id="u-user" value="${esc(u.username)}" autocomplete="off"></div><div class="field"><label class="f">Role</label><select id="u-role">${Object.keys(VT.PERMS).map(r=>`<option ${r===u.role?'selected':''}>${r}</option>`).join('')}</select></div></div>
   <div class="field"><label class="f">${id?'New password (leave blank to keep the current one)':'Password'}</label><input type="password" id="u-pass" autocomplete="new-password" placeholder="At least 6 characters"></div>
   <label class="row small"><input type="checkbox" id="u-act" ${u.active?'checked':''} style="width:auto"> Active (can sign in)</label></div>
   <div class="mfoot"><button class="btn" data-act="close">Cancel</button><button class="btn primary" data-act="save-user" data-id="${id||''}">Save user</button></div>`,'narrow');
}

const TEMPLATE=`date,reference,account,program,description,debit,credit
2026-09-15,OLD-001,1000,GEN,Opening cash,250000,
2026-09-15,OLD-001,3000,GEN,Opening fund balance,,250000
2026-09-30,OLD-002,5300,GEN,September rent,40000,
2026-09-30,OLD-002,1000,GEN,Paid from bank,,40000
`;
VIEWS.import=()=>{
  if(!VT.can('import'))return `<div class="note warn">Only administrators can import records. Ask an administrator if you need earlier records brought in.</div>`;
  return `<div class="grid g2" style="align-items:start"><div class="card"><h2>1 · Choose your records</h2><p class="hint">Each line needs a date, an account, and a debit or credit. Lines that share a reference and date form one entry, and each entry must balance.</p>
   <div class="row" style="margin-bottom:14px"><button class="btn sm" data-act="imp-template">Download CSV template</button><input type="file" id="imp-file" accept=".csv,text/csv,text/plain"></div>
   <div class="field"><label class="f">Or paste CSV text</label><textarea id="imp-text" spellcheck="false" placeholder="date,reference,account,program,description,debit,credit">${esc(S.impText)}</textarea></div>
   <div class="row"><button class="btn primary" data-act="imp-check">Check records</button><button class="btn" data-act="imp-run" id="imp-run" disabled>Import into the books</button></div></div>
   <div class="card"><h2>2 · Review</h2><p class="hint">Problems are listed here. Nothing is imported until every row passes.</p><div id="imp-result"><div class="empty">Check your records to see a summary.</div></div></div></div>
   <div class="note" style="margin-top:16px">Imported entries are posted straight to the ledger. Months that did not exist are added as <b>Closed</b> periods so earlier years stay protected.</div>`;
};
function impCheck(){
  S.impText=$('#imp-text').value;const r=VT.importCheck(S.impText);const el=$('#imp-result');
  const good=!r.errors.length&&r.groups.length>0;S.impOk=good;$('#imp-run').disabled=!good;
  const dup=r.groups.filter(g=>g.dup).length;
  el.innerHTML=(r.errors.length?`<div class="note err"><b>${r.errors.length} problem${r.errors.length>1?'s':''} found</b><ul class="errlist">${r.errors.slice(0,25).map(e=>`<li>${esc(e)}</li>`).join('')}</ul>${r.errors.length>25?'<div class="small">…and more.</div>':''}</div>`:good?`<div class="note ok"><b>Ready to import.</b> ${r.groups.length-dup} new entr${r.groups.length-dup===1?'y':'ies'} from ${r.lineCount} lines${dup?`, ${dup} already imported (will be skipped)`:''}.</div>`:'<div class="note warn">No usable rows were found.</div>')
   +(r.groups.length?`<div class="tablewrap"><table><thead><tr><th>Reference</th><th>Date</th><th class="num">Lines</th><th class="num">Debits</th><th class="num">Credits</th><th></th></tr></thead><tbody>${r.groups.map(g=>`<tr><td>${esc(g.ref)}</td><td>${fmtDate(g.date)}</td><td class="num">${g.lines.length}</td><td class="num">${money(g.d)}</td><td class="num">${money(g.c)}</td><td>${g.bad?'<span class="badge b-closed">Unbalanced</span>':g.dup?'<span class="badge b-draft">Duplicate</span>':'<span class="badge b-open">OK</span>'}</td></tr>`).join('')}</tbody></table></div>`:'');
}

VIEWS.audit=()=>{
  const acts=[...new Set(VT.db.audit.map(a=>a.action))].sort();
  return `<div class="tools"><div class="field" style="flex:1;min-width:220px"><label class="f">Search</label><input id="au-q" value="${esc(S.aud.q)}" placeholder="User, action or detail…"></div>
   <div class="field"><label class="f">Action</label><select id="au-act"><option value="">All actions</option>${acts.map(a=>`<option ${a===S.aud.action?'selected':''}>${esc(a)}</option>`).join('')}</select></div>
   <button class="btn sm" data-act="audit-export">Export CSV</button></div><div class="card" style="padding:0" id="au-list">${auditTable()}</div>`;
};
function auditRows(){const q=S.aud.q.toLowerCase();return VT.db.audit.slice().reverse().filter(a=>(!S.aud.action||a.action===S.aud.action)&&(!q||(a.user+' '+a.action+' '+a.detail).toLowerCase().includes(q)))}
function auditTable(){const r=auditRows();if(!r.length)return '<div class="empty">No events match.</div>';
  return `<div class="tablewrap" style="border:0"><table><thead><tr><th>When</th><th>User</th><th>Action</th><th>Detail</th></tr></thead><tbody>${r.slice(0,300).map(a=>`<tr><td class="muted" style="white-space:nowrap">${fmtTs(a.ts)}</td><td class="mono">${esc(a.user)}</td><td><b>${esc(a.action)}</b></td><td>${esc(a.detail)}</td></tr>`).join('')}</tbody></table></div>${r.length>300?`<div class="empty small">Showing the latest 300 of ${r.length}. Export to see everything.</div>`:''}`}

VIEWS.system=()=>{
  const db=VT.db;
  return `<div class="grid g2" style="align-items:start">
   <div class="card"><h2>Sample data</h2><p class="hint">Adds eight example entries in every stage of review so you can try the whole process.</p><button class="btn primary" data-act="sample">Load sample entries</button></div>
   <div class="card"><h2>Backup & restore</h2><p class="hint">Download everything in this workspace, or restore from a backup file.</p>
     <div class="row"><button class="btn" data-act="backup">Download backup</button><label class="btn" style="cursor:pointer">Restore from file<input type="file" id="restore-file" accept=".json,application/json" class="hidden"></label></div></div>
   <div class="card"><h2>Workspace size</h2><p class="hint">What is stored in this browser.</p><ul class="list"><li>Journal entries<b>${db.journals.length}</b></li><li>Accounts<b>${db.accounts.length}</b></li><li>Users<b>${db.users.length}</b></li><li>Audit events<b>${db.audit.length}</b></li></ul></div>
   <div class="card" style="border-color:rgba(248,113,113,.35)"><h2>Reset workspace</h2><p class="hint">Removes every entry, note and audit event, and restores the default accounts, periods and users. This cannot be undone.</p><button class="btn danger" data-act="reset">Reset everything</button></div></div>`;
};

document.addEventListener('click',e=>{
  const t=e.target.closest('[data-act]');if(!t)return;
  const act=t.dataset.act,id=t.dataset.id;
  const run=(r,msg,after)=>{if(r.ok){if(msg)toast(msg,'ok');after&&after(r)}else fail(r)};
  switch(act){
    case 'close':closeModal();break;
    case 'signout':VT.logout();location.replace(VT.PAGES.login);break;
    case 'goto-filter':S.jf.status=t.dataset.f;S.jf.q='';break;
    case 'tb':S.rep.tab='tb';break;
    case 'new-entry':e.preventDefault();openEditor();break;
    case 'open-entry':openEntry(id);break;
    case 'edit-entry':openEditor(id);break;
    case 'jtab':S.jf.status=t.dataset.s;rerender(true);break;
    case 'add-line':{const rows=collectLines();rows.push({acct:'',program:'',desc:'',debit:0,credit:0});$('#e-lines').innerHTML=rows.map(lineRow).join('');updBal();break}
    case 'del-line':{const tr=t.closest('tr'),rows=collectLines();rows.splice(+tr.dataset.i,1);if(rows.length<2)rows.push({acct:'',program:'',desc:'',debit:0,credit:0});$('#e-lines').innerHTML=rows.map(lineRow).join('');updBal();break}
    case 'save-draft':{
      const bodyId=$('.mbody').dataset.id;
      const r=VT.saveJournal({id:bodyId||null,date:$('#e-date').value,ref:$('#e-ref').value,memo:$('#e-memo').value,lines:collectLines()});
      if(r.ok){toast('Draft saved as '+r.journal.no,'ok');rerender(true);openEntry(r.journal.id)}
      else $('#ederr').innerHTML=`<div class="note err"><ul class="errlist" style="margin:0">${r.errors.map(x=>`<li>${esc(x)}</li>`).join('')}</ul></div>`;
      break}
    case 'submit':{const rv=$('#rev').value;const r=VT.submit(id,rv);
      if(r.ok){toast('Submitted for review.','ok');closeModal();rerender(true)}else{fail(r);if(r.errors&&r.errors.length>1)toast(r.errors.length+' problems — edit the entry to fix them.','err')}break}
    case 'approve':run(VT.approve(id),'Entry approved.',()=>{closeModal();rerender(true)});break;
    case 'return':
      openModal(`<div class="mhead"><h2>Return to preparer</h2></div><div class="mbody"><p class="muted" style="margin-top:0">Tell the preparer what needs to change.</p><textarea id="ret-reason" style="font-family:inherit;font-size:14px" placeholder="Reason"></textarea></div><div class="mfoot"><button class="btn" data-act="close">Cancel</button><button class="btn danger" data-act="return-go" data-id="${id}">Return entry</button></div>`,'narrow');break;
    case 'return-go':run(VT.reject(id,$('#ret-reason').value),'Entry returned to the preparer.',()=>{closeModal();rerender(true)});break;
    case 'post':run(VT.post(id),'Entry posted to the ledger.',()=>{closeModal();rerender(true)});break;
    case 'del-entry':ask('Delete this draft?','This removes the draft permanently.','Delete draft',()=>run(VT.removeJournal(id),'Draft deleted.',()=>{closeModal();rerender(true)}),()=>openEntry(id),true);break;
    case 'reverse':ask('Create a reversing entry?','A new draft is created with debits and credits swapped. It still needs review and posting.','Create draft',()=>{const r=VT.reverse(id);if(r.ok){toast('Reversing draft '+r.journal.no+' created.','ok');rerender(true);openEntry(r.journal.id)}else fail(r)},()=>openEntry(id));break;
    case 'ask-yes':{const cb=ask.cb;closeModal();cb&&cb();break}
    case 'ask-no':{const n=ask.no;closeModal();n&&n();break}
    case 'rtab':S.rep.tab=t.dataset.t;rerender(true);break;
    case 'export-rep':VT.download('voctech-'+S.rep.tab+'-'+VT.todayStr()+'.csv',VT.csv(S.repRows));break;
    case 'print':window.print();break;
    case 'acct-new':acctModal();break;
    case 'acct-edit':acctModal(id);break;
    case 'save-acct':{const r=VT.saveAccount({isNew:!!t.dataset.new,code:$('#a-code').value,name:$('#a-name').value,type:$('#a-type').value,active:$('#a-act').checked});
      if(r.ok){toast('Account saved.','ok');closeModal();rerender(true)}else $('#merr').innerHTML=`<div class="note err">${esc(r.error)}</div>`;break}
    case 'prog-new':progModal();break;
    case 'prog-edit':progModal(id);break;
    case 'save-prog':{const r=VT.saveProgram({isNew:!!t.dataset.new,code:$('#p-code').value,name:$('#p-name').value,active:$('#p-act').checked});
      if(r.ok){toast('Program saved.','ok');closeModal();rerender(true)}else $('#merr').innerHTML=`<div class="note err">${esc(r.error)}</div>`;break}
    case 'user-new':userModal();break;
    case 'user-edit':userModal(id);break;
    case 'save-user':{const r=VT.saveUser({id:id||null,name:$('#u-name').value,username:$('#u-user').value,role:$('#u-role').value,password:$('#u-pass').value,active:$('#u-act').checked});
      if(r.ok){toast('User saved.','ok');closeModal();rerender(true)}else $('#merr').innerHTML=`<div class="note err">${esc(r.error)}</div>`;break}
    case 'period-add':run(VT.addPeriod($('#per-new').value),'Period added.',()=>rerender(true));break;
    case 'period-set':run(VT.setPeriod(id,t.dataset.s),'Period '+(t.dataset.s==='Closed'?'closed':'reopened')+'.',()=>rerender(true));break;
    case 'sched-add':run(VT.addSchedule({title:$('#s-title').value,date:$('#s-date').value,ref:$('#s-ref').value,notes:$('#s-notes').value}),'Note saved.',()=>rerender(true));break;
    case 'sched-del':run(VT.delSchedule(id),'Note removed.',()=>rerender(true));break;
    case 'imp-template':VT.download('voctech-import-template.csv',TEMPLATE);break;
    case 'imp-check':impCheck();break;
    case 'imp-run':{S.impText=$('#imp-text').value;const r=VT.importApply(S.impText);
      if(r.ok){toast(r.made+' entr'+(r.made===1?'y':'ies')+' imported'+(r.skipped?', '+r.skipped+' skipped':'')+'.','ok');S.impText='';rerender(true)}else fail(r);break}
    case 'audit-export':VT.download('voctech-audit-'+VT.todayStr()+'.csv',VT.csv([['When','User','Action','Detail'],...auditRows().map(a=>[a.ts,a.user,a.action,a.detail])]));break;
    case 'sample':run(VT.loadSample(),'Sample entries added.');break;
    case 'backup':VT.download('voctech-backup-'+VT.todayStr()+'.json',VT.backup(),'application/json');break;
    case 'reset':ask('Reset the whole workspace?','Every entry, note and audit event will be deleted and the defaults restored. This cannot be undone.','Reset everything',()=>run(VT.resetAll(),'Workspace reset.',()=>rerender(true)),null,true);break;
  }
});
document.addEventListener('input',e=>{
  const t=e.target;
  if(t.closest('#e-lines'))updBal();
  if(t.id==='e-date'){const el=$('#e-per');if(el)el.value=perLabel((t.value||'').slice(0,7))}
  if(t.id==='jq'){S.jf.q=t.value;$('#jlist').innerHTML=journalTable()}
  if(t.id==='au-q'){S.aud.q=t.value;$('#au-list').innerHTML=auditTable()}
});
document.addEventListener('change',e=>{
  const t=e.target;
  if(t.id==='r-per'){S.rep.period=t.value;rerender(true)}
  if(t.id==='r-prog'){S.rep.program=t.value;rerender(true)}
  if(t.id==='r-acc'){S.rep.account=t.value;rerender(true)}
  if(t.id==='au-act'){S.aud.action=t.value;$('#au-list').innerHTML=auditTable()}
  if(t.id==='imp-file'&&t.files[0]){const rd=new FileReader();rd.onload=()=>{$('#imp-text').value=rd.result;impCheck()};rd.readAsText(t.files[0]);t.value=''}
  if(t.id==='restore-file'&&t.files[0]){const f=t.files[0];const rd=new FileReader();rd.onload=()=>ask('Restore this backup?','Current data will be replaced by the contents of <b>'+esc(f.name)+'</b>.','Restore',()=>{const r=VT.restore(rd.result);if(r.ok){toast('Backup restored.','ok');rerender(true)}else fail(r)},null,true);rd.readAsText(f);t.value=''}
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeModal()});
window.addEventListener('hashchange',shell);
window.addEventListener('storage',e=>{if(e.key&&e.key.indexOf('voctech')===0&&!$('#ovl')){const a=document.activeElement;if(!a||!/INPUT|TEXTAREA|SELECT/.test(a.tagName))rerender(true)}});

async function boot(){
  me=me||user;
  try{
    const res=await fetch('/api/bootstrap');
    if(res.ok){
      const live=await res.json();
      if(live.users&&live.users.length)live.users=live.users.map(u=>({...u,role:u.role?u.role[0].toUpperCase()+u.role.slice(1):'Admin'}));
     Object.assign(VT.getDB(),live);

    }
  }catch(e){}
  if(IS_ADMIN_PAGE&&(me.role||'').toLowerCase()!=='admin'){
    $('#root').innerHTML='<div style="min-height:100vh;display:grid;place-items:center;padding:24px"><div class="card" style="max-width:460px;padding:24px"><h2>Admin access only</h2><p class="muted">You are signed in as '+esc(me.name)+' ('+esc(me.role)+').</p><button class="btn primary" id="so">Sign out</button></div></div>';
    $('#so').onclick=()=>{VT.logout();location.replace(VT.PAGES.login)};return;
  }
  shell();
}
boot();
})();
</script>
</body></html>
