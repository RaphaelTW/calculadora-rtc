'use strict';
// A revisão confirma dados já existentes. Nenhum código ou local é atribuído por regra fiscal implícita.
function reviewItems(document,item=null){
 return document.items.filter(i=>item===null||String(i.number)===String(item)).map(i=>({
  ...i,confirmable:/^\d{6}$/.test(i.cClassTrib||'')&&(document.operation.regime==='simples'||/^\d{3}$/.test(i.cst||''))
 }));
}
function reviewAddresses(document){
 const op=document.operation??{};
 const recipientIsDestination=!['63','91','97'].includes(String(op.model))&&(String(op.model)!=='57'||op.cte?.ide?.toma3?.toma==='3');
 const destination=op.destinationAddress??(recipientIsDestination?document.recipient?.enderDest:null);
 return [['issuer',document.issuer?.enderEmit],['recipient',destination]]
  .filter(([,a])=>a&&/^[A-Z]{2}$/.test(a.UF||'')&&/^\d{7}$/.test(String(a.cMun||'')))
  .map(([key,a])=>({key,uf:a.UF,municipality:String(a.cMun)}));
}
function bindReviewAddressSource(source,document,uf,city,confirmed){
 const addresses=reviewAddresses(document);
 setSelectOptions(source,[...addresses.map(({key})=>[key,addressSourceLabels[key]]),['manual',addressSourceLabels.manual]],'manual');
 source.onchange=()=>{
  const address=addresses.find(a=>a.key===source.value);
  confirmed.checked=false;
  if(!address)return;
  setSelectOptions(uf,ufOptions(address.uf),address.uf);
  setSelectOptions(city,initialMunicipalities(address.municipality),address.municipality);
  loadIncidenceMunicipalities(uf,city);
 };
 for(const select of [uf,city]){
  const onChange=select.onchange;
  select.onchange=event=>{source.value='manual';onChange?.(event);};
 }
}
let reviewScope=null;
function renderReviewIssues(issues){
 const box=$('#review-issues');box.hidden=!issues.length;
 box.innerHTML=issues.length?'<strong>Ainda falta conferir:</strong><ul>'+issues.map(x=>'<li>'+esc(x)+'</li>').join('')+'</ul>':'';
}
async function requestReview(item=null,force=false){
 sync();
 const validation=await api('validate',{document:state.doc,includeXsd:false,...(item!==null?{item}:{})});
 if(!force&&!validation.issues.length)return false;
 reviewScope=item;
 const op=state.doc.operation;
 $('#review-incidence').hidden=op.regime!=='regular';
 setSelectOptions($('#review-uf'),ufOptions(op.incidenceUf),op.incidenceUf);
 setSelectOptions($('#review-municipality'),initialMunicipalities(op.incidenceMunicipality),op.incidenceMunicipality);
 bindIncidenceSelectors($('#review-uf'),$('#review-municipality'),$('#review-incidence-confirmed'));
 $('#review-incidence-confirmed').checked=op.incidenceConfirmed===true;
 bindReviewAddressSource($('#review-address-source'),state.doc,$('#review-uf'),$('#review-municipality'),$('#review-incidence-confirmed'));
 const items=reviewItems(state.doc,item);
 const preselect=item===null&&!force;
 $('#review-context').textContent=`A importação preservou os dados. Confira ${items.length===1?'o item selecionado':`os ${items.length} itens`} e o contexto da operação antes do envio ao motor local.`;
 if(!$('#review-nfse-context')){const box=document.createElement('div');box.id='review-nfse-context';$('#review-context').after(box);}
 $('#review-nfse-context').hidden=!isNfse();$('#review-nfse-context').innerHTML=isNfse()?`<p>Competência: ${esc(op.competenceDate||'não informada')} · Fato gerador: ${esc(op.factDate)} · Regime IBS/CBS: ${esc(op.regime)}. Para alterar, feche esta revisão e use os dados da operação.</p><label class="rtc-check"><input id="review-nfse-confirmed" type="checkbox" ${op.nfseContextConfirmed?'checked':''}><span>Conferi o regime, a competência e o fato gerador da NFS-e.<span class="required-mark" aria-hidden="true"> *</span></span></label>`:'';
 if(!$('#review-cte-context')){const box=document.createElement('div');box.id='review-cte-context';$('#review-context').after(box);}
 $('#review-cte-context').hidden=!isTransport();$('#review-cte-context').innerHTML=isTransport()?`<label class="rtc-check"><input id="review-cte-confirmed" type="checkbox" ${(isBpe()?op.bpeContextConfirmed:op.cteContextConfirmed)?'checked':''}><span>Conferi o regime, fato gerador e ${isBpe()?'comprador do BP-e':'tomador da prestação CT-e'}.<span class="required-mark" aria-hidden="true"> *</span></span></label>`:'';
 if(!$('#review-nf3e-context')){const box=document.createElement('div');box.id='review-nf3e-context';$('#review-context').after(box);}
 $('#review-nf3e-context').hidden=!isNf3e();$('#review-nf3e-context').innerHTML=isNf3e()?`<label class="rtc-check"><input id="review-nf3e-confirmed" type="checkbox" ${op.nf3eContextConfirmed?'checked':''}><span>Conferi o fato gerador e contexto da instalação NF3e.<span class="required-mark" aria-hidden="true"> *</span></span></label>`:'';
 $('#review-items').innerHTML=items.map(i=>`<tr><td><input class="review-classification" type="checkbox" data-id="${esc(i.number)}" aria-label="Confirmar classificação do item ${esc(i.number)}" ${i.confirmable?'':'disabled'} ${i.confirmable&&(preselect||i.classificationState==='confirmada')?'checked':''}></td><td>${esc(i.number)}</td><td class="description">${esc(i.description||i.code||'Sem descrição')}</td><td>${esc(i.cst||'Pendente')}</td><td>${esc(i.cClassTrib||'Pendente')}</td><td>${esc(money(i.base))}</td><td>${esc(i.classificationState||'pendente')}${i.confirmable?'':' · preencher códigos'}</td><td><button type="button" class="button secondary" data-review-edit="${esc(i.number)}">Editar item</button></td></tr>`).join('');
 updateReviewSelection();renderReviewIssues(validation.issues);
 $('#review-dialog').showModal();if(validation.issues.length)RtcUI.validation(validation.issues.join('\n'));return true;
}
function updateReviewSelection(){
 const boxes=$$('.review-classification:not(:disabled)'),selected=boxes.filter(b=>b.checked).length;
 $('#review-select-all').checked=boxes.length>0&&selected===boxes.length;
 $('#review-select-all').indeterminate=selected>0&&selected<boxes.length;
 $('#review-select-all').disabled=!boxes.length;
 $('#review-selection-count').textContent=`${selected} de ${boxes.length} classificações conferidas. Os códigos de cada produto serão mantidos.`;
}
function applyReview(){
 if(isNf3e()&&$('#review-nf3e-confirmed'))state.doc.operation.nf3eContextConfirmed=$('#review-nf3e-confirmed').checked;
 if(isTransport()&&$('#review-cte-confirmed'))state.doc.operation[isBpe()?'bpeContextConfirmed':'cteContextConfirmed']=$('#review-cte-confirmed').checked;
 if(isNfse()&&$('#review-nfse-confirmed'))state.doc.operation.nfseContextConfirmed=$('#review-nfse-confirmed').checked;
 if(state.doc.operation.regime==='regular'){
  state.doc.operation.incidenceUf=$('#review-uf').value.trim().toUpperCase();
  state.doc.operation.incidenceMunicipality=$('#review-municipality').value.trim();
  state.doc.operation.incidenceConfirmed=$('#review-incidence-confirmed').checked;
 }
 for(const box of $$('.review-classification:not(:disabled)')){
  const it=state.doc.items.find(i=>String(i.number)===box.dataset.id);
  if(box.checked)it.classificationState='confirmada';
  else if(it.classificationState==='confirmada')it.classificationState=it.originalTaxes?.IBSCBS?'importada':'pendente';
 }
 state.calculation=null;
}
function bindReview(){
 $('#review-before-calculation').onclick=()=>work(()=>requestReview(null,true));
 for(const id of ['review-uf','review-municipality'])$('#'+id).oninput=()=>$('#review-incidence-confirmed').checked=false;
 $('#review-select-all').onchange=e=>{$$('.review-classification:not(:disabled)').forEach(b=>b.checked=e.target.checked);updateReviewSelection();};
 $('#review-items').onchange=updateReviewSelection;
 $('#review-items').onclick=e=>{const button=e.target.closest('[data-review-edit]');if(button)work(async()=>{applyReview();await api('save',{document:state.doc});$('#review-dialog').close();render();await editItem(button.dataset.reviewEdit);});};
 $('#review-form').onsubmit=e=>{
  e.preventDefault();work(async()=>{
   applyReview();render();
   const validation=await api('validate',{document:state.doc,includeXsd:false,...(reviewScope!==null?{item:reviewScope}:{})});
   renderReviewIssues(validation.issues);
   if(validation.issues.length){RtcUI.validation(validation.issues.join('\n'));$('#review-issues').scrollIntoView({block:'nearest'});return;}
   await api('save',{document:state.doc});$('#review-dialog').close();await calculate(reviewScope,true);
  });
 };
}
