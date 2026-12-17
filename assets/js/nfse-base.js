'use strict';
const RtcNfseBase=(()=>{
 let sequence=0,active=null;
 function node(tag,attrs={},text){const el=document.createElement(tag);for(const [key,value] of Object.entries(attrs))el.setAttribute(key,String(value));if(text!==undefined)el.textContent=text;return el;}
 function fields(year){return ['valorServico','descontoIncondicional','vCalcReeRepRes','vCalcDedRedIBSCBS',...(year<2033?['iss']:[]),...(year<2027?['pis','cofins']:[])];}
 const context=()=>JSON.stringify([state.doc.operation.model,state.doc.operation.regime,state.doc.operation.factDate,state.editing]);
 function signature(editor){try{return JSON.stringify([context(),decimal($('#it-productValue').value),decimal($('#it-discount').value),decimal($('#it-base').value),editor.read(true)]);}catch{return null;}}
 async function mount(op,item){const epoch=++sequence,host=$('#nfse-base-panel');active=null;if(!host)return;host.hidden=String(op.model)!=='91'||op.regime!=='regular';host.replaceChildren();if(host.hidden)return;
  const snapshot=context(),year=Number(String(op.factDate).slice(0,4));host.append(node('p',{role:'status'},'Carregando apuração oficial da base…'));
  try{const spec=await contract('regular');if(epoch!==sequence||snapshot!==context())return;
   const definition=spec.components.schemas.NfseBaseCalculoInput,keys=fields(year),source=item.nfse?.baseApuracaoOficial;
   const initial={};if(source?.factDate===op.factDate)for(const key of keys)if(source.payload[key]!==undefined)initial[key]=source.payload[key];
   for(const [key,id] of [['valorServico','it-productValue'],['descontoIncondicional','it-discount']])if($('#'+id)?.value!=='')initial[key]=$('#'+id).value;
   const editor=RtcGuided.tree({type:'object',properties:Object.fromEntries(keys.map(key=>[key,definition.properties[key]])),required:keys},initial,spec);
   // Obrigatórios desta seção valem apenas ao solicitar a apuração, não ao salvar uma base manual.
   for(const el of editor.element.querySelectorAll('input,select'))el.required=false;
   const details=node('details',{class:'guided-group'});details.open=!item.base;details.append(node('summary',{},'Apurar base de IBS/CBS no motor oficial'));
   details.append(node('p',{class:'notice'},'Ano do fato gerador: '+String(op.factDate).slice(0,4)+'. Confira todos os componentes aplicáveis; informe zero expressamente quando cabível. Esta apuração não calcula a receita do Simples nem a base do ISS. PIS/COFINS: somente até 2026. ISS: somente até 2032.'));
   details.append(editor.element);const checkLine=node('label',{class:'rtc-check'}),confirmed=node('input',{type:'checkbox'});checkLine.append(confirmed,node('span',{},'Conferi os componentes da base e os zeros informados.'));details.append(checkLine);
   const actions=node('div',{class:'toolbar'}),preview=node('button',{type:'button',class:'button secondary p-button p-button-touch'},'Apurar base no motor'),apply=node('button',{type:'button',class:'button primary p-button p-button-touch'},'Usar esta base');apply.disabled=true;actions.append(preview,apply);details.append(actions);
   const result=node('p',{role:'status','aria-live':'polite',class:'notice'},'A base atual só será substituída após clicar em Usar esta base. Salve o item para guardar a alteração.');details.append(result);host.replaceChildren(details);
   let receipt=null,appliedSignature=null;active={token:()=>receipt&&appliedSignature&&appliedSignature===signature(editor)?receipt.token:null};
   function invalidate(){sequence++;if(receipt){result.textContent='Dados alterados. Apure novamente para aplicar uma nova base.';}receipt=null;appliedSignature=null;apply.disabled=true;}
   editor.element.oninput=invalidate;editor.element.onchange=invalidate;confirmed.addEventListener('change',invalidate);
   for(const [key,id] of [['valorServico','it-productValue'],['descontoIncondicional','it-discount'],[null,'it-base']])$('#'+id).addEventListener('input',()=>{invalidate();if(key){const input=editor.children[key].input;input.value=$('#'+id).value;input.dispatchEvent(new Event('input',{bubbles:true}));}});
   preview.onclick=()=>work(async()=>{const values=editor.read(true);if(!confirmed.checked)throw Error('Confirme os componentes da base, inclusive os zeros aplicáveis.');invalidate();const request=++sequence;preview.disabled=true;try{
    const response=await api('nfse-base',{operation:{model:String(op.model),regime:op.regime,factDate:op.factDate},values,confirmed:true});
    if(request!==sequence||snapshot!==context()||JSON.stringify(values)!==JSON.stringify(editor.read(true)))return;
    receipt=response;appliedSignature=null;apply.disabled=false;result.textContent='Base de IBS/CBS apurada pelo motor: '+money(response.baseCalculo)+'. Clique em Usar esta base para aplicar.';
   }finally{preview.disabled=false;}});
   apply.onclick=()=>{if(!receipt||snapshot!==context())return;const current=receipt;for(const [key,id] of [['valorServico','it-productValue'],['descontoIncondicional','it-discount']]){const input=$('#'+id);input.value=current.payload[key];input.dispatchEvent(new Event('input',{bubbles:true}));}$('#it-base').value=current.baseCalculo;$('#base-mode').value='manual';$('#classification-confirmed').checked=false;receipt=current;appliedSignature=signature(editor);apply.disabled=true;result.textContent='Base oficial aplicada: '+money(current.baseCalculo)+'. Confirme a classificação e salve o item. Os tributos ainda precisam ser calculados.';};
   if(source?.factDate===op.factDate&&item.nfse?.baseReceiptToken){receipt={token:item.nfse.baseReceiptToken};appliedSignature=signature(editor);}
  }catch(error){if(epoch===sequence){host.replaceChildren(node('p',{class:'notice'},'Apuração indisponível: '+error.message+'. A base manual permanece disponível.'));active=null;}}
 }
 return {mount,fields,receiptToken:()=>active?.token()||null};
})();
