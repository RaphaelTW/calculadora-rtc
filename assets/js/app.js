'use strict';
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
const state={batchId:null,doc:null,calculation:null,csrf:'',contracts:{},page:1,sort:'number',direction:1,editing:null,catalog:null};
const addressSourceLabels={issuer:'Emitente',recipient:'Destinatário',manual:'Manual'};
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const pretty=v=>JSON.stringify(v,null,2);
// Advanced fiscal JSON is parsed without converting any numeric token to a JS Number.
function parseExact(text){return JSON.parse(text.replace(/"(?:[^"\\]|\\.)*"|-?(?:0|[1-9]\d*)(?:\.\d+)?(?:[eE][+-]?\d+)?/g,m=>{if(m[0]==='"')return m;if(/[eE]/.test(m))throw Error('Use decimal explícito, sem expoente, nos parâmetros fiscais.');return JSON.stringify(m);}));}
function decimal(text){let s=String(text??'').trim().replace(/^R\$\s*/, '');if(!s)return '';if(s.includes(','))s=s.replace(/\./g,'').replace(',','.');if(!/^\d+(?:\.\d{1,16})?$/.test(s))throw Error('Valor decimal inválido: '+s);return s.replace(/^0+(?=\d)/,'');}
function money(v){if(v===null||v===undefined||v==='')return '—';const s=String(v),p=s.split('.');return 'R$ '+p[0].replace(/\B(?=(\d{3})+(?!\d))/g,'.')+','+(p[1]||'').padEnd(2,'0');}
function formatQuantity(value){
 if(value===null||value===undefined||value==='')return '—';
 const text=String(value),parts=text.match(/^(\d+)(?:\.(\d+))?$/);if(!parts)return text;
 const fraction=(parts[2]||'').replace(/0+$/,'');
 return parts[1].replace(/\B(?=(\d{3})+(?!\d))/g,'.')+(fraction?','+fraction:'');
}
function rate(v){return v==null?'—':String(v).replace('.',',')+'%';}
function show(message,error=false){return RtcUI.alert(message,error);}
async function api(action,data=null,form=null){const opts={headers:{}};if(action==='status')opts.cache='no-store';if(data!==null||form){opts.method='POST';opts.headers['X-CSRF-Token']=state.csrf;if(form)opts.body=form;else{opts.headers['Content-Type']='application/json';opts.body=JSON.stringify(data);}}const r=await fetch('api/index.php?action='+action,opts);const json=await r.json();if(!r.ok){const error=Error(json.error||'Falha HTTP '+r.status);error.validation=r.status===422;throw error;}return json;}
async function work(fn){RtcUI.busy(true);try{return await fn();}catch(e){if(e.validation||/obrigat|pendente|inválid|selecione|informe|confirme|preench/i.test(e.message))RtcUI.validation(e.message);else await show(e.message,true);}finally{RtcUI.busy(false);}}
function isNf3e(doc=state.doc){return String(doc?.operation?.model)==='66';}
function isCteSimplified(doc=state.doc){return String(doc?.operation?.model)==='97';}
function isCte(doc=state.doc){return ['57','97'].includes(String(doc?.operation?.model));}
function isBpe(doc=state.doc){return String(doc?.operation?.model)==='63';}
function isNfce(doc=state.doc){return String(doc?.operation?.model)==='65';}
function isTransport(doc=state.doc){return isCte(doc)||isBpe(doc);}
function isService(doc=state.doc){return isTransport(doc)||isNfse(doc);}
function documentSigla(){return isBpe()?'BPE':isNfce()?'NFCE':isNf3e()?'NF3E':isCteSimplified()?'CTESIMPLIFICADO':isCte()?'CTE':isNfse()?'NFSE':'NFE';}
function documentTitle(){return isBpe()?'BP-e':isNfce()?'NFC-e':isNf3e()?'NF3e':isCteSimplified()?'CT-e Simplificado':isCte()?'CT-e':isNfse()?'NFS-e':'NF-e';}
function isNfse(doc=state.doc){return String(doc?.operation?.model||'55')==='91';}
const fieldExamples={number:'Ex.: 123',series:'Ex.: 1',code:'Ex.: TESTE-001',description:'Descreva o produto ou serviço',ncm:'Ex.: 39269090 · 8 dígitos',nbs:'9 dígitos · confira no catálogo oficial',cIndOp:'6 dígitos · indicador da operação',cTribNac:'4 ou 6 dígitos · código nacional do serviço',cest:'Informe se aplicável · 7 dígitos',cfop:'Ex.: 5102',gtin:'Informe o GTIN, se aplicável',unit:'Ex.: UN',quantity:'Ex.: 1',unitPrice:'Ex.: 200,00',productValue:'Ex.: 200,00',freight:'Ex.: 0,00, se não houver frete',insurance:'Ex.: 0,00, se não houver seguro',discount:'Ex.: 0,00, se não houver desconto',other:'Ex.: 0,00, se não houver despesas',cst:'Ex.: 000 · confira o enquadramento',cClassTrib:'Ex.: 000001 · 6 dígitos',base:'Base conferida para esta operação',activity:'Consulte o código no catálogo do Simples',selectiveValue:'Informe o IS; 0,00 se não aplicável',accessKey:'44 dígitos da chave de acesso',issueDate:'Data de emissão do documento',nature:'Ex.: Venda de mercadoria',type:'Tipo conforme o documento',purpose:'Finalidade conforme o documento',crt:'CRT do emitente conforme o documento',delivery:'Local de entrega, quando aplicável',supplierProfile:'Perfil conforme o contrato oficial',buyerProfile:'Perfil conforme o contrato oficial'};
function fieldPlaceholder(id,label){if(isNfse()&&id==='op-accessKey')return 'Identificador original da NFS-e nacional';return id.startsWith('comp-')?'Valor conferido; 0,00 se não aplicável':fieldExamples[id.replace(/^(op|it)-/,'')]||'Informe '+label.toLocaleLowerCase('pt-BR');}
function field(id,label,value='',options=null,type='text',required=false){return `<label><span class="field-label">${esc(label)}${required?'<span class="required-mark" aria-hidden="true"> *</span>':''}</span>${options?`<select id="${id}"${required?' required':''}>${options.map(([v,t])=>`<option value="${esc(v)}" ${String(v)===String(value)?'selected':''}>${esc(t)}</option>`).join('')}</select>`:`<input id="${id}" type="${type}" value="${esc(value)}" placeholder="${esc(fieldPlaceholder(id,label))}" autocomplete="off"${required?' required':''}>`}</label>`;}
// Siglas conferidas no catálogo /calculadora/dados-abertos/ufs do motor local.
const brazilUfs=['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
function ufOptions(current=''){return [['','Selecione a UF'],...brazilUfs.map(uf=>[uf,uf]),...(current&&!brazilUfs.includes(current)?[[current,current+' · conferir UF']]:[])];}
function initialMunicipalities(current=''){return [['','Selecione primeiro a UF e depois o município'],...(current?[[current,'IBGE '+current+' · carregando nome']]:[])];}
function municipalityCatalog(rows){
 if(!Array.isArray(rows)||!rows.length)throw Error('Catálogo de municípios incompatível.');
 const municipalities=[],excluded=[],codes=new Set();
 for(const row of rows){
  if(!row||typeof row!=='object'||Array.isArray(row)||typeof row.nome!=='string'||!row.nome.trim())throw Error('Catálogo de municípios incompatível.');
  const code=String(row.codigo);
  // O catálogo local de SP também contém um distrito (9 dígitos). Não cortar ou remapear seu código.
  if(/^\d{9}$/.test(code)){excluded.push(row);continue;}
  if(!/^\d{7}$/.test(code)||codes.has(code))throw Error('Catálogo de municípios incompatível.');
  codes.add(code);municipalities.push(row);
 }
 if(!municipalities.length)throw Error('O catálogo não retornou municípios com código IBGE de 7 dígitos.');
 return {municipalities,excluded};
}
function municipalityOptions(rows,current=''){
 const {municipalities}=municipalityCatalog(rows);
 const options=municipalities.map(row=>[String(row.codigo),row.nome+' · '+row.codigo]).sort((a,b)=>a[1].localeCompare(b[1],'pt-BR'));
 if(current&&!options.some(([code])=>code===current))options.push([current,'IBGE '+current+' · não localizado nesta UF; confira']);
 return [['','Selecione o município'],...options];
}
function setSelectOptions(select,options,value){select.innerHTML=options.map(([code,label])=>`<option value="${esc(code)}">${esc(label)}</option>`).join('');select.value=value||'';}
async function loadIncidenceMunicipalities(uf,city){
 const selectedUf=uf.value,selectedCity=city.value,request=Symbol();city.localityRequest=request;
 let hint=city.parentElement.querySelector('.municipality-hint');if(!hint){hint=document.createElement('small');hint.className='municipality-hint';hint.setAttribute('role','status');city.after(hint);}
 if(!brazilUfs.includes(selectedUf)){hint.textContent='Escolha uma UF para carregar as cidades. Nenhum município é presumido.';city.disabled=!selectedCity;city.removeAttribute('aria-busy');return;}
 hint.textContent='Carregando municípios do catálogo oficial local…';city.disabled=true;city.setAttribute('aria-busy','true');
 try{
  const response=await api('catalog',{regime:'regular',path:'/calculadora/dados-abertos/ufs/municipios',parameters:{siglaUf:selectedUf}});
  if(city.localityRequest!==request||!city.isConnected||uf.value!==selectedUf)return;
  const catalog=municipalityCatalog(response.data);
  setSelectOptions(city,municipalityOptions(catalog.municipalities,selectedCity),selectedCity);
  hint.textContent='Escolha a cidade; o valor selecionado é seu código IBGE de 7 dígitos.'+(catalog.excluded.length?` ${catalog.excluded.length} registro(s) com código não municipal foram omitidos.`:'');
 }catch(error){if(city.localityRequest===request)hint.textContent='Não foi possível carregar as cidades: '+error.message+' Use Testar conexões (↻) para tentar carregar novamente quando o motor Regular estiver disponível.';}
 finally{if(city.localityRequest===request){city.disabled=false;city.removeAttribute('aria-busy');}}
}
function bindIncidenceSelectors(uf,city,confirmation){
 uf.onchange=()=>{confirmation.checked=false;setSelectOptions(city,initialMunicipalities(),'');loadIncidenceMunicipalities(uf,city);};
 city.onchange=()=>confirmation.checked=false;
 loadIncidenceMunicipalities(uf,city);
}
const operationFields=[['number','Número da NF-e'],['series','Série'],['factDate','Fato gerador · data e hora'],['incidenceUf','UF de incidência'],['incidenceMunicipality','Município de incidência · IBGE'],['regime','Regime de apuração', [['regular','Regime Regular'],['simples','Simples Nacional']]]];
const additionalFields=[['accessKey','Chave de acesso'],['issueDate','Data de emissão'],['nature','Natureza da operação'],['type','Tipo de operação'],['purpose','Finalidade'],['crt','CRT do emitente'],['delivery','Local de entrega'],['supplierProfile','Perfil do fornecedor'],['buyerProfile','Perfil do adquirente']];
function operationRequired(key,regime){return ['factDate','regime'].includes(key)||(regime==='regular'&&['incidenceUf','incidenceMunicipality'].includes(key));}
function factDateInputValue(value){
 const text=String(value||'');
 if(/^\d{4}-\d{2}-\d{2}$/.test(text))return text+'T00:00:00';
 return /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$/.test(text)?text.slice(0,19):'';
}
function factDateOffset(original){return String(original||'').match(/(Z|[+-]\d{2}:\d{2})$/)?.[1]||'-03:00';}
function factDateFromInput(value,original,initialValue,edited=false){
 // datetime-local does not carry an offset. Keep the original timestamp until edited.
 if(!edited&&value===initialValue)return original||'';
 if(!value)return '';
 const local=/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(value)?value+':00':value;
 return local+factDateOffset(original);
}
function operationField(key,label,options,operation){
 if(key==='number'&&isNf3e())label='Número da NF3e';
 if(key==='regime'&&isNf3e())options=[['regular','Regular · motor Simples não suporta NF3e']];
 if(key==='number')label=(isTransport()?'Número do ':'Número da ')+documentTitle();
 if(key==='series'&&isNfse())label='Série da DPS';
 if(key==='incidenceUf')options=ufOptions(operation[key]);
 if(key==='incidenceMunicipality')options=initialMunicipalities(operation[key]);
 return field('op-'+key,label,key==='factDate'?factDateInputValue(operation[key]):operation[key],options,key==='factDate'?'datetime-local':'text',operationRequired(key,operation.regime));
}
function renderOperation(){
 const op=state.doc.operation;
 $('#document-type').textContent=isBpe()?'BP-e · modelo 63':isNfce()?'NFC-e · modelo 65':isNf3e()?'NF3e · modelo 66':isCteSimplified()?'CT-e Simplificado · modelo 57':isCte()?'CT-e · modelo 57':isNfse()?'NFS-e nacional · 91':'NF-e · modelo 55';
 const showAddressSource=op.regime==='regular';
 const fields=operationFields.map(([key,label,options])=>operationField(key,label,options,op));
 $('#operation-fields').innerHTML=showAddressSource
  ? fields.slice(0,3).join('')+'<div class="form-grid operation-incidence-fields"><label>Usar endereço do<select id="batch-review-address-source"></select></label>'+fields.slice(3).join('')+'</div>'
  : fields.join('');
 const date=$('#op-factDate');date.step='1';date.dataset.initialValue=date.value;date.dataset.originalFactDate=op.factDate||'';
 date.addEventListener('input',()=>date.dataset.edited='true');
 const hint=document.createElement('small');hint.id='fact-date-hint';
 const offset=factDateOffset(op.factDate);
 hint.textContent=op.factDate&&!date.value?'A data de origem não pôde ser exibida. Informe uma data válida.':`Fuso: UTC${offset==='Z'?'+00:00':offset}. Data e hora editáveis; o fuso de origem é mantido.`;
 date.setAttribute('aria-describedby',hint.id);date.after(hint);
 bindIncidenceSelectors($('#op-incidenceUf'),$('#op-incidenceMunicipality'),$('#incidence-confirmed'));
 if(showAddressSource)bindReviewAddressSource($('#batch-review-address-source'),state.doc,$('#op-incidenceUf'),$('#op-incidenceMunicipality'),$('#incidence-confirmed'));
 $('#additional-fields').innerHTML=additionalFields.filter(([k])=>!isNfse()||['accessKey','issueDate'].includes(k)).map(([k,l])=>field('op-'+k,isNfse()&&k==='accessKey'?'Identificador da NFS-e':l,op[k])).join('');
 $('#incidence-confirmed').checked=op.incidenceConfirmed===true;
 $('#incidence-confirmed').required=op.regime==='regular';
 $('#incidence-required').hidden=op.regime!=='regular';
 $('#operation-extra').value=pretty(Object.keys(op.apiExtra||{}).length?op.apiExtra:{});$('#issuer-json').value=pretty(Object.keys(state.doc.issuer||{}).length?state.doc.issuer:{});$('#recipient-json').value=pretty(Object.keys(state.doc.recipient||{}).length?state.doc.recipient:{});
 if(typeof RtcGuided!=='undefined')RtcGuided.operation(op);
 renderNfseContext();renderCteContext();renderNf3eContext();renderBpeContext();
 $('#op-regime').addEventListener('change',()=>{const previous=op.regime;sync();if(typeof RtcGuided!=='undefined')RtcGuided.switchRegime(state.doc,previous);if(isService()&&previous!==op.regime){op.nfseContextConfirmed=false;op.cteContextConfirmed=false;op.bpeContextConfirmed=false;for(const item of state.doc.items){item.base='';item.baseKind=op.regime;item.classificationState='pendente';}}state.calculation=null;render();});
}
function renderNfseContext(){
 const box=$('#nfse-context'),op=state.doc.operation;box.hidden=!isNfse();if(!isNfse()){box.innerHTML='';return;}
 const context=op.nfse||{};
 box.innerHTML='<p class="notice">NFS-e nacional: confira a competência e o fato gerador. O regime IBS/CBS não é presumido a partir da opção pelo Simples ou do regime do ISS.</p><div class="form-grid">'+field('nfse-competenceDate','Competência da DPS',op.competenceDate||'',null,'date')+(op.regime==='simples'?field('nfse-opSimpNac','Opção pelo Simples Nacional',context.opSimpNac||'',[['','Selecione'],['1','1 · Não optante'],['2','2 · MEI'],['3','3 · ME/EPP'],['4','4 · Pendente']], 'text',true)+field('nfse-regApIBSCBSSN','Regime IBS/CBS do Simples',context.regApIBSCBSSN||'',[['','Selecione quando aplicável'],['1','1 · IBS e CBS no Simples'],['2','2 · CBS no Simples / IBS Regular'],['3','3 · IBS e CBS Regulares']],'text',['3','4'].includes(context.opSimpNac))+field('nfse-regApTribSN','Regime federal e ISS do Simples',context.regApTribSN||'',[['','Selecione quando aplicável'],['1','1 · Federal e ISS no Simples'],['2','2 · Federal no Simples / ISS fora'],['3','3 · Federal e ISS fora']],'text',['3','4'].includes(context.opSimpNac)):'')+'</div><label class="rtc-check"><input id="nfse-context-confirmed" type="checkbox" required><span>Conferi o regime IBS/CBS, a competência e o fato gerador da NFS-e.<span class="required-mark" aria-hidden="true"> *</span></span></label>';
 if($('#nfse-opSimpNac'))$('#nfse-opSimpNac').addEventListener('change',()=>{for(const key of ['regApIBSCBSSN','regApTribSN']){const input=$('#nfse-'+key);input.required=['3','4'].includes($('#nfse-opSimpNac').value);const label=input.closest('label').querySelector('.field-label');label.querySelector('.required-mark')?.remove();if(input.required)label.insertAdjacentHTML('beforeend','<span class="required-mark" aria-hidden="true"> *</span>');}});
 $('#nfse-context-confirmed').checked=op.nfseContextConfirmed===true;
 for(const element of [$('#op-factDate'),...box.querySelectorAll('input:not([type="checkbox"]),select')])element.addEventListener('input',()=>$('#nfse-context-confirmed').checked=false);
}
function renderCteContext(){
 let box=$('#cte-context');if(!box){box=document.createElement('div');box.id='cte-context';$('#nfse-context').after(box);}box.hidden=!isCte();if(!isCte()){box.innerHTML='';return;}
 const op=state.doc.operation,ide=op.cte?.ide||{};
 box.innerHTML=`<p class="notice">${isCteSimplified()?'CT-e Simplificado: confira cada prestação e seus percursos preservados por item. O local de incidência confirmado deve ser aplicável a todos os itens selecionados.':'CT-e: prestação única.'} Confira o tomador preservado nos dados do destinatário e o local de incidência. Percurso original: ${esc(ide.xMunIni||'não informado')} / ${esc(ide.UFIni||'')} → ${esc(ide.xMunFim||'não informado')} / ${esc(ide.UFFim||'')}. A base da carga ou do ICMS não substitui a base IBS/CBS.</p><label class="rtc-check"><input id="cte-context-confirmed" type="checkbox" required><span>Conferi o regime, fato gerador e tomador do CT-e.<span class="required-mark" aria-hidden="true"> *</span></span></label>`;
 $('#cte-context-confirmed').checked=op.cteContextConfirmed===true;$('#op-factDate').addEventListener('input',()=>$('#cte-context-confirmed').checked=false);
}
function renderNf3eContext(){
 let box=$('#nf3e-context');if(!box){box=document.createElement('div');box.id='nf3e-context';$('#nfse-context').after(box);}box.hidden=!isNf3e();if(!isNf3e()){box.innerHTML='';return;}
 box.innerHTML='<p class="notice">NF3e normal: confira a instalação e o fato gerador. cClass da energia é diferente de cClassTrib IBS/CBS. O motor Simples atual não suporta este documento.</p><label class="rtc-check"><input id="nf3e-context-confirmed" type="checkbox" required><span>Conferi o fato gerador e contexto da instalação NF3e.<span class="required-mark" aria-hidden="true"> *</span></span></label>';
 $('#nf3e-context-confirmed').checked=state.doc.operation.nf3eContextConfirmed===true;$('#op-factDate').addEventListener('input',()=>$('#nf3e-context-confirmed').checked=false);
}
function renderBpeContext(){
 let box=$('#bpe-context');if(!box){box=document.createElement('div');box.id='bpe-context';$('#nfse-context').after(box);}box.hidden=!isBpe();if(!isBpe()){box.innerHTML='';return;}
 box.innerHTML='<p class="notice">BP-e normal: prestação única. Confira o comprador e o local de incidência. Tarifa e valor pago não substituem a base IBS/CBS.</p><label class="rtc-check"><input id="bpe-context-confirmed" type="checkbox" required><span>Conferi o regime, fato gerador e comprador do BP-e.<span class="required-mark" aria-hidden="true"> *</span></span></label>';
 $('#bpe-context-confirmed').checked=state.doc.operation.bpeContextConfirmed===true;$('#op-factDate').addEventListener('input',()=>$('#bpe-context-confirmed').checked=false);
}
function sync(){
 if(typeof RtcGuided!=='undefined')for(const id of ['operation-extra','issuer-json','recipient-json'])RtcGuided.flush(id);
 if(!state.doc)return;
 for(const [key] of [...operationFields,...additionalFields]){
  const input=$('#op-'+key);if(!input)continue;
  state.doc.operation[key]=key==='factDate'?factDateFromInput(input.value,input.dataset.originalFactDate,input.dataset.initialValue,input.dataset.edited==='true'):input.value;
 }
 if(isNf3e())state.doc.operation.nf3eContextConfirmed=$('#nf3e-context-confirmed').checked;
 if(isBpe())state.doc.operation.bpeContextConfirmed=$('#bpe-context-confirmed').checked;
 if(isCte())state.doc.operation.cteContextConfirmed=$('#cte-context-confirmed').checked;
 if(isNfse()) {const op=state.doc.operation;op.competenceDate=$('#nfse-competenceDate').value;op.nfseContextConfirmed=$('#nfse-context-confirmed').checked;op.nfse??={};for(const key of ['opSimpNac','regApIBSCBSSN','regApTribSN'])if($('#nfse-'+key))op.nfse[key]=$('#nfse-'+key).value;}
 state.doc.operation.incidenceConfirmed=$('#incidence-confirmed').checked;state.doc.operation.apiExtra=parseExact($('#operation-extra').value||'{}');state.doc.issuer=parseExact($('#issuer-json').value||'{}');state.doc.recipient=parseExact($('#recipient-json').value||'{}');return state.doc;
}
function card(label,value,note,className=''){return `<div class="card${className?' '+esc(className):''}"><span class="label">${esc(label)}</span><span class="value">${esc(value)}</span><small>${esc(note||'')}</small></div>`;}
function importedTotals(doc){
 const source=doc.sourceTotals||{},read=value=>typeof value==='string'&&/^(?:0|[1-9]\d{0,29})(?:\.\d{1,16})?$/.test(value)?value:null;
 if(isNf3e(doc)){const total=source.NF3e||{},has=total.vTotDFe!==undefined&&total.vTotDFe!==null;return {productValue:read(total.vProd),invoiceTotal:read(has?total.vTotDFe:total.vNF),invoiceTag:has?'vTotDFe':'vNF',freight:null,discount:null};}
 if(isBpe(doc)){const bpe=source.BPe||{},v=bpe.infValorBPe||{},has=bpe.vTotDFe!==undefined&&bpe.vTotDFe!==null;return {productValue:read(v.vBP),invoiceTotal:read(has?bpe.vTotDFe:v.vBP),invoiceTag:has?'vTotDFe':'vBP',freight:null,discount:read(v.vDesconto)};}
 if(isCteSimplified(doc)){const total=source.CTeSimplificado?.total||{},has=total.vTotDFe!==null&&total.vTotDFe!==undefined;return {productValue:read(total.vTPrest),invoiceTotal:read(has?total.vTotDFe:total.vTPrest),invoiceTag:has?'vTotDFe':'vTPrest',freight:null,discount:null};}
 if(isCte(doc)){const cte=source.CTe||{},has=cte.vTotDFe!==null&&cte.vTotDFe!==undefined;return {productValue:read(cte.vPrest?.vTPrest),invoiceTotal:read(has?cte.vTotDFe:cte.vPrest?.vTPrest),invoiceTag:has?'vTotDFe':'vTPrest',freight:null,discount:null};}
 if(isNfse(doc)){const nfse=source.NFSe||{};return {productValue:read(nfse.DPSValores?.vServPrest?.vServ),invoiceTotal:read(nfse.IBSCBS?.totCIBS?.vTotNF),invoiceTag:'vTotNF',freight:null,discount:read(nfse.DPSValores?.vDescCondIncond?.vDescIncond)};}
 const invoiceTag=Object.hasOwn(source,'vNFTot')?'vNFTot':'vNF';
 return {productValue:read(source.ICMSTot?.vProd),invoiceTotal:read(invoiceTag==='vNFTot'?source.vNFTot:source.ICMSTot?.vNF),invoiceTag,freight:read(source.ICMSTot?.vFrete),discount:read(source.ICMSTot?.vDesc)};
}
function summary(){
 const t=state.calculation?.totals,source=importedTotals(state.doc);
 const products=card(isBpe()?'Valor Total do bilhete':isCte()?'Valor Total da prestação':isNfse()?'Valor Total dos serviços':'Valor Total dos produtos',money(t?t.productValue:source.productValue),t?`${t.items} itens · ${t.calculated} calculados`:source.productValue!==null?(isBpe()?'Original · infValorBPe/vBP':isNf3e()?'Original · total/vProd':isCte()?'Original · vPrest/vTPrest':isNfse()?'Original · DPS/vServPrest/vServ':'Total original importado · ICMSTot/vProd'):'Valor não informado');
 const invoice=card(isBpe()?'Valor Total do BP-e':isNf3e()?'Valor Total da NF3e':isCte()?'Valor Total do CT-e':'Valor Total da Nota',money(source.invoiceTotal),source.invoiceTotal!==null?`Original importado · ${source.invoiceTag} · não recalculado`:'Não informado · sem totalização presumida','invoice-total-card');
 const freight=card('Frete',money(t?.freight??source.freight),t?.freight!=null?'Soma do frete dos itens':source.freight!==null?'Total original importado':'Não informado');
 const discount=card('Descontos',money(t?.discount??source.discount),t?.discount!=null?'Soma dos descontos dos itens':source.discount!==null?'Total original importado':'Não informado');
 const commercial=products+invoice+freight+discount;
 if(!t){$('#summary-cards').innerHTML=state.doc.items.length||source.productValue!==null||source.invoiceTotal!==null||source.freight!==null||source.discount!==null?commercial:'';return;}
 $('#summary-cards').innerHTML=commercial+card('Base de cálculo',money(t.base),t.complete?'Itens processados':'Consolidado incompleto')+card('CBS',money(t.cbs),'Valor retornado pelo motor')+card('IBS total',money(t.ibs),'Regular: estadual + municipal')+card('IBS + CBS',money(t.ibsCbs),'Sem tributos anteriores')+card('IBS estadual',money(t.ibsState),'Ausente quando não aplicável ou não retornado')+card('IBS municipal',money(t.ibsCity),'Ausente quando não aplicável ou não retornado')+card('IS',money(t.is),'Não informado não significa zero')+card('Total de tributos',money(t.total),t.complete?'Valores dos itens calculados':'PARCIAL: existem itens pendentes');
}
function calculatedItem(n){return state.calculation?.document.items.find(i=>String(i.number)===String(n));}
function issuerValue(key){const value=state.doc?.issuer?.[key];if(typeof value!=='string'&&typeof value!=='number')return '';return String(value).trim();}
function formatCnpj(value){value=String(value??'');return /^[A-Za-z0-9]{12}[0-9]{2}$/.test(value)?value.slice(0,2)+'.'+value.slice(2,5)+'.'+value.slice(5,8) + '/' + value.slice(8,12)+'-'+value.slice(12):value;}
function issuerCnpj(){return formatCnpj(issuerValue('CNPJ'));}
// Memória técnica preservada para diagnóstico; oculta na interface do usuário.
const ENABLE_TECHNICAL_MEMORY=false;
const columns=[['number','Item'],['issuerCnpj','CNPJ do emitente'],['issuerName','Nome do emitente'],['recipientCnpj','CNPJ do tomador'],['recipientName','Nome do tomador'],['code','Código'],['description','Descrição'],['ncm','NCM'],['cfop','CFOP'],['quantity','Quantidade'],['productValue','Produto'],['cst','CST'],['cClassTrib','cClassTrib'],['base','Base'],['cbsRate','CBS (%)'],['cbs','CBS'],['stateRate','IBS UF (%)'],['ibsState','IBS UF'],['cityRate','IBS Mun (%)'],['ibsCity','IBS Mun'],['ibs','IBS total'],['is','IS'],['ibsCbs','IBS + CBS']];
function productsTotal(calculation,itemCount){
 const totals=calculation?.totals;
 return {value:totals?.ibsCbs??null,complete:!!totals?.complete&&String(totals?.items)===String(itemCount)};
}
function partyNameMarkup(value){return '<span class="party-name-text">'+esc(value)+'</span>';}
const descriptionSegmenter=typeof Intl.Segmenter==='function'?new Intl.Segmenter('pt-BR'):null;
function descriptionCell(value,fallback='—'){
 const full=String(value??'');
 if(!full.trim())return `<td class="description">${esc(fallback)}</td>`;
 const characters=descriptionSegmenter?Array.from(descriptionSegmenter.segment(full),part=>part.segment):Array.from(full);
 const visible=characters.length>44?characters.slice(0,44).join('')+'…':full;
 const title=esc(full).replace(/\r/g,'&#13;');
 return `<td class="description"><button type="button" class="description-copy" title="${title}"><span class="visually-hidden">Copiar descrição: </span>${esc(visible)}</button></td>`;
}
async function copyDescription(event){
 const button=event.target.closest('.description-copy');
 if(!button)return;
 try{
  const full=button.title;
  if(navigator.clipboard?.writeText)await navigator.clipboard.writeText(full);
  else{
   const buffer=document.createElement('textarea');
   buffer.className='visually-hidden';
   buffer.value=full;
   buffer.readOnly=true;
   (button.closest('dialog')||document.body).appendChild(buffer);
   try{buffer.select();if(!document.execCommand('copy'))throw Error('Cópia indisponível');}
   finally{buffer.remove();button.focus({preventScroll:true});}
  }
 }
 catch{await show('A cópia automática ficou indisponível. Selecione e copie a descrição abaixo.\n\n'+button.title,true);return;}
 RtcUI.success('Descrição copiada.');
}
function recipientCnpj(doc){const value=doc.recipient?.CNPJ;return typeof value==='string'&&value.trim()?formatCnpj(value.trim()):'—';}
function recipientName(doc){return typeof doc.recipient?.xNome==='string'?doc.recipient.xNome:'—';}
function productsTotalMarkup(calculation,doc){
 const total=productsTotal(calculation,(doc.items||[]).length),source=importedTotals(doc);
 const productColumn=columns.findIndex(([key])=>key==='productValue')+1;
 let cells=`<th colspan="${productColumn}" scope="row"></th>`;
 for(let index=productColumn-1;index<columns.length;index++){
  const key=columns[index][0];
  if(key==='productValue'){cells+=`<td aria-label="${isBpe(doc)?'Valor Total do BP-e':isNf3e(doc)?'Valor Total da NF3e':isCte(doc)?'Valor Total do CT-e':'Valor Total da Nota'} · original"><strong>${esc(money(source.invoiceTotal))}</strong></td>`;continue;}
  if(['cbs','ibs','ibsCbs'].includes(key)){const value=calculation?.totals?.[key]??null;cells+=`<td class="${key==='ibsCbs'?'fixed-tax-total':'tax-column-total'}" data-total="${key}" aria-label="${total.complete?'Total':'Subtotal'} ${key==='cbs'?'CBS':key==='ibs'?'IBS':'IBS + CBS'}"><strong>${esc(money(value))}</strong></td>`;}else cells+='<td aria-hidden="true"></td>';
 }
 return '<tr>'+cells+`<td class="fixed-status" aria-label="${total.complete?'Todos os itens':'Cálculo pendente ou incompleto'}"></td><td class="fixed-actions"></td></tr>`;
}
function renderProductsTotal(){$('#products-totals').innerHTML=productsTotalMarkup(state.calculation,state.doc);}
function rows(){
 renderProductsTotal();
 const query=$('#search-items').value.toLocaleLowerCase('pt-BR'),statusFilter=$('#filter-status').value;
 let items=state.doc.items.filter(i=>[i.code,i.description,i.ncm,i.nbs,i.cClassTrib].join(' ').toLocaleLowerCase('pt-BR').includes(query)&&(!statusFilter||(calculatedItem(i.number)?.status||'PENDENTE')===statusFilter));
 items.sort((a,b)=>String(a[state.sort]??calculatedItem(a.number)?.values?.[state.sort]??'').localeCompare(String(b[state.sort]??calculatedItem(b.number)?.values?.[state.sort]??''),'pt-BR',{numeric:true})*state.direction);
 const total=items.length,pages=Math.max(1,Math.ceil(total/20));state.page=Math.min(state.page,pages);items=items.slice((state.page-1)*20,state.page*20);
 $('#products-head').innerHTML='<tr><th><input id="select-all" type="checkbox" aria-label="Selecionar itens desta página"></th>'+columns.map(([k,l])=>`<th class="${k==='ibsCbs'?'fixed-tax-total':['issuerName','recipientName'].includes(k)?'party-name':''}" data-sort="${k}" aria-sort="${state.sort===k?(state.direction===1?'ascending':'descending'):'none'}">${esc((isTransport()||isNf3e())&&k==='ncm'?'NCM/NBS':isNfse()&&k==='ncm'?'NBS':isService()&&k==='productValue'?'Serviço':l)}${state.sort===k?`<span class="rtc-icon rtc-icon--sort-${state.direction===1?'asc':'desc'}" aria-hidden="true"></span>`:''}</th>`).join('')+'<th class="fixed-status">Status</th><th class="fixed-actions">Ações</th></tr>';
 $('#products-body').innerHTML=items.length?items.map(i=>{
  const r=calculatedItem(i.number),v=r?.values||{},status=r?.status||'PENDENTE';
  const cells=columns.map(([k])=>{
   if(k==='description')return descriptionCell(i.description);
   const value=k==='issuerCnpj'?(issuerCnpj()||'—'):k==='issuerName'?(issuerValue('xNome')||'—'):k==='recipientCnpj'?recipientCnpj(state.doc):k==='recipientName'?recipientName(state.doc):(isTransport()||isNf3e())&&k==='ncm'?(i.nbs||i.ncm||'—'):isNfse()&&k==='ncm'?(i.nbs||'—'):k==='quantity'?formatQuantity(i[k]):['productValue','base','cbs','ibsState','ibsCity','ibs','is','ibsCbs'].includes(k)?money(k==='productValue'?i[k]:v[k]):k.endsWith('Rate')?rate(v[k]):i[k]??'—';
   return `<td class="${k==='ibsCbs'?'fixed-tax-total':['issuerName','recipientName'].includes(k)?'party-name':''}" title="${esc(['ibsCbs','issuerCnpj','issuerName','recipientCnpj','recipientName'].includes(k)?value:i[k]??'')}">${['issuerName','recipientName'].includes(k)?partyNameMarkup(value):esc(value)}</td>`;
  }).join('');
  const actions=[['edit','Editar'],['duplicate','Duplicar'],['calculate','Calcular item'],['xml','Baixar XML original'],['detail','Memória de cálculo'],['delete','Excluir']].filter(([action])=>(ENABLE_TECHNICAL_MEMORY||action!=='detail')).map(([action,label])=>`<button class="icon-button" data-item-action="${action}" data-id="${esc(i.number)}" ${isService()&&action==='duplicate'?'disabled':''} title="${label}" aria-label="${label}"><span class="rtc-icon rtc-icon--${action==='xml'?'file-xml':action}" aria-hidden="true"></span></button>`).join('');
  return `<tr><td><input class="select-item" data-id="${esc(i.number)}" type="checkbox" aria-label="Selecionar item ${esc(i.number)}"></td>${cells}<td class="fixed-status" title="${esc(status)}"><span class="badge ${['CALCULADO','CALCULO_SIMULADO'].includes(status)?'positive':status==='PENDENTE'?'':'negative'}">${esc(status)}</span></td><td class="fixed-actions">${actions}</td></tr>`;
 }).join(''):`<tr><td colspan="${columns.length+3}" class="empty">Nenhum produto nesta visualização.</td></tr>`;
 $('#item-count').textContent=`${state.doc.items.length} ${isCteSimplified()?'prestações':isService()?'serviço agregado':'produtos'} na operação`;
 if($('#add-item')){$('#add-item').disabled=isService()&&state.doc.items.length>0;$('#add-item').title=isService()?'Documento com uma prestação agregada. Edite o item existente.':'Adicionar item';}$('#table-info').textContent=`${total} itens encontrados`;$('#page-number').textContent=`${state.page} / ${pages}`;
 $('#previous-page').disabled=state.page<=1;$('#next-page').disabled=state.page>=pages;
 $('#select-all').onchange=e=>$$('.select-item').forEach(c=>c.checked=e.target.checked);
 $$('[data-sort]').forEach(b=>b.onclick=()=>{state.direction=state.sort===b.dataset.sort?-state.direction:1;state.sort=b.dataset.sort;rows();});
}
function render(){renderOperation();summary();rows();if(typeof RtcBatch!=='undefined')RtcBatch.syncReview();for(const button of $$('[data-export="groups"],[data-export="draft"]')){button.disabled=isService()||isNf3e()||isNfce();button.title=isService()||isNf3e()||isNfce()?'XML fiscal deste documento não disponível. Use JSON, CSV ou XML de simulação.':'';}$('#calculation-warnings').innerHTML=(state.calculation?[...state.calculation.warnings,...(!state.calculation.totals.complete?['CONSOLIDADO INCOMPLETO: há itens pendentes, não calculados ou com erro.']:[])]:state.doc.warnings||[]).map(w=>`<div class="notice">${esc(w)}</div>`).join('');}
async function contract(regime){return state.contracts[regime]??=await api('contract&regime='+regime);}
let classificationHintRequest=0;
async function classificationHints(){
 const request=++classificationHintRequest,context=JSON.stringify([state.doc.operation.regime,state.doc.operation.model,state.doc.operation.factDate,state.editing]);
 if(state.doc.operation.regime!=='regular'){$('#classification-hint').textContent='Simples Nacional: informe atividade, base de receita bruta, IS quando aplicável e as alíquotas efetivas do contribuinte no formulário de parâmetros da operação. Selecione os anexos utilizados.';return;}
 const cc=$('#it-cClassTrib')?.value,date=String(state.doc.operation.factDate||'').slice(0,10);
 if(!/^\d{6}$/.test(cc)||!/^\d{4}-\d{2}-\d{2}$/.test(date))return;
 try{
  const r=await api('catalog',{regime:'regular',path:'/calculadora/dados-abertos/classificacoes-tributarias/cbs-ibs/'+documentSigla()+'/'+cc,parameters:{data:date}});
  if(request!==classificationHintRequest||context!==JSON.stringify([state.doc.operation.regime,state.doc.operation.model,state.doc.operation.factDate,state.editing])||$('#it-cClassTrib')?.value!==cc)return;
  const v=r.data;
  $('#classification-hint').textContent=`Consulta oficial ${r.engine.versaoApp}: compatível com ${documentTitle()}: ${v.validoParaSiglaDfeInformado?'sim':'não'}. Nomenclatura: ${v.nomenclatura}. Tributação regular complementar: ${v.exigeGrupoTributacaoRegular?'exigida':'não exigida'}. Diferimento: ${v.permiteDiferimento?'permitido':'não permitido'}. Crédito presumido: ${v.possibilidadeCreditoPresumido?'possível':'não indicado'}. A seleção continua sob sua confirmação.`;
  const groups=[];
  if(v.exigeGrupoTributacaoRegular)groups.push('tributacaoRegular');
  if(String(state.doc.operation.factDate).slice(0,4)>='2027')groups.push('aliquotasNominais');
  if(typeof RtcGuided!=='undefined')RtcGuided.requireItem(groups);
 }catch(e){if(request===classificationHintRequest&&context===JSON.stringify([state.doc.operation.regime,state.doc.operation.model,state.doc.operation.factDate,state.editing]))$('#classification-hint').textContent='Consulta oficial não concluída: '+e.message;}
}
function updateItemRequirements(){
 const regular=state.doc.operation.regime==='regular',components=$('#base-mode').value==='components';
 let selective=false;try{selective=regular&&!!parseExact($('#item-extra').value||'{}').impostoSeletivo;}catch{}
 const required=new Set(['description','cClassTrib',...(isNfse()?['nbs','cIndOp']:[]),...(regular?['cst']:isNfse()?['activity']:['selectiveValue']),...(!components&&!selective?['base']:[])]);
 for(const input of $$('#item-fields input, #component-fields input')){
  input.required=input.id.startsWith('comp-')?components:required.has(input.id.slice(3));
  const title=input.closest('label').querySelector('.field-label');if(!title)continue;
  title.querySelector('.required-mark')?.remove();
  if(input.required){const mark=document.createElement('span');mark.className='required-mark';mark.textContent=' *';mark.setAttribute('aria-hidden','true');title.appendChild(mark);}
 }
 $('#it-cst')?.setAttribute('pattern','[0-9]{3}');$('#it-cClassTrib')?.setAttribute('pattern','[0-9]{6}');
 $('#it-nbs')?.setAttribute('pattern','[0-9]{9}');$('#it-cIndOp')?.setAttribute('pattern','[0-9]{6}');$('#it-cTribNac')?.setAttribute('pattern','(?:[0-9]{4}|[0-9]{6})');
 $('#it-description')?.setAttribute('pattern','.*\\S.*');
}
function itemHooks(){
 updateItemRequirements();
 $('#item-extra').addEventListener('input',updateItemRequirements);
 $('#conditional-fields')?.remove();
 for(const k of ['cst','cClassTrib','ncm','nbs','cIndOp','cTribNac'])$('#it-'+k)?.addEventListener('input',()=>{$('#classification-confirmed').checked=false;});
 $('#it-cClassTrib')?.addEventListener('blur',classificationHints);
 $('#it-ncm')?.addEventListener('blur',async()=>{
  const input=$('#it-ncm'),ncm=input.value,date=String(state.doc.operation.factDate||'').slice(0,10);if(!ncm||!date)return;
  let hint=$('#ncm-hint');if(!hint){hint=document.createElement('small');hint.id='ncm-hint';input.after(hint);}
  try{const r=await api('catalog',{regime:'regular',path:'/calculadora/dados-abertos/ncm',parameters:{ncm,data:date}});if($('#it-ncm')?.value===ncm)hint.textContent=typeof r.data==='object'?(r.data.descricao||pretty(r.data)):String(r.data);}catch(e){hint.textContent='Consulta NCM: '+e.message;}
 });
 for(const k of decimalKeys)$('#it-'+k)?.addEventListener('input',e=>e.target.setCustomValidity(''));
 classificationHints();
}
const itemFields=[['cIndOp','Indicador da operação · cIndOp'],['cTribNac','Código de tributação nacional · cTribNac'],['code','Código'],['description','Descrição'],['ncm','NCM'],['cest','CEST'],['cfop','CFOP'],['gtin','GTIN'],['unit','Unidade'],['quantity','Quantidade'],['unitPrice','Valor unitário'],['productValue','Valor bruto do produto'],['freight','Frete'],['insurance','Seguro'],['discount','Desconto'],['other','Outras despesas'],['cst','CST IBS/CBS'],['cClassTrib','cClassTrib'],['nbs','NBS (quando aplicável)'],['base','Base de cálculo informada'],['activity','Atividade do Simples Nacional'],['selectiveValue','IS informado · obrigatório no Simples']];
const decimalKeys=['quantity','unitPrice','productValue','freight','insurance','discount','other','base','selectiveValue'];
async function editItem(id=null){sync();if(isService()&&!id&&state.doc.items.length)throw Error('Edite o serviço agregado existente na NFS-e.');state.editing=id;$('#item-dialog .eyebrow').textContent=isService()?'SERVIÇO DA OPERAÇÃO':'PRODUTO DA OPERAÇÃO';const item=state.doc.items.find(i=>i.number===id)||{};$('#item-dialog-title').textContent=id?(isService()?'Editar serviço · item ':'Editar produto · item ')+id:(isService()?'Adicionar serviço':'Adicionar produto');$('#item-fields').innerHTML=itemFields.filter(([k])=>(!isTransport()||!['cest','gtin','unit','quantity','unitPrice','freight','insurance','other'].includes(k))&&(isNfse()?!['ncm','cest','cfop','gtin','unit','quantity','unitPrice','freight','insurance','other','selectiveValue'].includes(k):!['cIndOp','cTribNac'].includes(k))&&(state.doc.operation.regime==='simples'||!['activity','selectiveValue'].includes(k))).map(([k,l])=>field('it-'+k,isService()&&k==='productValue'?'Valor bruto da prestação':isService()&&k==='base'?(state.doc.operation.regime==='simples'?'Receita bruta do Simples · conferir':'Base IBS/CBS · conferir'):l,item[k])).join('');$('#classification-confirmed').checked=item.classificationState==='confirmada';$('#base-mode').value=item.baseMode||'manual';$('#base-mode').disabled=isService()||isNf3e()||state.doc.operation.regime==='simples';$('#components-confirmed').checked=item.componentsConfirmed===true;$('#item-extra').value=pretty(Object.keys(item.apiExtra||{}).length?item.apiExtra:{});const c=await contract('regular');$('#component-fields').innerHTML=Object.entries(c.components.schemas.ComponentesBaseCalculoInput.properties).map(([k,s])=>field('comp-'+k,s.description||k,item.components?.[k])).join('');$('#components-section').hidden=$('#base-mode').value!=='components';$('#classification-hint').textContent='Classificação '+(item.classificationState||'pendente')+'. Consulte o catálogo para a data do fato gerador. Confirme o enquadramento antes de calcular.';if(isNfse()&&state.doc.operation.regime==='simples')$('#item-fields').insertAdjacentHTML('beforeend',['tribISSQN','tpRetISSQN','tpBM'].map(key=>field('nfse-item-'+key,key+' · conforme documento',item.nfse?.[key]||'')).join(''));const spec=await contract(state.doc.operation.regime);const name=state.doc.operation.regime==='regular'?'ItemOperacaoInput':'ItemSimplesUnificadoInput';$('#item-schema-hint').textContent='Ative os grupos aplicáveis e preencha os campos indicados. Valores ausentes não são tratados como zero.';if(typeof RtcGuided!=='undefined'){await RtcGuided.item(state.doc.operation);RtcGuided.requireItem(state.doc.operation.regime==='regular'&&String(state.doc.operation.factDate).slice(0,4)>='2027'?['aliquotasNominais']:[]);}if(typeof RtcNfseBase!=='undefined')await RtcNfseBase.mount(state.doc.operation,item);$('#item-dialog').showModal();itemHooks();for(const k of decimalKeys){const el=$('#it-'+k);if(el)el.addEventListener('blur',()=>{try{el.value=decimal(el.value);}catch{el.setCustomValidity('Informe um decimal válido.');RtcUI.validation('Informe um decimal válido.',el);}});}}
function nextNumber(){const used=new Set(state.doc.items.map(i=>String(i.number)));let n=1;while(used.has(String(n)))n++;return String(n);}
async function saveItem(e){e.preventDefault();try{if(typeof RtcGuided!=='undefined')RtcGuided.flush('item-extra',true);}catch(error){RtcUI.validation(error.message);return;}updateItemRequirements();if(!$('#item-form').reportValidity())return;try{sync();const old=state.doc.items.find(i=>i.number===state.editing)||{};const it={...old,number:state.editing||nextNumber()};for(const [k] of itemFields){const el=$('#it-'+k);if(el)it[k]=decimalKeys.includes(k)?decimal(el.value):el.value;}it.classificationState=$('#classification-confirmed').checked?'confirmada':old.classificationState==='importada'?'importada':'pendente';if(isService()||isNf3e()){it.baseKind=state.doc.operation.regime;it.nfse??={};for(const key of ['tribISSQN','tpRetISSQN','tpBM'])if($('#nfse-item-'+key)){const value=$('#nfse-item-'+key).value;if(value)it.nfse[key]=value;else delete it.nfse[key];}}it.baseMode=$('#base-mode').value;it.componentsConfirmed=$('#components-confirmed').checked;it.components={};$$('[id^=comp-]').forEach(el=>{const val=decimal(el.value);if(val!=='')it.components[el.id.slice(5)]=val;});it.apiExtra=parseExact($('#item-extra').value||'{}');if(typeof RtcNfseBase!=='undefined'&&isNfse()){it.nfse??={};delete it.nfse.baseApuracaoOficial;delete it.nfse.baseReceiptToken;const receipt=RtcNfseBase.receiptToken();if(receipt)it.nfse.baseReceiptToken=receipt;}if(state.editing)state.doc.items[state.doc.items.findIndex(i=>i.number===state.editing)]=it;else state.doc.items.push(it);state.calculation=null;const saved=await api('save',{document:state.doc});if(saved?.document)Object.assign(state.doc,saved.document);$('#item-dialog').close();render();}catch(e){RtcUI.validation(e.message);}}
function detail(it){
 const result=calculatedItem(it.number),execution=state.calculation?.executions?.[result?.executionId]||state.calculation;
 $('#detail-title').textContent='Item '+it.number+' · '+(it.description||'Detalhamento');
 $('#detail-content').innerHTML=`<h3>Dados e classificação utilizados</h3><pre tabindex="0" role="region" aria-label="Dados e classificação utilizados">${esc(pretty(it))}</pre><h3>Memória de cálculo, fundamentação e retorno do motor</h3><pre tabindex="0" role="region" aria-label="Memória de cálculo e retorno do motor">${esc(pretty(result||{status:'PENDENTE',aviso:'Cálculo oficial não realizado.'}))}</pre><h3>Versão e processamento deste resultado</h3><pre tabindex="0" role="region" aria-label="Versão e processamento do resultado">${esc(pretty({engine:execution?.engine,processedAt:execution?.processedAt,warning:state.calculation?.warnings,trace:result?execution?.trace:undefined,nfseValidation:execution?.nfseValidation}))}</pre>`;
 $('#detail-dialog').showModal();
}
async function calculate(item=null,reviewed=false){
 sync();if(!reviewed&&await requestReview(item))return;
 if(typeof RtcGuided!=='undefined')RtcGuided.validateOperation();
 const result=await api('calculate',{document:state.doc,...(item?{item}:{})});state.calculation=result;render();
 const success=item?['CALCULADO','CALCULO_SIMULADO'].includes(calculatedItem(item)?.status):result.totals.complete;
 const message=success?(item?`Item ${item} processado. O consolidado considera os itens calculados; confira os estados dos demais itens e os alertas de simulação.`:'Motor oficial executado. Confira os resultados e eventuais alertas de simulação.'):'Processamento concluído com itens pendentes ou com erro. Consulte a memória de cada item.';
 await show(message,!success);
}
async function importXmlFile(file){
 const zone=$('#dropzone'),title=$('#xml-upload-title'),status=$('#xml-upload-status');
 if(!/\.xml$/i.test(file.name))throw Error('Selecione um arquivo XML.');
 zone.setAttribute('aria-busy','true');title.textContent='Importando XML…';status.textContent=file.name;
 try{await importContent('xml',file);title.textContent='XML importado';status.textContent=file.name+' · clique para importar outro';}
 catch(error){title.textContent='Tente importar novamente';status.textContent='Arraste um XML ou clique para escolher';throw error;}
 finally{zone.removeAttribute('aria-busy');$('#xml-file').value='';}
}
async function importContent(type,file=null,content=null){sync();const form=file?new FormData():null;if(file)form.append('file',file);const r=await api('import-'+type,content!==null?{content}:null,form);state.doc=r.document;state.calculation=null;state.page=1;render();location.hash='calculator';if(r.historyError)await show(r.historyError,true);if(r.historyDuplicates?.length){const matches=r.historyDuplicates;const disable=await RtcUI.confirm(`Esta nota possui ${matches.length} cálculo(s) ativo(s) encontrado(s) (até 50 mais recentes), com a mesma chave de acesso. Último cálculo: ${historyDate(matches[0].calculatedAt)}. Deseja desativar os registros anteriores? Eles permanecerão no banco.`);if(disable)await api('persistent-history-disable',{ids:matches.map(x=>x.id)});}await show('Importação realizada. Confira os dados, classifique os itens e confirme o local de incidência.');}
async function exportFile(format){sync();const r=await fetch('api/index.php?action=export',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':state.csrf},body:JSON.stringify({document:state.doc,format})});if(!r.ok){const e=await r.json();throw Error(e.error);}const blob=await r.blob(),filename=/filename="([^"]+)"/.exec(r.headers.get('Content-Disposition'))?.[1]||'exportacao';saveBlob(blob,filename);}
function saveBlob(blob,name){const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download=name;document.body.appendChild(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),5000);}
function engineVersionState(installed,published){
 if(!installed||!published)return 'unknown';if(installed===published)return 'same';
 const pattern=/^(\d+)\.(\d+)\.(\d+)(?:-[A-Za-z0-9.]+)?$/;const a=installed.match(pattern),b=published.match(pattern);if(!a||!b)return 'unknown';
 for(let i=1;i<=3;i++){const left=BigInt(a[i]),right=BigInt(b[i]);if(left!==right)return right>left?'newer':'local_ahead';}return 'different_revision';
}
async function checkEngineUpdates(local){
 const notice=$('#engine-update-notice');if(!notice)return;
 try{const remote=await api('engine-updates');const alerts=[];
 for(const regime of ['regular','simples']){const engine=remote.engines?.[regime],installed=local[regime]?.version?.versaoApp,name=regime==='regular'?'Regular':'Simples Nacional';
 if(!engine?.available)continue;
 const state=engineVersionState(installed,engine.version);
 if(state==='newer')alerts.push(`${name}: instalada ${installed}; publicada ${engine.version}.`);

 }
 if(alerts.length){const message='Nova versão no serviço oficial. '+alerts.join(' ')+' Aguarde a atualização e a validação de compatibilidade do motor pela equipe responsável.';notice.textContent=message;notice.hidden=false;
 const key='rtc.engine-alert.'+alerts.join('|');try{if(sessionStorage.getItem(key))return;sessionStorage.setItem(key,'1');}catch{}await show(message);}
 else{notice.textContent='';notice.hidden=true;}
 }catch{notice.textContent='';notice.hidden=true;}
}
let connectionCheckSequence=0;
async function status(){
 const check=++connectionCheckSequence;
 const result=await api('status');
 if(check!==connectionCheckSequence)return;
 for(const regime of ['regular','simples']){
  const element=$('#status-'+regime),connection=result[regime];
  const name=regime==='regular'?'Regular':'Simples',connectionState=connection.connected?'conectado':'indisponível',label=name+' · '+connectionState;
  element.className='badge '+(connection.connected?'positive':'negative');
  element.innerHTML=`<span class="connection-label">${esc(name)}<span class="connection-state"> · ${esc(connectionState)}</span></span>`;
  element.title=label+' · '+(connection.connected?`${connection.version.versaoApp} · banco ${connection.version.versaoDb}`:connection.error);
  const sidebarVersion=$('#sidebar-version-'+regime);if(sidebarVersion)sidebarVersion.textContent=connection.connected?(connection.version?.versaoApp||'Não informada'):'Indisponível';
 }
 $('#connections-output').textContent=pretty(result);
 checkEngineUpdates(result).catch(()=>{});
 if(result.regular.connected){
  const selectors=[['#op-incidenceUf','#op-incidenceMunicipality'],['#review-uf','#review-municipality']];
  await Promise.all(selectors.map(async([ufId,cityId])=>{
   const uf=$(ufId),city=$(cityId);
   if(uf&&city?.isConnected&&brazilUfs.includes(uf.value))await loadIncidenceMunicipalities(uf,city);
  }));
 }
}
async function testConnections(){
 const buttons=[$('#refresh-status'),$('#test-connections')];
 for(const button of buttons){button.disabled=true;button.setAttribute('aria-busy','true');}
 try{await status();}
 finally{for(const button of buttons){button.disabled=false;button.removeAttribute('aria-busy');}}
}
async function settings(){const s=await api('settings');$('#settings-fields').innerHTML=field('set-regular_url','URL do Regime Regular',s.regular_url)+field('set-simples_url','URL do Simples Nacional',s.simples_url)+field('set-timeout','Timeout · segundos (2–120)',s.timeout,null,'number')+field('set-max_upload_mb','Upload · MB (1–20)',s.max_upload_mb,null,'number')+field('set-max_items','Limite técnico de itens (1–10000)',s.max_items,null,'number');$('#swagger-regular').href=s.regular_url+'/swagger-ui/index.html';$('#swagger-simples').href=s.simples_url+'/swagger-ui/index.html';}
function catalogDateToInput(value){const parts=String(value||'').slice(0,10).match(/^(\d{4})-(\d{2})-(\d{2})$/);return parts?`${parts[3]}-${parts[2]}-${parts[1]}`:'';}
function catalogDateToIso(value){
 const parts=String(value).trim().match(/^(\d{2})-(\d{2})-(\d{4})$/);
 if(!parts)throw Error('Data inválida. Use dd-mm-yyyy, por exemplo 14-12-2026.');
 const day=Number(parts[1]),month=Number(parts[2]),year=Number(parts[3]);
 const leap=year%4===0&&(year%100!==0||year%400===0),days=[31,leap?29:28,31,30,31,30,31,31,30,31,30,31];
 if(year<1||month<1||month>12||day<1||day>days[month-1])throw Error('Data inválida. Confira o dia, o mês e o ano.');
 return `${parts[3]}-${parts[2]}-${parts[1]}`;
}
async function catalogSetup(){const reg=$('#catalog-regime').value,c=await contract(reg);if($('#catalog-regime').value!==reg)return;$('#catalog-path').innerHTML=Object.entries(c.paths).filter(([p,v])=>v.get&&(p.startsWith('/calculadora/dados-abertos/')||p.startsWith('/calculadora/simples-nacional/atividades')||p.startsWith('/calculadora/nfse/'))).map(([p,v])=>`<option value="${esc(p)}">${esc(v.get.summary||p)}</option>`).join('');catalogParams();}
function catalogParams(){
 const c=state.contracts[$('#catalog-regime').value],p=c.paths[$('#catalog-path').value]?.get,parameters=(p?.parameters||[]).filter(p=>['query','path'].includes(p.in));
 state.catalog=null;$('#catalog-output').innerHTML='';$('#catalog-search').value='';
 $('#catalog-parameters').innerHTML=parameters.map(p=>field('cat-'+p.name,p.schema?.format==='date'?'Data da consulta · dd-mm-aaaa':p.name+' · '+(p.description||''),p.schema?.format==='date'?catalogDateToInput(state.doc.operation.factDate):p.name==='siglaDfe'?documentSigla():'',null,'text',!!p.required)).join('');
 for(const parameter of parameters.filter(p=>p.schema?.format==='date')){
  const input=$('#cat-'+parameter.name);input.placeholder='dd-mm-yyyy';input.pattern='[0-9]{2}-[0-9]{2}-[0-9]{4}';input.maxLength=10;input.inputMode='numeric';input.title='Data no formato dd-mm-yyyy (dia-mês-ano)';
 }
}
async function catalogQuery(refresh=false){
 const regime=$('#catalog-regime').value,selectedPath=$('#catalog-path').value,definition=state.contracts[regime].paths[selectedPath]?.get,parameters={};let path=selectedPath;
 for(const parameter of (definition?.parameters||[]).filter(p=>['query','path'].includes(p.in))){
  const input=$('#cat-'+parameter.name);if(!input.reportValidity())return;if(input.value==='')continue;
  let value=input.value;
  if(parameter.schema?.format==='date'){try{value=catalogDateToIso(value);}catch(error){RtcUI.validation(error.message,input);return;}}
  if(parameter.in==='path')path=path.replace('{'+parameter.name+'}',encodeURIComponent(value));else parameters[parameter.name]=value;
 }
 const result=await api('catalog',{regime,path,parameters,refresh});
 if($('#catalog-regime').value!==regime||$('#catalog-path').value!==selectedPath)return;
 state.catalog=result;catalogRender();
}
function catalogRender(){const r=state.catalog;if(!r)return;const q=$('#catalog-search').value.toLocaleLowerCase('pt-BR'),values=Array.isArray(r.data)?r.data:[r.data];$('#catalog-output').innerHTML=`<p class="muted">Fonte: ${esc(r.engine.versaoApp)} · ${esc(r.engine.versaoDb)} · ${esc(r.retrievedAt)} · ${r.cached?'Cache da mesma versão e parâmetros':'Consulta atualizada'}</p>`+values.filter(v=>pretty(v).toLocaleLowerCase('pt-BR').includes(q)).map(v=>`<div class="catalog-row">${esc(pretty(v))}</div>`).join('');}
function historyMarkup(records){
 if(!records.length)return '<p role="status">Nenhum cálculo nesta sessão.</p>';
 const toolbar='<div class="history-toolbar"><label class="rtc-check"><input id="history-select-all" type="checkbox">Selecionar todos</label><span id="history-selection-count" class="muted" role="status" aria-live="polite"></span><button id="delete-selected-history" type="button" class="button secondary history-delete-button" disabled><span class="rtc-icon rtc-icon--delete" aria-hidden="true"></span>Excluir selecionados</button></div>';
 return toolbar+[...records].reverse().map(record=>`<div class="history-record"><label class="history-select-control" title="Selecionar este cálculo"><input type="checkbox" class="history-select-item" data-history-id="${esc(record.id)}" aria-label="Selecionar cálculo da ${String(record.model)==='63'?'BP-e':String(record.model)==='65'?'NFC-e':String(record.model)==='66'?'NF3e':String(record.model)==='97'?'CT-e Simplificado':String(record.model)==='57'?'CT-e':String(record.model)==='91'?'NFS-e':'NF-e'} ${esc(record.number||'sem número')}, ${esc(record.date)}"></label><div class="history-record-info"><h3>${String(record.model)==='63'?'BP-e':String(record.model)==='65'?'NFC-e':String(record.model)==='66'?'NF3e':String(record.model)==='97'?'CT-e Simplificado':String(record.model)==='57'?'CT-e':String(record.model)==='91'?'NFS-e':'NF-e'} ${esc(record.number||'sem número')}</h3><p class="muted">${esc(record.date)}</p><span class="muted">${esc(record.totals.calculated)}/${esc(record.totals.items)} itens · ${esc(record.engine?.versaoApp||'motor indisponível')} · ${esc(money(record.totals.total))}</span></div><div class="history-record-actions"><button type="button" class="button secondary" data-history="${esc(record.id)}"><span class="rtc-icon rtc-icon--edit" aria-hidden="true"></span>Editar como nova</button><button type="button" class="button secondary history-delete-button" data-history-delete="${esc(record.id)}"><span class="rtc-icon rtc-icon--delete" aria-hidden="true"></span>Excluir</button></div></div>`).join('');
}
function updateHistorySelection(){
 const boxes=$$('.history-select-item'),count=boxes.filter(box=>box.checked).length,all=$('#history-select-all');
 if(!all)return;
 all.checked=boxes.length>0&&count===boxes.length;all.indeterminate=count>0&&count<boxes.length;
 $('#history-selection-count').textContent=`${count} de ${boxes.length} selecionados`;
 $('#delete-selected-history').disabled=count===0;
}
async function history(){const records=await api('history');$('#history-output').innerHTML=historyMarkup(records);updateHistorySelection();}
async function deleteHistoryRecords(ids){
 if(!ids.length){RtcUI.validation('Selecione ao menos um cálculo do histórico.');return;}
 const message=ids.length===1?'Excluir este cálculo do histórico? Esta ação não pode ser desfeita.':`Excluir os ${ids.length} cálculos selecionados do histórico? Esta ação não pode ser desfeita.`;
 if(!await RtcUI.confirm(message))return;
 await api('history-delete',{ids});await history();
}
function bindHistory(){
 const output=$('#history-output');
 output.onchange=event=>{
  if(event.target.id==='history-select-all')$$('.history-select-item').forEach(box=>box.checked=event.target.checked);
  updateHistorySelection();
 };
 output.onclick=event=>{
  const button=event.target.closest('button');if(!button||button.disabled)return;
  work(async()=>{
   if(button.id==='delete-selected-history'){await deleteHistoryRecords($$('.history-select-item:checked').map(box=>box.dataset.historyId));}
   else if(button.dataset.history){const result=await api('history-load',{id:button.dataset.history});state.doc=result.document;state.calculation=null;render();location.hash='calculator';}
   else if(button.dataset.historyDelete)await deleteHistoryRecords([button.dataset.historyDelete]);
  });
 };
}
const historyModelLabels={'55':'NF-e','65':'NFC-e','91':'NFS-e','57':'CT-e','97':'CT-e Simplificado','63':'BP-e','66':'NF3e'};
function historyDate(value){if(!value)return 'Não informada';const dt=new Date(value);return Number.isNaN(dt.getTime())?'Data inválida':new Intl.DateTimeFormat('pt-BR',{dateStyle:'short',timeStyle:'medium',timeZone:'America/Sao_Paulo'}).format(dt);}
function persistentHistoryMarkup(records){
 if(!records.length)return '<div class="persistent-empty"><strong>Nenhum cálculo no histórico</strong><p>Os cálculos realizados aparecerão aqui.</p></div>';
 return '<div class="persistent-list">'+records.map(record=>{const key=String(record.accessKey||''),count=record.occurrenceCount||'1',order=record.occurrence||'1';const state=record.complete?'Calculado':'Parcial';return `<article class="persistent-record"><div class="persistent-record-head"><div><span class="persistent-overline">DOCUMENTO FISCAL</span><h2>${esc(historyModelLabels[record.model]||'Documento '+record.model)} ${esc(record.number||'sem número')}${key&&count>1?' ('+esc(order)+')':''}</h2></div><div class="persistent-head-right"><span class="persistent-state ${record.complete?'is-calculated':'is-partial'}">${esc(state)}</span><div class="persistent-key"><div><span>Chave de acesso</span><code>${esc(key||'Não informada')}</code></div>${key?`<button type="button" class="persistent-copy" data-persistent-copy="${esc(key)}" aria-label="Copiar chave de acesso" title="Copiar chave de acesso"><span class="rtc-icon rtc-icon--duplicate" aria-hidden="true"></span><span>Copiar</span></button>`:''}</div></div><div class="persistent-meta"><span><small>Emissão</small>${esc(historyDate(record.issueDate))}</span><span><small>Calculado em</small>${esc(historyDate(record.calculatedAt))}</span></div></div><div class="persistent-issuer"><small>Emitente</small><strong>${esc(record.issuerName||'Nome não informado')}</strong><span>${esc(record.issuerCnpj?formatCnpj(record.issuerCnpj):'CNPJ não informado')}</span></div><div class="persistent-values"><span>Produtos/serviços <strong>${esc(money(record.productValue))}</strong></span><span>Nota original <strong>${esc(money(record.invoiceTotal))}</strong></span><span>IBS + CBS <strong>${esc(money(record.ibsCbs))}</strong></span><span>Total de tributos <strong>${esc(money(record.total))}</strong></span></div><div class="persistent-record-foot"><span>Motor ${esc(record.engine||'não informado')}</span><div class="persistent-actions"><button class="button secondary" type="button" data-persistent-detail="${esc(record.id)}">Detalhes</button><button class="button secondary" type="button" data-persistent-disable="${esc(record.id)}">Excluir</button></div></div></article>`;}).join('')+'</div>';
}
async function copyHistoryKey(key){
 try{if(!navigator.clipboard?.writeText)throw Error('Área de transferência indisponível');await navigator.clipboard.writeText(key);toastr.options={escapeHtml:true,positionClass:'toast-top-right',timeOut:2500};toastr.success('Chave de acesso copiada.');}
 catch{RtcUI.validation('Não foi possível copiar automaticamente. Selecione e copie a chave exibida.');}
}

let persistentHistoryRecords=[];
function historySearchFold(value){return String(value??'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLocaleLowerCase('pt-BR').replace(/[^a-z0-9]/g,'');}
function historyDay(value){if(!value)return '';const dt=new Date(value);if(Number.isNaN(dt.getTime()))return '';const parts=new Intl.DateTimeFormat('en-CA',{year:'numeric',month:'2-digit',day:'2-digit',timeZone:'America/Sao_Paulo'}).formatToParts(dt);const get=type=>parts.find(part=>part.type===type).value;return `${get('year')}-${get('month')}-${get('day')}`;}
function filterPersistentHistory(records,query,start,end,dateType){
 const needle=historySearchFold(query);if(start&&end&&start>end)return [];
 return records.filter(record=>{const day=historyDay(dateType==='calculatedAt'?record.calculatedAt:record.issueDate);if((start&&(!day||day<start))||(end&&(!day||day>end)))return false;
 const label=historyModelLabels[record.model]||'Documento '+record.model;
 const fields=[record.issuerName,record.issuerCnpj,formatCnpj(record.issuerCnpj),label,record.number,label+' '+(record.number||''),record.accessKey,historyDate(record.issueDate),historyDate(record.calculatedAt)];
 return !needle||fields.some(value=>historySearchFold(value).includes(needle));});
}
let persistentPage=1,persistentRequest=0,persistentFilterTimer;
function renderPersistentHistory(){clearTimeout(persistentFilterTimer);persistentRequest++;persistentFilterTimer=setTimeout(()=>work(()=>persistentHistory(1)),250);}
async function persistentHistory(page=1){
 const restorePageFocus=$('#persistent-pagination').contains?.(document.activeElement);
 const request=++persistentRequest;const data=await api('persistent-history-page',{page,search:$('#persistent-search').value,start:$('#persistent-date-start').value,end:$('#persistent-date-end').value,dateType:$('#persistent-date-type').value});if(request!==persistentRequest)return;
 persistentPage=Number(data.page);persistentHistoryRecords=data.records;
 $('#persistent-history-output').innerHTML=data.records.length?persistentHistoryMarkup(data.records):'<div class="persistent-empty"><strong>Nenhum cálculo encontrado</strong><p>Confira os filtros ou realize um cálculo.</p></div>';
 $('#persistent-filter-count').textContent=data.total+' cálculo(s)';
 $('#persistent-pagination').innerHTML='<button type="button" class="button secondary p-button p-button-touch p-button-default" data-history-page="'+(persistentPage-1)+'" '+(persistentPage<=1?'disabled':'')+' aria-label="Página anterior">Anterior</button><span role="status" aria-live="polite" tabindex="-1">Página '+persistentPage+' de '+data.pages+'</span><button type="button" class="button secondary p-button p-button-touch p-button-default" data-history-page="'+(persistentPage+1)+'" '+(persistentPage>=Number(data.pages)?'disabled':'')+' aria-label="Próxima página">Próxima</button>';
 if(restorePageFocus)$('#persistent-pagination [role="status"]').focus({preventScroll:true});
}
function calculationTableMarkup(result,actions=''){
 const doc=result.document||{},items=doc.items||[],names=columns;
 const body=items.map(item=>{const values=item.values||{};return '<tr><td></td>'+names.map(([key])=>{if(key==='description')return descriptionCell(item.description);const value=key==='issuerCnpj'?(formatCnpj(doc.issuer?.CNPJ)||'—'):key==='issuerName'?(doc.issuer?.xNome||'—'):key==='recipientCnpj'?recipientCnpj(doc):key==='recipientName'?recipientName(doc):['productValue','base','cbs','ibsState','ibsCity','ibs','is','ibsCbs'].includes(key)?money(key==='productValue'?item[key]:values[key]):key.endsWith('Rate')?rate(values[key]):key==='quantity'?formatQuantity(item[key]):item[key]??'—';return '<td class="'+(['issuerName','recipientName'].includes(key)?'party-name':'')+'" title="'+esc(value)+'">'+(['issuerName','recipientName'].includes(key)?partyNameMarkup(value):esc(value))+'</td>';}).join('')+'<td>'+esc(item.status||'PENDENTE')+(item.batchIncidence?'<small class="batch-item-incidence">'+esc(item.batchIncidence.uf+' · '+item.batchIncidence.city)+'</small>':'')+'</td><td><div class="batch-row-actions">'+(typeof actions==='function'?actions(item):actions)+'</div></td></tr>';}).join('');
 return '<div class="products-panel"><div class="table-wrap" tabindex="0" role="region" aria-label="Produtos e tributos do documento"><table><thead><tr><th></th>'+names.map(([key,label])=>'<th class="'+(['issuerName','recipientName'].includes(key)?'party-name':'')+'">'+esc(label)+'</th>').join('')+'<th>Status</th><th>'+(actions?'Ações':'')+'</th></tr></thead><tbody>'+body+'</tbody><tfoot>'+productsTotalMarkup(result,doc)+'</tfoot></table></div></div>';
}
function persistentDetails(result){$('#persistent-history-detail').innerHTML=calculationTableMarkup(result);$('#persistent-history-dialog').showModal();}
function showOriginalXml(xml){$('#original-xml-content').textContent=xml;$('#original-xml-dialog').showModal();}
const dismissibleDialogs=new WeakSet();
function bindDialogBackdrop(dialog){
 if(dialog.id==='batch-processing-dialog'||dismissibleDialogs.has(dialog))return;dismissibleDialogs.add(dialog);
 let startedOutside=null;
 dialog.addEventListener('keydown',event=>{
  if(event.key!=='Tab')return;
  const controls=[...dialog.querySelectorAll('button,input,select,textarea,a[href],[tabindex]')].filter(el=>!el.disabled&&el.tabIndex>=0&&el.getClientRects().length&&!el.closest('[inert]'));
  const first=controls[0],last=controls.at(-1);
  if(!first){event.preventDefault();dialog.focus();return;}
  if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}
  else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
 });
 const outside=event=>{const r=dialog.getBoundingClientRect();return event.clientX<r.left||event.clientX>r.right||event.clientY<r.top||event.clientY>r.bottom;};
 dialog.addEventListener('pointerdown',event=>{startedOutside=event.target===dialog&&outside(event);});
 dialog.addEventListener('click',event=>{const shouldClose=event.target===dialog&&outside(event)&&startedOutside!==false;startedOutside=null;if(shouldClose)dialog.close();});
}
function bindPersistentHistory(){
 $('#persistent-pagination').onclick=event=>{const button=event.target.closest('[data-history-page]');if(button&&!button.disabled)work(()=>persistentHistory(Number(button.dataset.historyPage)));};
 for(const id of ['persistent-search','persistent-date-start','persistent-date-end','persistent-date-type'])$('#'+id).addEventListener('input',renderPersistentHistory);
 $('#persistent-clear-filters').onclick=()=>{for(const id of ['persistent-search','persistent-date-start','persistent-date-end'])$('#'+id).value='';$('#persistent-date-type').value='issueDate';renderPersistentHistory();};
 bindDialogBackdrop($('#persistent-history-dialog'));
 $('#persistent-history-output').onclick=event=>{const button=event.target.closest('button');if(!button)return;work(async()=>{if(button.dataset.persistentCopy){await copyHistoryKey(button.dataset.persistentCopy);}else if(button.dataset.persistentDetail){const result=await api('persistent-history-details',{id:button.dataset.persistentDetail});persistentDetails(result.calculation);}else if(button.dataset.persistentDisable&&await RtcUI.confirm('Desativar este cálculo no histórico? O registro permanece no banco.')){await api('persistent-history-disable',{ids:[button.dataset.persistentDisable]});await persistentHistory(persistentPage);}});};}
async function docs(){const reg=$('#docs-regime').value,c=await contract(reg);$('#docs-schema').innerHTML=Object.keys(c.components.schemas).sort().map(k=>`<option>${esc(k)}</option>`).join('');$('#docs-schema').value=reg==='regular'?'OperacaoInput':'OperacaoSimplesNaoAssistidaInput';schemaRender();}
function schemaRender(){$('#schema-output').textContent=pretty(state.contracts[$('#docs-regime').value]?.components.schemas[$('#docs-schema').value]);}
async function dashboardSummary(){
 const total=$('#dashboard-history-total'),today=$('#dashboard-history-today'),error=$('#dashboard-history-error');
 total.textContent='—';today.textContent='—';error.hidden=true;
 try{const summary=await api('dashboard-summary',{});total.textContent=String(summary.total);today.textContent=String(summary.today);}
 catch{error.textContent='Não foi possível carregar o resumo. Confira se o MySQL do XAMPP está disponível.';error.hidden=false;}
}
const pageDescriptions={batchreview:'Confira os produtos e tributos dos documentos selecionados.',batch:'Importe vários XML, confira cada nota e acompanhe os cálculos.',manual:'Consulte a UF e o município de incidência por tipo de documento.',dashboard:'Acompanhe seus cálculos de IBS, CBS e IS.',calculator:'Importe uma nota ou preencha os dados para calcular os tributos.',calchistory:'Consulte os cálculos salvos neste computador. Ao excluir, o registro é desativado.',history:'Consulte e organize os cálculos desta sessão. Exporte os dados que deseja guardar.',catalog:'Consulte as classificações e confira a data de validade.',settings:'Ajuste as conexões e as preferências do sistema.',documentation:'Consulte informações técnicas e as fontes oficiais utilizadas.'};
async function route(){const page=location.hash.slice(1)||'dashboard';const known=['batchreview','batch','manual','dashboard','calculator','catalog','history','calchistory','settings','documentation'];if(!known.includes(page)){location.hash='dashboard';return;}if(typeof RtcBatch!=='undefined')await RtcBatch.beforeRoute(page);$$('.page').forEach(s=>s.hidden=s.id!=='page-'+page);$$('nav a[data-page]').forEach(a=>{const current=a.dataset.page===(['batch','batchreview'].includes(page)?'calculator':page);a.classList.toggle('active',current);if(current)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current');});$('#page-title').textContent=page==='batchreview'?'Conferência do lote':page==='batch'?'Importação em lote':$(`nav a[data-page="${page}"]`).textContent.trim();$('#page-subtitle').textContent=pageDescriptions[page];if(page==='dashboard')await dashboardSummary();if(page==='batchreview'&&typeof RtcBatch!=='undefined')await RtcBatch.renderSelected();if(page==='batch'&&typeof RtcBatch!=='undefined')await RtcBatch.load();if(page==='catalog')await catalogSetup();if(page==='history')await history();if(page==='calchistory')await persistentHistory();if(page==='settings')await settings();if(page==='documentation')await docs();}
function bindSidebar(){
 const mobile=window.matchMedia('(max-width: 760px)'),toggle=$('#toggle-menu'),sidebar=$('#sidebar'),backdrop=$('#sidebar-backdrop');
 function update(){
  const open=mobile.matches?document.body.classList.contains('mobile-menu-open'):!document.body.classList.contains('collapsed');
  toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Fechar menu':'Abrir menu');
  sidebar.setAttribute('aria-hidden',String(!open));backdrop.hidden=!(mobile.matches&&open);
  const modal=mobile.matches&&open;sidebar.setAttribute('role',modal?'dialog':'complementary');sidebar.setAttribute('aria-label','Menu principal');
  if(modal)sidebar.setAttribute('aria-modal','true');else sidebar.removeAttribute?.('aria-modal');
  const workspace=$('.workspace');if(workspace)workspace.inert=modal;
 }
 function close(restoreFocus=false){document.body.classList.remove('mobile-menu-open');update();if(restoreFocus)toggle.focus();}
 toggle.onclick=()=>{document.body.classList.toggle(mobile.matches?'mobile-menu-open':'collapsed');update();if(mobile.matches&&document.body.classList.contains('mobile-menu-open'))$('#close-sidebar').focus();};
 $('#close-sidebar').onclick=()=>close(true);backdrop.onclick=()=>close(true);
 $$('#sidebar a').forEach(link=>link.addEventListener('click',()=>{if(mobile.matches)close();}));
 window.addEventListener('keydown',event=>{
  if(!mobile.matches||!document.body.classList.contains('mobile-menu-open'))return;
  if(event.key==='Escape'){event.preventDefault?.();close(true);}
  if(event.key==='Tab'){
   const controls=[...sidebar.querySelectorAll('a[href],button:not(:disabled)')].filter(el=>el.getClientRects().length),first=controls[0],last=controls.at(-1);
   if(first&&event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}
   else if(last&&!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}
  }
 });
 window.addEventListener('hashchange',()=>{if(mobile.matches)close();});
 mobile.addEventListener('change',()=>close());close();
}
function bindScrollNavigation(){
 const button=$('#back-to-top'),header=$('.app-header');
 const updateButton=()=>{button.hidden=window.scrollY<=300;};
 const updateHeader=()=>{document.documentElement.style.setProperty('--header-height',Math.ceil(header.getBoundingClientRect().height)+'px');};
 button.onclick=()=>{
  $('#main-content').focus({preventScroll:true});
  window.scrollTo({top:0,behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});
 };
 window.addEventListener('scroll',updateButton,{passive:true});
 window.addEventListener('resize',()=>{updateHeader();updateButton();});
 window.addEventListener('pageshow',updateButton);
 if(window.ResizeObserver)new window.ResizeObserver(updateHeader).observe(header);
 updateHeader();updateButton();
}
function bind(){if(typeof RtcBatch!=='undefined')RtcBatch.bind();RtcUI.initialize();$$('dialog').forEach(bindDialogBackdrop);bindReview();bindSidebar();bindScrollNavigation();
 document.addEventListener('click',copyDescription);
 window.addEventListener('hashchange',()=>work(route));
 $$('[data-input]').forEach(b=>b.onclick=()=>{$$('[data-input]').forEach(x=>x.classList.toggle('active',x===b));$$('.input-mode').forEach(x=>x.hidden=x.id!=='input-'+b.dataset.input);});
 $('#xml-file').onchange=e=>e.target.files[0]&&work(()=>importXmlFile(e.target.files[0]));$('#json-file').onchange=e=>{const file=e.target.files[0];$('#remove-json-file').hidden=!file;if(file)work(()=>importContent('json',file));};$('#import-json-text').onclick=()=>work(()=>importContent('json',null,$('#json-text').value));
 $('#remove-json-file').onclick=()=>{$('#json-file').value='';$('#remove-json-file').hidden=true;$('#json-file').focus();};
 $('#json-text').oninput=()=>$('#clear-json-text').disabled=!$('#json-text').value;
 $('#clear-json-text').onclick=()=>{$('#json-text').value='';$('#clear-json-text').disabled=true;$('#json-text').focus();};
 const dz=$('#dropzone');dz.ondragover=e=>{e.preventDefault();dz.classList.add('drag');$('#xml-upload-title').textContent='Solte aqui para importar';};dz.ondragleave=()=>{dz.classList.remove('drag');$('#xml-upload-title').textContent='Arraste seu XML para cá';};dz.ondrop=e=>{e.preventDefault();dz.classList.remove('drag');if(e.dataTransfer.files[0])work(()=>importXmlFile(e.dataTransfer.files[0]));};
 $('#add-item').onclick=()=>work(()=>editItem());$('#item-form').onsubmit=saveItem;$$('.close-dialog').forEach(b=>b.onclick=()=>b.closest('dialog').close());$('#base-mode').onchange=()=>{$('#components-section').hidden=$('#base-mode').value!=='components';updateItemRequirements();};
 $('#products-body').onclick=e=>{const b=e.target.closest('[data-item-action]');if(!b)return;work(async()=>{sync();const id=b.dataset.id,it=state.doc.items.find(i=>i.number===id);switch(b.dataset.itemAction){case 'edit':await editItem(id);break;case 'detail':detail(it);break;case 'xml':await downloadOriginalXml();break;case 'calculate':await calculate(id);break;case 'duplicate':if(isService())throw Error('Este documento permite uma prestação agregada.');state.doc.items.push({...structuredClone(it),number:nextNumber()});state.calculation=null;await api('save',{document:state.doc});render();break;case 'delete':if(await RtcUI.confirm('Excluir este produto da simulação?')){state.doc.items=state.doc.items.filter(i=>i.number!==id);state.calculation=null;await api('save',{document:state.doc});render();}break;}});};
 $('#search-items').oninput=()=>{state.page=1;rows();};$('#filter-status').onchange=()=>{state.page=1;rows();};$('#previous-page').onclick=()=>{state.page--;rows();};$('#next-page').onclick=()=>{state.page++;rows();};
 $('#calculate-all').onclick=$('#recalculate').onclick=()=>work(()=>calculate());
 $('#clear-document').onclick=async()=>{if(await RtcUI.confirm('Limpar a simulação atual? O histórico da sessão será mantido.'))work(async()=>{const r=await api('clear',{});state.doc=r.document;state.calculation=null;render();$('#xml-upload-title').textContent='Arraste seu XML para cá';$('#xml-upload-status').textContent='Solte o arquivo ou clique para escolher';});};
 $('#validate-document').onclick=()=>work(async()=>{sync();const r=await api('validate',{document:state.doc});$('#detail-title').textContent='Validação da simulação e do XML original';$('#detail-content').innerHTML='<pre>'+esc(pretty(r))+'</pre><p class="muted">Sem autorização SEFAZ ou verificação criptográfica da assinatura.</p>';$('#detail-dialog').showModal();});
 $('#bulk-classification').onclick=()=>work(async()=>{sync();const ids=$$('.select-item:checked').map(c=>c.dataset.id);if(!ids.length)throw Error('Selecione os produtos na tabela.');const cst=await RtcUI.prompt('CST IBS/CBS (3 dígitos)',/^\d{3}$/);if(cst===null)return;const cc=await RtcUI.prompt('cClassTrib (6 dígitos)',/^\d{6}$/);if(cc===null)return;if(!/^\d{3}$/.test(cst)||!/^\d{6}$/.test(cc))throw Error('CST ou cClassTrib inválido.');if(await RtcUI.confirm(`Aplicar CST ${cst} e cClassTrib ${cc} aos ${ids.length} itens selecionados? Confirme a adequação fiscal de cada produto.`)){state.doc.items.forEach(i=>{if(ids.includes(i.number)){i.cst=cst;i.cClassTrib=cc;i.classificationState='confirmada';}});state.calculation=null;await api('save',{document:state.doc});render();}});
 $$('[data-export]').forEach(b=>b.onclick=()=>work(()=>exportFile(b.dataset.export)));
 $('#refresh-status').onclick=$('#test-connections').onclick=()=>testConnections().catch(error=>show(error.message,true));
 $('#settings-form').onsubmit=e=>{e.preventDefault();work(async()=>{const data={};$$('[id^=set-]').forEach(el=>data[el.id.slice(4)]=el.value);await api('save-settings',data);show('Configurações salvas.');await settings();await status();});};$('#clear-cache').onclick=()=>work(async()=>{await api('clear-cache',{});show('Cache tributário limpo.');});
 $('#catalog-regime').onchange=()=>work(catalogSetup);$('#catalog-path').onchange=catalogParams;$('#query-catalog').onclick=()=>work(()=>catalogQuery());$('#refresh-catalog').onclick=()=>work(()=>catalogQuery(true));$('#catalog-search').oninput=catalogRender;
 bindHistory();bindPersistentHistory();
 $('#docs-regime').onchange=()=>work(docs);$('#docs-schema').onchange=schemaRender;
 $('#download-contract').onclick=()=>work(async()=>{const reg=$('#docs-regime').value;saveBlob(new Blob([pretty(await contract(reg))],{type:'application/json'}),'openapi-'+reg+'.json');});
 $('#operation-help').onclick=()=>work(async()=>{sync();$('#docs-regime').value=state.doc.operation.regime;location.hash='documentation';});
 $('#item-help').onclick=()=>work(async()=>{const c=await contract(state.doc.operation.regime),name=state.doc.operation.regime==='regular'?'ItemOperacaoInput':'ItemSimplesUnificadoInput';$('#detail-title').textContent='Contrato: '+name;$('#detail-content').innerHTML='<pre>'+esc(pretty(c.components.schemas))+'</pre>';$('#detail-dialog').showModal();});
 $('#page-calculator').addEventListener('input',e=>{if(!e.target.closest('dialog')&&(e.target.id.startsWith('op-')||e.target.id.startsWith('nfse-')||e.target.id.startsWith('cte-')||e.target.id.startsWith('bpe-')||e.target.id.startsWith('nf3e-')||['operation-extra','issuer-json','recipient-json','incidence-confirmed'].includes(e.target.id))){if(e.target.id==='issuer-json'){try{state.doc.issuer=parseExact(e.target.value||'{}');}catch{}}if(['op-incidenceUf','op-incidenceMunicipality'].includes(e.target.id))$('#incidence-confirmed').checked=false;state.calculation=null;summary();rows();$('#calculation-warnings').innerHTML='<div class="notice">Dados alterados. Execute novamente o motor oficial.</div>';}});
}
work(async()=>{const init=await api('init');state.csrf=init.csrf;state.batchId=init.batchId||null;state.doc=init.document;state.calculation=init.calculation;bind();render();await settings();await route();}).then(()=>status().catch(e=>show(e.message,true)));

// Reconfere metadados públicos enquanto a aplicação permanece aberta.
setInterval(()=>status().catch(()=>{}),21600000);

async function downloadOriginalXml(batchId=null){const response=await fetch('api/index.php?action='+(batchId?'batch-download-xml':'download-original-xml'),{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':state.csrf},body:JSON.stringify(batchId?{id:batchId}:{})});if(!response.ok){const error=await response.json();throw Error(error.error||'Não foi possível baixar o XML.');}saveBlob(await response.blob(),'documento-original.xml');}
