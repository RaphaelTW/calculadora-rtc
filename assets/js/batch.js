'use strict';
const RtcBatch=(()=>{
 let editingIncidence=null;
 const selected=new Set();let selectedRecords=[],sortKey='',sortDirection=1;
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
  return `<tr><td><input type="checkbox" data-batch-select="${esc(record.id)}" aria-label="Selecionar ${esc(label)} ${esc(record.number||'sem número')}" ${!record.complete||busy?'disabled':''} ${record.complete&&selected.has(record.id)?'checked':''}></td><td><strong>${esc(label)} ${esc(record.number||'sem número')}</strong><small>${esc(record.items)} item(ns) · ${record.regime==='simples'?'Simples Nacional':'Regular'}</small></td><td><strong>${esc(record.issuer||'Emitente não informado')}</strong><small>${esc(record.name)}</small>${record.historyDuplicates?'<small class="error-text">Chave presente no histórico de cálculos. Confira antes de repetir.</small>':''}${record.batchDuplicates?'<small class="error-text">Chave também presente no lote atual.</small>':''}${record.warning?'<small>'+esc(record.warning)+'</small>':''}</td><td title="${esc(record.recipientName||'')}"><span class="batch-party-name">${esc(record.recipientName||'—')}</span></td><td><span class="badge ${record.complete?'positive':record.totals?'negative':''}">${esc(status)}</span>${record.historyId?'<small>Histórico #'+esc(record.historyId)+'</small>':record.complete?'<small>Aguardando Salvar</small>':''}${(record.warnings||[]).map(w=>'<small class="error-text">'+esc(w)+'</small>').join('')}</td><td>${esc(money(record.totals?.cbs))}</td><td>${esc(money(record.totals?.ibs))}</td><td>${esc(money(record.totals?.ibsCbs))}</td><td><div class="batch-row-actions"><button type="button" class="button secondary" data-batch-open="${esc(record.id)}">Conferir</button><button type="button" class="button secondary" data-batch-details="${esc(record.id)}" data-blocked="${!record.totals}" ${!record.totals?'disabled':''}>Detalhes</button><button type="button" class="button secondary" data-batch-xml="${esc(record.id)}">Baixar XML</button><button type="button" class="button secondary p-button-destructive" data-batch-remove="${esc(record.id)}">Remover</button></div></td></tr>`;
 }
 function groupFilter(){return {model:$('#batch-group-model').value,source:$('#batch-group-source').value,uf:$('#batch-group-uf').value,city:$('#batch-group-city').value};}
 function matchesGroupFilter(record,filter){
  const address=record.addresses?.[filter.source];
  return (!filter.model||record.model===filter.model)
   &&(!filter.uf||address?.uf===filter.uf)
   &&(!filter.city||address?.city===filter.city);
 }
 function groupRecords(filter){
  return records.filter(r=>!r.complete&&filter.model&&r.addresses?.[filter.source]&&matchesGroupFilter(r,filter));
 }
 function fillGroupSelect(select,options){const old=select.value;select.innerHTML='<option value="">Selecione</option>'+options.map(([v,label])=>'<option value="'+esc(v)+'">'+esc(label)+'</option>').join('');select.value=options.some(([v])=>v===old)?old:'';}
 function renderGroups(){
  const model=$('#batch-group-model');fillGroupSelect(model,[...new Set(records.map(r=>r.model))].map(v=>[v,historyModelLabels[v]||v]));
  const source=$('#batch-group-source'),oldSource=source.value;
  const hasRecipient=records.some(r=>(!model.value||r.model===model.value)&&r.addresses?.recipient);
  const sources=hasRecipient?['issuer','recipient']:['issuer'];
  setSelectOptions(source,sources.map(key=>[key,addressSourceLabels[key]]),sources.includes(oldSource)?oldSource:'issuer');
  if(source.value!==oldSource){$('#batch-group-uf').value='';$('#batch-group-city').value='';}
  let filter=groupFilter();const available=records.filter(r=>filter.model&&r.model===filter.model&&r.addresses?.[filter.source]);fillGroupSelect($('#batch-group-uf'),[...new Set(available.map(r=>r.addresses[filter.source].uf))].sort().map(v=>[v,v]));
  filter=groupFilter();const cities=filter.uf?available.filter(r=>r.addresses[filter.source].uf===filter.uf):[];const seen=new Map();for(const r of cities){const a=r.addresses[filter.source];seen.set(a.city,(a.name||'Município')+' · '+a.city);}fillGroupSelect($('#batch-group-city'),[...seen.entries()].sort((a,b)=>a[1].localeCompare(b[1],'pt-BR')));
  filter=groupFilter();const count=filter.model&&filter.uf&&filter.city?groupRecords(filter).length:0;$('#batch-group-count').textContent=count?`${count} documento(s) pendente(s) com este tipo e endereço.`:'Selecione tipo, origem, UF e município presentes nos XML pendentes. Endereços incompletos exigem conferência individual.';
  if(state.batchId)$('#batch-group-count').textContent='Finalize ou cancele a conferência aberta na calculadora antes de calcular um grupo.';$('#batch-group-calculate').disabled=busy||!!state.batchId||!count;for(const id of ['model','source','uf','city'])$('#batch-group-'+id).disabled=busy;
 }
 async function calculateGroup(){
  if(busy)return;const filter=groupFilter();const preview=await api('batch-group-preview',{filter});const docs=preview.documents;if(!docs.length)return show('Nenhum documento pendente corresponde ao grupo.');
  const ready=docs.filter(d=>!d.issues.length),blocked=docs.filter(d=>d.issues.length);
  const description=docs.map(d=>`${d.name} · ${d.regime} · ${d.date}\n`+d.items.map(i=>`Item ${i.number}: base ${money(i.base)}; CST ${i.cst||'pendente'}; cClassTrib ${i.cClassTrib||'pendente'}${i.nbs?'; NBS '+i.nbs:''}${i.cIndOp?'; indicador '+i.cIndOp:''}${i.cTribNac?'; cTribNac '+i.cTribNac:''}`).join('\n')+(d.issues.length?'\nPendências: '+d.issues.join('; '):'')).join('\n\n');
  if(!ready.length)return show('Os documentos deste grupo precisam de conferência individual.\n\n'+description,true);
  if(!await RtcUI.confirm(`Confirma o regime, fato gerador, bases e classificações abaixo, inclusive o contexto específico de cada documento?\nConfirma ${filter.uf} / IBGE ${filter.city} como local de incidência para estes documentos, usando o endereço do ${addressSourceLabels[filter.source].toLocaleLowerCase('pt-BR')}?\n\n${ready.length} serão calculados; ${blocked.length} permanecerão pendentes.\n\n${description}`))return;
  for(const doc of blocked)failures.push({name:doc.name,error:doc.issues.join('; ')});
  const completed=[];
  await process(ready,async doc=>{
   const result=await api('batch-group-calculate',{id:doc.id,filter,confirmed:true});
   if(result.complete)completed.push(doc.id);
   else failures.push({name:doc.name,error:'O motor não concluiu o cálculo deste documento. Confira os detalhes no lote.'});
  },true);
  if(completed.length){
   selected.clear();
   completed.forEach(id=>selected.add(id));
   location.hash='batchreview';
  }
 }
 function compareDecimals(left,right){
  const split=value=>{const m=String(value).match(/^(-?)(\d+)(?:\.(\d+))?$/);if(!m)return null;const integer=m[2].replace(/^0+(?=\d)/,'');const fraction=(m[3]||'').replace(/0+$/,'');return {negative:m[1]==='-'&&(integer!=='0'||!!fraction),integer,fraction};};
  const a=split(left),b=split(right);if(!a||!b)return String(left).localeCompare(String(right));if(a.negative!==b.negative)return a.negative?-1:1;
  const sign=a.negative?-1:1;if(a.integer.length!==b.integer.length)return (a.integer.length>b.integer.length?1:-1)*sign;
  if(a.integer!==b.integer)return (a.integer>b.integer?1:-1)*sign;const n=Math.max(a.fraction.length,b.fraction.length),af=a.fraction.padEnd(n,'0'),bf=b.fraction.padEnd(n,'0');return af===bf?0:(af>bf?1:-1)*sign;
 }
 function sortValue(r,key){if(['cbs','ibs','ibsCbs'].includes(key))return r.totals?.[key]??null;if(key==='document')return (historyModelLabels[r.model]||r.model)+' '+(r.number||'');if(key==='issuer')return (r.issuer||'')+' '+(r.name||'');if(key==='status')return r.complete?'Calculado':r.totals?(r.totals.calculated?'Parcial':'Não calculado'):r.ready?'Conferido':'A conferir';return r[key]||'';}
 function visibleRecords(){const q=$('#batch-search').value.trim().toLocaleLowerCase('pt-BR'),status=$('#batch-filter-status').value;const filter=groupFilter();const visible=records.filter(r=>matchesGroupFilter(r,filter)&&(!status||(status==='done'?r.complete:!r.complete))&&[historyModelLabels[r.model],r.number,r.issuer,r.recipientName,r.name].join(' ').toLocaleLowerCase('pt-BR').includes(q));if(sortKey)visible.sort((a,b)=>{const av=sortValue(a,sortKey),bv=sortValue(b,sortKey);if(av===null||bv===null)return av===bv?0:av===null?1:-1;return (['cbs','ibs','ibsCbs'].includes(sortKey)?compareDecimals(av,bv):String(av).localeCompare(String(bv),'pt-BR',{numeric:true}))*sortDirection;});return visible;}
 function renderSort(){for(const button of $$('#batch-head [data-batch-sort]')){const active=button.dataset.batchSort===sortKey;button.closest('th').setAttribute('aria-sort',active?(sortDirection===1?'ascending':'descending'):'none');const icon=button.querySelector('.rtc-icon');if(icon)icon.className='rtc-icon rtc-icon--sort-'+(active&&sortDirection===-1?'desc':'asc');}}

 function updateSelection(){const eligible=visibleRecords().filter(r=>r.complete),count=eligible.filter(r=>selected.has(r.id)).length;const all=$('#batch-select-all');all.disabled=busy||!eligible.length;all.checked=!!eligible.length&&count===eligible.length;all.indeterminate=count>0&&count<eligible.length;$('#batch-selection-count').textContent=selected.size+' documento(s) calculado(s) selecionado(s)';$('#batch-review-selected').disabled=busy||!selected.size;}
 function renderList(){
  renderGroups();
  const visible=visibleRecords();
  for(const id of selected)if(!visible.some(r=>r.id===id&&r.complete))selected.delete(id);
  $('#batch-body').innerHTML=visible.length?visible.map(row).join(''):`<tr><td colspan="9" class="empty">${records.length?'Nenhum documento corresponde aos filtros.':'Selecione os XML para começar. Os documentos aparecerão aqui.'}</td></tr>`;
  $('#batch-failures').innerHTML=failures.length?'<div class="notice"><strong>Arquivos não processados</strong><ul>'+failures.map(f=>'<li>'+esc(f.name)+': '+esc(f.error)+'</li>').join('')+'</ul></div>':'';
  $('#batch-calculate').disabled=busy||!visible.some(r=>r.ready&&!r.complete);
  $('#batch-clear').disabled=busy;$('#batch-files').disabled=busy;
  for(const el of $$('#batch-body button'))el.disabled=busy||el.dataset.blocked==='true';for(const el of $$('#batch-body input'))el.disabled=busy||!records.some(r=>r.id===el.dataset.batchSelect&&r.complete);
  updateSelection();
  renderSort();decorate();
 }
 async function load(){const data=await api('batch-list');records=data.records;fileLimit=data.limits?.files||100;renderList();if(!busy)$('#batch-status').textContent=`${records.length} de ${fileLimit} documentos · ${records.filter(r=>r.ready).length} conferido(s) · ${records.filter(r=>r.complete).length} calculado(s)`;}
 async function process(entries,action,calculating=false){
  if(busy)return;const dialog=$('#batch-processing-dialog');$('#batch-processing-title').textContent=calculating?'Calculando documentos':'Carregando arquivos';$('#batch-processing-message').textContent=calculating?'Aguarde enquanto calculamos os documentos conferidos. Não feche esta página.':'Aguarde enquanto carregamos os arquivos. Não feche esta página.';$('#batch-processing-status').textContent='Preparando processamento…';dialog.showModal();busy=true;stop=false;const progress=$('#batch-progress');progress.hidden=false;$('#batch-loading').hidden=false;progress.max=entries.length||1;progress.value=0;$('#batch-stop').hidden=false;renderList();
  try{for(let i=0;i<entries.length;i++){if(stop)break;$('#batch-status').textContent=`Processando ${i+1} de ${entries.length}…`;$('#batch-processing-status').textContent=`${i+1} de ${entries.length} · ${entries[i].name||'Documento'}`;try{await action(entries[i]);}catch(error){failures.push({name:entries[i].name||'Documento',error:error.message});}progress.value=i+1;await load();}}
  finally{busy=false;$('#batch-files').value='';$('#batch-stop').hidden=true;try{await load();}finally{dialog.close();}}
 }
 async function upload(files){
  const list=Array.from(files);if(!list.length)return;
  if(list.length>fileLimit){await show(`Selecione até ${fileLimit} arquivos por envio.`,true);return;}
  await process(list,async file=>{
   if(!/\.xml$/i.test(file.name))throw Error('Selecione um arquivo XML.');
   const send=async(action='',replaceId='')=>{const form=new FormData();form.append('file',file);if(action)form.append('duplicateAction',action);if(replaceId)form.append('replaceId',replaceId);return api('batch-import',null,form);};
   const result=await send();if(!result.duplicate)return;
   const latest=result.matches[result.matches.length-1];const choice=await RtcUI.batchDuplicate(file.name,latest.name,result.matches.length);
   if(choice==='cancel')return;await send(choice,choice==='replace'?latest.id:'');
  });
 }
 function itemActions(record,item){
  const labels={edit:'Editar',duplicate:'Duplicar',calculate:'Calcular item',xml:'Baixar XML original',delete:'Excluir'};
  const actions=['edit','duplicate',...(['CALCULADO','CALCULO_SIMULADO'].includes(item.status)?[]:['calculate']),'xml','delete'];
  return actions.map(action=>{
   const blocked=action==='duplicate'&&['57','63','91','97'].includes(record.calculation.document.operation.model);
   const label=labels[action];
   return `<button type="button" class="icon-button" data-selected-action="${action}" data-record="${esc(record.id)}" data-number="${esc(item.number)}" aria-label="${label}" title="${blocked?'Documento com prestação agregada: duplicação indisponível':label}" ${blocked?'disabled':''}><span class="rtc-icon rtc-icon--${action==='xml'?'file-xml':action}" aria-hidden="true"></span></button>`;
  }).join('');
 }
 async function renderSelected(){
  const output=$('#batch-selected-output');
  if(!selected.size){output.innerHTML='<div class="notice">Volte ao lote e selecione os documentos calculados para conferir.</div>';return;}
  output.innerHTML='<div class="notice">Carregando documentos selecionados…</div>';
  try{selectedRecords=(await api('batch-selected',{ids:[...selected]})).records;}
  catch(error){output.innerHTML='<div class="notice">Não foi possível abrir a seleção. Volte ao lote e confira os documentos disponíveis.</div>';throw error;}
  output.innerHTML=selectedRecords.map(record=>{
   const result=record.calculation,doc=result.document,op=doc.operation;
   const multiple=doc.items.length>1;
   const calculateAll=multiple&&!result.totals.complete&&(record.generalEdited||doc.items.some(item=>item.batchCopy));
   return `<article class="panel p-card batch-selected-card"><div class="panel-title"><div><h2>Produtos e tributos · ${esc(historyModelLabels[op.model]||op.model)} ${esc(op.number||'sem número')}</h2><p>${esc(record.name)} <span data-save-status="${esc(record.id)}">${result.historyId?' · Salvo no histórico #'+esc(result.historyId):' · Não salvo no histórico'}</span></p></div><div class="batch-row-actions">${calculateAll?`<button type="button" class="button secondary" data-selected-calculate="${esc(record.id)}">Calcular todos</button>`:''}${multiple?`<button type="button" class="button secondary" data-selected-edit="${esc(record.id)}">Editar geral</button>`:''}<button type="button" class="button primary" data-selected-save="${esc(record.id)}" ${!result.totals.complete||result.historyId?'disabled':''}>${result.historyId?'Salvo':'Salvar no histórico'}</button></div></div>${calculationTableMarkup(result,item=>itemActions(record,item))}</article>`;
  }).join('');
 }
 function openIncidenceEditor(id,number=null){
  const record=selectedRecords.find(row=>row.id===id),doc=record?.calculation.document;
  const items=number===null?doc?.items:doc?.items.filter(row=>String(row.number)===number);
  if(!items?.length)throw Error('Item não encontrado na conferência.');
  const general=number===null;
  editingIncidence={id,number,regular:doc.operation.regime==='regular'};
  const form=$('#batch-incidence-form'),source=$('#batch-incidence-source'),uf=$('#batch-incidence-uf'),city=$('#batch-incidence-city'),confirmed=$('#batch-incidence-confirmed');
  const classification=$('#batch-incidence-classification');
  $('#batch-incidence-fields').hidden=!editingIncidence.regular;
  for(const control of [source,uf,city,confirmed])control.disabled=!editingIncidence.regular;
  classification.checked=items.every(item=>item.classificationState==='confirmada');
  classification.required=!classification.checked;
  const op=doc.operation,local=general?null:items[0].batchIncidence;
  const choose=(state,code)=>{
   setSelectOptions(uf,ufOptions(),state);
   setSelectOptions(city,initialMunicipalities(code),code);
   bindIncidenceSelectors(uf,city,confirmed);
   for(const select of [uf,city]){
    const onChange=select.onchange;
    select.onchange=event=>{source.value='manual';onChange(event);};
   }
  };
  if(editingIncidence.regular){
   const addresses=['issuer','recipient'].filter(key=>record.addresses?.[key]);
   const preferred=local?.source||op.batchIncidenceSource;
   setSelectOptions(source,[...addresses,'manual'].map(key=>[key,addressSourceLabels[key]]),addresses.includes(preferred)?preferred:'manual');
   source.onchange=()=>{
    const address=record.addresses?.[source.value];
    confirmed.checked=false;
    if(address)choose(address.uf,address.city);
   };
   choose(local?.uf||op.incidenceUf||'',local?.city||op.incidenceMunicipality||'');
   confirmed.checked=false;
  }
  const scope=general?`dos ${items.length} itens deste documento`:'deste item';
  $('#batch-incidence-title').textContent=general?'Editar geral':'Editar item '+number;
  $('#batch-incidence-description').textContent=general?'Use o endereço como referência e confirme o local de incidência para todos os itens deste documento.':'Use o endereço como referência e confirme o local de incidência aplicável a este item.';
  $('#batch-incidence-confirmed-label').textContent='Confirmo o local de incidência '+scope+'.';
  $('#batch-incidence-classification-label').textContent=general?'Conferi as bases e classificações tributárias '+scope+'.':'Conferi a base e a classificação tributária deste item.';
  form.onsubmit=event=>{
   event.preventDefault();
   const current=editingIncidence;
   if(!current||!form.reportValidity())return;
   const input={id:current.id,confirmClassification:classification.checked};
   if(current.number!==null)input.item=current.number;
   if(current.regular){
    if(city.disabled||!city.value||!confirmed.checked){RtcUI.validation('Confira o município e confirme o local de incidência.');return;}
    input.incidence={source:source.value,uf:uf.value,city:city.value,confirmed:true};
   }
   const submit=$('#batch-incidence-save');
   submit.disabled=true;
   work(async()=>{
    try{await api(current.number===null?'batch-document-incidence':'batch-item-incidence',input);$('#batch-incidence-dialog').close();await renderSelected();}
    finally{submit.disabled=false;}
   });
  };
  $('#batch-incidence-dialog').showModal();
 }
 async function closeReview(){const result=await api('batch-close',{});applyContext(result);}
 async function beforeRoute(page){if(page==='batch'&&!state.batchId&&!$('#page-calculator').hidden){try{sync();await api('save',{document:state.doc});}catch(error){location.hash='calculator';throw error;}}}
 function bind(){
  $('#batch-head').onclick=event=>{const button=event.target.closest('[data-batch-sort]');if(!button||busy)return;const key=button.dataset.batchSort;sortDirection=sortKey===key?-sortDirection:1;sortKey=key;renderList();};

  $('#batch-search').oninput=renderList;$('#batch-filter-status').onchange=renderList;
  $('#batch-select-all').onchange=event=>{for(const r of visibleRecords().filter(r=>r.complete)){if(event.target.checked)selected.add(r.id);else selected.delete(r.id);}renderList();};
  $('#batch-body').onchange=event=>{const id=event.target.dataset.batchSelect;if(!records.some(r=>r.id===id&&r.complete))return;if(event.target.checked)selected.add(id);else selected.delete(id);updateSelection();};
  $('#batch-review-selected').onclick=()=>{if(!busy&&selected.size)location.hash='batchreview';};
  $('#batch-selected-output').onclick=event=>{const button=event.target.closest('[data-selected-action], [data-selected-edit], [data-selected-save], [data-selected-calculate]');if(!button||button.disabled)return;work(async()=>{button.disabled=true;try{
   const id=button.dataset.record;
   if(button.dataset.selectedAction){const action=button.dataset.selectedAction;
    if(action==='xml')await downloadOriginalXml(id);
    else if(action==='edit')openIncidenceEditor(id,button.dataset.number);
    else if(action!=='delete'||await RtcUI.confirm('Excluir este item da simulação? O XML original e os registros já salvos serão preservados.')){await api('batch-item',{id,item:button.dataset.number,action});await renderSelected();}
   }else if(button.dataset.selectedEdit)openIncidenceEditor(button.dataset.selectedEdit);
   else if(button.dataset.selectedSave){const saved=await api('batch-save',{id:button.dataset.selectedSave});const record=selectedRecords.find(r=>r.id===button.dataset.selectedSave);if(record)record.calculation.historyId=saved.id;button.textContent='Salvo';button.dataset.saved='true';const status=button.closest('.batch-selected-card')?.querySelector('[data-save-status]');if(status)status.textContent=' · Salvo no histórico #'+saved.id;}
   else if(button.dataset.selectedCalculate){await api('batch-calculate',{id:button.dataset.selectedCalculate});await renderSelected();}
  }finally{button.disabled=button.dataset.saved==='true';}});};
  $('#batch-incidence-dialog')?.addEventListener('close',()=>{editingIncidence=null;});
  for(const id of ['model','source','uf','city'])$('#batch-group-'+id).onchange=()=>{
   if(id==='model'||id==='source')$('#batch-group-uf').value='';
   if(id!=='city')$('#batch-group-city').value='';
   renderList();
  };
  $('#batch-group-calculate').onclick=()=>work(calculateGroup);
  $('#batch-processing-dialog').addEventListener('cancel',event=>event.preventDefault());
  $('#batch-files').onchange=e=>upload(e.target.files).catch(e=>show(e.message,true));
  const drop=$('#batch-dropzone');drop.ondragover=e=>{e.preventDefault();if(!busy)drop.classList.add('drag');};drop.ondragleave=()=>drop.classList.remove('drag');drop.ondrop=e=>{e.preventDefault();drop.classList.remove('drag');if(!busy)upload(e.dataTransfer.files).catch(error=>show(error.message,true));};
  $('#batch-stop').onclick=()=>{stop=true;$('#batch-status').textContent='O processamento será interrompido após o documento atual.';$('#batch-processing-status').textContent='Aguarde a conclusão do documento atual para interromper.';};
  $('#batch-clear').onclick=()=>work(async()=>{if(busy||!await RtcUI.confirm('Remover todos os documentos deste lote? Os cálculos já salvos no histórico serão mantidos.'))return;if(state.batchId)await closeReview();await api('batch-clear',{});failures=[];await load();});
  $('#batch-calculate').onclick=()=>{const entries=visibleRecords().filter(r=>r.ready&&!r.complete);if(!busy&&entries.length)process(entries,record=>api('batch-calculate',{id:record.id}),true).catch(error=>show(error.message,true));};
  $('#batch-body').onclick=event=>{const button=event.target.closest('button');if(!button||busy)return;work(async()=>{
   if(button.dataset.batchOpen){if(state.batchId&&!await RtcUI.confirm('Descartar a conferência ainda aberta e abrir este documento?'))return;const result=await api('batch-open',{id:button.dataset.batchOpen});applyContext(result);location.hash='calculator';}
   else if(button.dataset.batchXml)await downloadOriginalXml(button.dataset.batchXml);
   else if(button.dataset.batchDetails){const result=await api('batch-details',{id:button.dataset.batchDetails});persistentDetails(result.calculation);}
   else if(button.dataset.batchRemove&&await RtcUI.confirm('Remover este documento do lote? O histórico será mantido.')){if(state.batchId===button.dataset.batchRemove)await closeReview();await api('batch-remove',{id:button.dataset.batchRemove});await load();}
  });};
  $('#batch-save-review').onclick=()=>work(async()=>{sync();const id=state.batchId;const complete=!!state.calculation?.totals?.complete;applyContext(await api('batch-confirm',{id,document:state.doc}));if(complete)await api('batch-save',{id});location.hash='batch';});
  $('#batch-cancel-review').onclick=()=>work(async()=>{await closeReview();location.hash='batch';});
  decorate();
 }
 return {bind,load,syncReview,row,beforeRoute,groupRecords,renderSelected};
})();
