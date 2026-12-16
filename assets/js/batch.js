'use strict';
const RtcBatch=(()=>{
 let records=[],failures=[],busy=false,stop=false,fileLimit=100;
 const applyContext=result=>{state.doc=result.document;state.calculation=result.calculation;state.batchId=result.batchId||null;state.page=1;render();};
 function decorate(){
  for(const el of $$('#page-calculator .button, #page-batch .button')){el.classList.add('p-button','p-button-touch');if(el.classList.contains('primary'))el.classList.add('p-button-primary');else if(!el.classList.contains('p-button-destructive'))el.classList.add('p-button-default');}
 }
 function syncReview(){
  $('#batch-review-banner').hidden=!state.batchId;$('#single-import-panel').hidden=!!state.batchId;decorate();
 }
 function row(record){
  const label=historyModelLabels[record.model]||'Documento',status=record.complete?'Calculado':record.totals?(record.totals.calculated?'Parcial':'Não calculado'):record.ready?'Conferido':'A conferir';
  return `<tr><td><strong>${esc(label)} ${esc(record.number||'sem número')}</strong><small>${esc(record.items)} item(ns) · ${record.regime==='simples'?'Simples Nacional':'Regular'}</small></td><td><strong>${esc(record.issuer||'Emitente não informado')}</strong><small>${esc(record.name)}</small>${record.duplicates?'<small class="error-text">Chave já presente no lote ou histórico. Confira antes de repetir o cálculo.</small>':''}${record.warning?'<small>'+esc(record.warning)+'</small>':''}</td><td title="${esc(record.recipientName||'')}"><span class="batch-party-name">${esc(record.recipientName||'—')}</span></td><td><span class="badge ${record.complete?'positive':record.totals?'negative':''}">${esc(status)}</span>${record.historyId?'<small>Histórico #'+esc(record.historyId)+'</small>':''}${(record.warnings||[]).map(w=>'<small class="error-text">'+esc(w)+'</small>').join('')}</td><td>${esc(money(record.totals?.cbs))}</td><td>${esc(money(record.totals?.ibs))}</td><td>${esc(money(record.totals?.ibsCbs))}</td><td><div class="batch-row-actions"><button type="button" class="button secondary" data-batch-open="${esc(record.id)}">Conferir</button>${record.totals?'<button type="button" class="button secondary" data-batch-details="'+esc(record.id)+'">Detalhes</button>':''}<button type="button" class="button secondary p-button-destructive" data-batch-remove="${esc(record.id)}">Remover</button></div></td></tr>`;
 }
 function groupFilter(){return {model:$('#batch-group-model').value,source:$('#batch-group-source').value,uf:$('#batch-group-uf').value,city:$('#batch-group-city').value};}
 function groupRecords(filter){return records.filter(r=>!r.complete&&r.model===filter.model&&r.addresses?.[filter.source]&&(!filter.uf||r.addresses[filter.source].uf===filter.uf)&&(!filter.city||r.addresses[filter.source].city===filter.city));}
 function fillGroupSelect(select,options){const old=select.value;select.innerHTML='<option value="">Selecione</option>'+options.map(([v,label])=>'<option value="'+esc(v)+'">'+esc(label)+'</option>').join('');select.value=options.some(([v])=>v===old)?old:'';}
 function renderGroups(){
  const model=$('#batch-group-model');fillGroupSelect(model,[...new Set(records.filter(r=>!r.complete).map(r=>r.model))].map(v=>[v,historyModelLabels[v]||v]));
  let filter=groupFilter();const available=groupRecords({...filter,uf:'',city:''});fillGroupSelect($('#batch-group-uf'),[...new Set(available.map(r=>r.addresses[filter.source].uf))].sort().map(v=>[v,v]));
  filter=groupFilter();const cities=filter.uf?groupRecords({...filter,city:''}):[];const seen=new Map();for(const r of cities){const a=r.addresses[filter.source];seen.set(a.city,(a.name||'Município')+' · '+a.city);}fillGroupSelect($('#batch-group-city'),[...seen.entries()].sort((a,b)=>a[1].localeCompare(b[1],'pt-BR')));
  filter=groupFilter();const count=filter.model&&filter.uf&&filter.city?groupRecords(filter).length:0;$('#batch-group-count').textContent=count?`${count} documento(s) pendente(s) com este tipo e endereço.`:'Selecione tipo, origem, UF e município presentes nos XML pendentes. Endereços incompletos exigem conferência individual.';
  if(state.batchId)$('#batch-group-count').textContent='Finalize ou cancele a conferência aberta na calculadora antes de calcular um grupo.';$('#batch-group-calculate').disabled=busy||!!state.batchId||!count;for(const id of ['model','source','uf','city'])$('#batch-group-'+id).disabled=busy;
 }
 async function calculateGroup(){
  if(busy)return;const filter=groupFilter();const preview=await api('batch-group-preview',{filter});const docs=preview.documents;if(!docs.length)return show('Nenhum documento pendente corresponde ao grupo.');
  const ready=docs.filter(d=>!d.issues.length),blocked=docs.filter(d=>d.issues.length);
  const description=docs.map(d=>`${d.name} · ${d.regime} · ${d.date}\n`+d.items.map(i=>`Item ${i.number}: base ${money(i.base)}; CST ${i.cst||'pendente'}; cClassTrib ${i.cClassTrib||'pendente'}${i.nbs?'; NBS '+i.nbs:''}${i.cIndOp?'; indicador '+i.cIndOp:''}${i.cTribNac?'; cTribNac '+i.cTribNac:''}`).join('\n')+(d.issues.length?'\nPendências: '+d.issues.join('; '):'')).join('\n\n');
  if(!ready.length)return show('Os documentos deste grupo precisam de conferência individual.\n\n'+description,true);
  if(!await RtcUI.confirm(`Confirma o regime, fato gerador, bases e classificações abaixo, inclusive o contexto específico de cada documento?\nConfirma ${filter.uf} / IBGE ${filter.city} como local de incidência para estes documentos, usando o endereço do ${filter.source==='issuer'?'emitente':'destinatário/tomador'}?\n\n${ready.length} serão calculados; ${blocked.length} permanecerão pendentes.\n\n${description}`))return;
  for(const doc of blocked)failures.push({name:doc.name,error:doc.issues.join('; ')});
  await process(ready,doc=>api('batch-group-calculate',{id:doc.id,filter,confirmed:true}),true);
 }
 function renderList(){
  $('#batch-body').innerHTML=records.length?records.map(row).join(''):'<tr><td colspan="8" class="empty">Selecione os XML para começar. Os documentos aparecerão aqui.</td></tr>';
  $('#batch-failures').innerHTML=failures.length?'<div class="notice"><strong>Arquivos não processados</strong><ul>'+failures.map(f=>'<li>'+esc(f.name)+': '+esc(f.error)+'</li>').join('')+'</ul></div>':'';
  $('#batch-calculate').disabled=busy||!records.some(r=>r.ready&&!r.complete);
  $('#batch-clear').disabled=busy;$('#batch-files').disabled=busy;
  for(const el of $$('#batch-body button'))el.disabled=busy;
  renderGroups();decorate();
 }
 async function load(){const data=await api('batch-list');records=data.records;fileLimit=data.limits?.files||100;renderList();if(!busy)$('#batch-status').textContent=`${records.length} de ${fileLimit} documentos · ${records.filter(r=>r.ready).length} conferido(s) · ${records.filter(r=>r.complete).length} calculado(s)`;}
 async function process(entries,action,calculating=false){
  if(busy)return;const dialog=$('#batch-processing-dialog');$('#batch-processing-title').textContent=calculating?'Calculando documentos':'Carregando arquivos';$('#batch-processing-message').textContent=calculating?'Aguarde enquanto calculamos os documentos conferidos. Não feche esta página.':'Aguarde enquanto carregamos os arquivos. Não feche esta página.';$('#batch-processing-status').textContent='Preparando processamento…';dialog.showModal();busy=true;stop=false;const progress=$('#batch-progress');progress.hidden=false;$('#batch-loading').hidden=false;progress.max=entries.length||1;progress.value=0;$('#batch-stop').hidden=false;renderList();
  try{for(let i=0;i<entries.length;i++){if(stop)break;$('#batch-status').textContent=`Processando ${i+1} de ${entries.length}…`;$('#batch-processing-status').textContent=`${i+1} de ${entries.length} · ${entries[i].name||'Documento'}`;try{await action(entries[i]);}catch(error){failures.push({name:entries[i].name||'Documento',error:error.message});}progress.value=i+1;await load();}}
  finally{busy=false;$('#batch-files').value='';$('#batch-stop').hidden=true;try{await load();}finally{dialog.close();}}
 }
 async function upload(files){
  const list=Array.from(files);if(!list.length)return;
  const slots=Math.max(0,fileLimit-records.length);if(list.length>slots){await show(`Há espaço para ${slots} documento(s) neste lote. Selecione menos arquivos.`,true);return;}
  await process(list,async file=>{if(!/\.xml$/i.test(file.name))throw Error('Selecione um arquivo XML.');const form=new FormData();form.append('file',file);await api('batch-import',null,form);});
 }
 async function closeReview(){const result=await api('batch-close',{});applyContext(result);}
 async function beforeRoute(page){if(page==='batch'&&!state.batchId&&!$('#page-calculator').hidden){try{sync();await api('save',{document:state.doc});}catch(error){location.hash='calculator';throw error;}}}
 function bind(){
  for(const id of ['model','source','uf','city'])$('#batch-group-'+id).onchange=renderGroups;
  $('#batch-group-calculate').onclick=()=>work(calculateGroup);
  $('#batch-processing-dialog').addEventListener('cancel',event=>event.preventDefault());
  $('#batch-files').onchange=e=>upload(e.target.files).catch(e=>show(e.message,true));
  const drop=$('#batch-dropzone');drop.ondragover=e=>{e.preventDefault();if(!busy)drop.classList.add('drag');};drop.ondragleave=()=>drop.classList.remove('drag');drop.ondrop=e=>{e.preventDefault();drop.classList.remove('drag');if(!busy)upload(e.dataTransfer.files).catch(error=>show(error.message,true));};
  $('#batch-stop').onclick=()=>{stop=true;$('#batch-status').textContent='O processamento será interrompido após o documento atual.';$('#batch-processing-status').textContent='Aguarde a conclusão do documento atual para interromper.';};
  $('#batch-clear').onclick=()=>work(async()=>{if(busy||!await RtcUI.confirm('Remover todos os documentos deste lote? Os cálculos já salvos no histórico serão mantidos.'))return;if(state.batchId)await closeReview();await api('batch-clear',{});failures=[];await load();});
  $('#batch-calculate').onclick=()=>{const entries=records.filter(r=>r.ready&&!r.complete);if(!busy&&entries.length)process(entries,record=>api('batch-calculate',{id:record.id}),true).catch(error=>show(error.message,true));};
  $('#batch-body').onclick=event=>{const button=event.target.closest('button');if(!button||busy)return;work(async()=>{
   if(button.dataset.batchOpen){if(state.batchId&&!await RtcUI.confirm('Descartar a conferência ainda aberta e abrir este documento?'))return;const result=await api('batch-open',{id:button.dataset.batchOpen});applyContext(result);location.hash='calculator';}
   else if(button.dataset.batchDetails){const result=await api('batch-details',{id:button.dataset.batchDetails});persistentDetails(result.calculation);}
   else if(button.dataset.batchRemove&&await RtcUI.confirm('Remover este documento do lote? O histórico será mantido.')){if(state.batchId===button.dataset.batchRemove)await closeReview();await api('batch-remove',{id:button.dataset.batchRemove});await load();}
  });};
  $('#batch-save-review').onclick=()=>work(async()=>{sync();applyContext(await api('batch-confirm',{id:state.batchId,document:state.doc}));location.hash='batch';});
  $('#batch-cancel-review').onclick=()=>work(async()=>{await closeReview();location.hash='batch';});
  decorate();
 }
 return {bind,load,syncReview,row,beforeRoute,groupRecords};
})();
