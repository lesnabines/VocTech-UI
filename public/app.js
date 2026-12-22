document.addEventListener('DOMContentLoaded',()=>{
 document.getElementById('print-report')?.addEventListener('click',()=>window.print());
 const table=document.getElementById('journal-lines');
 const rename=()=>table?.querySelectorAll('tbody tr').forEach((r,i)=>r.querySelectorAll('[name]').forEach(el=>el.name=el.name.replace(/lines\[\d+\]/,`lines[${i}]`)));
 document.getElementById('add-line')?.addEventListener('click',()=>{const rows=table.querySelectorAll('tbody tr');if(rows.length>=200)return;const row=rows[0].cloneNode(true);row.querySelectorAll('input').forEach(el=>el.value=el.classList.contains('amount')?'0.00':'');row.querySelectorAll('select').forEach(el=>el.selectedIndex=0);table.tBodies[0].append(row);rename();});
 table?.addEventListener('click',e=>{if(e.target.classList.contains('remove-line')&&table.tBodies[0].rows.length>2){e.target.closest('tr').remove();rename();}});
 document.getElementById('account-search')?.addEventListener('input',e=>document.querySelectorAll('.account-item').forEach(el=>el.hidden=!el.querySelector('summary').textContent.toLowerCase().includes(e.target.value.toLowerCase())));
});

document.addEventListener('DOMContentLoaded',()=>{
 const bank=document.getElementById('bank-items');
 const nameRows=()=>bank?.querySelectorAll('tbody tr').forEach((r,i)=>r.querySelectorAll('input,select').forEach(el=>{const key=el.dataset.key||el.name.match(/\[([^\]]+)\]$/)[1];el.name=`data[items][${i}][${key}]`;}));
 document.getElementById('add-bank-item')?.addEventListener('click',()=>{if(bank.tBodies[0].rows.length>=500)return;bank.tBodies[0].append(document.getElementById('bank-template').content.cloneNode(true));nameRows();});
 bank?.addEventListener('click',e=>{if(e.target.classList.contains('remove-bank')){e.target.closest('tr').remove();nameRows();}});
});
