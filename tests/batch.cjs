const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
(async()=>{
const fields={};for(const id of ['batch-head','batch-search','batch-filter-status','batch-select-all','batch-selection-count','batch-review-selected','batch-selected-output','batch-group-model','batch-group-source','batch-group-uf','batch-group-city','batch-group-count','batch-group-calculate','batch-processing-title','batch-processing-message','batch-processing-status','batch-loading','batch-dropzone','batch-save-review','batch-cancel-review','batch-review-banner','single-import-panel','batch-body','batch-failures','batch-calculate','batch-clear','batch-files','batch-status','batch-progress','batch-stop'])fields['#'+id]={innerHTML:'',textContent:'',value:'',classList:{add(){}}};
const modalEvents={};fields['#batch-processing-dialog']={open:false,showModal(){this.open=true},close(){this.open=false},addEventListener(name,fn){modalEvents[name]=fn}};
const sandbox={document:{querySelector:s=>fields[s],querySelectorAll:()=>[]},console,location:{hash:'batch'},RtcUI:{confirm:async()=>true},FormData:class{constructor(){this.fields={}}append(key,value){this.fields[key]=value}},render(){},state:{batchId:null}};vm.createContext(sandbox);
vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);vm.runInContext(fs.readFileSync('assets/js/batch.js','utf8'),sandbox);
sandbox.show=async()=>{};sandbox.rows=[];let calls=[];
sandbox.api=async(action,data,form)=>{calls.push(action);if(action==='batch-import'){if(calls.filter(x=>x==='batch-import').length===2)throw Error('Arquivo inválido simulado');return {};}if(action==='batch-list')return {records:[]};throw Error(action);};
vm.runInContext(`RtcBatch.bind();RtcBatch.syncReview()`,sandbox);assert(fields['#batch-review-banner'].hidden&&!fields['#single-import-panel'].hidden);
await fields['#batch-files'].onchange({target:{files:[{name:'primeiro.xml'},{name:'invalido.xml'},{name:'terceiro.xml'}]}});assert.equal(calls.filter(x=>x==='batch-import').length,3);assert(fields['#batch-failures'].innerHTML.includes('Arquivo inválido simulado'));assert(fields['#batch-calculate'].disabled);
const html=vm.runInContext(`RtcBatch.row({id:'abc',name:'<img onerror=x>.xml',issuer:'<script>',model:'63',number:'123',items:1,regime:'regular',ready:false,complete:false,totals:null})`,sandbox);assert(html.includes('&lt;script&gt;')&&!html.includes('<script>'));assert(html.includes('BP-e')&&html.includes('A conferir')&&!html.includes('R$ 0,00'));
vm.runInContext(`state.batchId='abc';RtcBatch.syncReview()`,sandbox);assert(!fields['#batch-review-banner'].hidden&&fields['#single-import-panel'].hidden);
let canceled=false;modalEvents.cancel({preventDefault(){canceled=true}});assert(canceled);
const index=fs.readFileSync('index.php','utf8');assert(index.includes('id="batch-files" type="file" accept=".xml" multiple'));assert(index.indexOf('assets/js/batch.js')<index.indexOf('assets/js/app.js'));
fields['#page-calculator']={hidden:false};let syncCalls=0;sandbox.sync=()=>syncCalls++;sandbox.api=async action=>{assert.equal(action,'save');return {}};vm.runInContext('state.batchId=null',sandbox);await vm.runInContext("RtcBatch.beforeRoute('batch')",sandbox);assert.equal(syncCalls,1);vm.runInContext("state.batchId='abc'",sandbox);await vm.runInContext("RtcBatch.beforeRoute('batch')",sandbox);assert.equal(syncCalls,1);
let uploaded=0;sandbox.api=async action=>{if(action==='batch-import'){assert(fields['#batch-processing-dialog'].open);uploaded++;return {}}if(action==='batch-list')return {records:[],limits:{files:100}};throw Error(action)};await fields['#batch-files'].onchange({target:{files:Array.from({length:100},(_,i)=>({name:i+'.xml'}))}});assert.equal(uploaded,100);assert(!fields['#batch-processing-dialog'].open);await fields['#batch-files'].onchange({target:{files:Array.from({length:101},(_,i)=>({name:i+'.xml'}))}});assert.equal(uploaded,100);
sandbox.api=async action=>{if(action==='batch-import')return {};throw Error('Falha de atualização simulada')};await fields['#batch-files'].onchange({target:{files:[{name:'teste.xml'}]}});assert(!fields['#batch-processing-dialog'].open);
// Cada decisão afeta apenas o arquivo repetido; a fila continua.
for(const choice of ['cancel','repeat','replace']){const sent=[];sandbox.RtcUI.batchDuplicate=async()=>choice;let attempts=0;sandbox.api=async(action,data,form)=>{if(action==='batch-list')return {records:[],limits:{files:100}};if(action==='batch-import'){sent.push(form);attempts++;return attempts===1?{duplicate:true,matches:[{id:'old',name:'anterior.xml'}]}:{id:'new'};}throw Error(action)};await fields['#batch-files'].onchange({target:{files:[{name:'igual.xml'},{name:'proximo.xml'}]}});assert.equal(attempts,choice==='cancel'?2:3);if(choice!=='cancel'){assert.equal(sent[1].fields.duplicateAction,choice);assert.equal(sent[1].fields.replaceId,choice==='replace'?'old':undefined);}assert(!fields['#batch-processing-dialog'].open);}
const grouped=[{id:'sp',model:'63',complete:false,addresses:{issuer:{uf:'SP',city:'3550308',name:'São Paulo'}}},{id:'rs',model:'63',complete:false,addresses:{issuer:{uf:'RS',city:'4314902',name:'Porto Alegre'}}},{id:'done',model:'63',complete:true,addresses:{issuer:{uf:'SP',city:'3550308'}}}];sandbox.api=async()=>({records:grouped,limits:{files:100}});fields['#batch-group-model'].value='63';fields['#batch-group-source'].value='issuer';fields['#batch-group-uf'].value='SP';fields['#batch-group-city'].value='3550308';await vm.runInContext('RtcBatch.load()',sandbox);assert.equal(vm.runInContext("RtcBatch.groupRecords({model:'63',source:'issuer',uf:'SP',city:'3550308'}).length",sandbox),1);grouped[0].complete=true;await vm.runInContext('RtcBatch.load()',sandbox);assert.equal(fields['#batch-group-uf'].value,'SP');assert.equal(fields['#batch-group-city'].value,'3550308');
assert(!fields['#batch-body'].innerHTML.includes('data-batch-select="rs"'));
assert(fields['#batch-body'].innerHTML.includes('data-batch-select="done"'));
assert(fields['#batch-group-calculate'].disabled);
fields['#batch-group-uf'].value='';fields['#batch-group-uf'].onchange();assert(fields['#batch-body'].innerHTML.includes('data-batch-select="rs"'));

fields['#batch-body'].onchange({target:{dataset:{batchSelect:'rs'},checked:true}});assert(fields['#batch-review-selected'].disabled);
fields['#batch-body'].onchange({target:{dataset:{batchSelect:'sp'},checked:true}});assert(!fields['#batch-review-selected'].disabled);
const selectedResult={id:'sp',name:'selecionado.xml',calculation:{document:{operation:{model:'63',number:'123',regime:'regular'},items:[{number:'1',status:'CALCULADO',description:'SOMENTE SELECIONADO',values:{cbs:'1.80',ibs:'0.20',ibsCbs:'2.00'}}]},totals:{complete:true,items:1,cbs:'1.80',ibs:'0.20',ibsCbs:'2.00'}}};
sandbox.api=async(action,data)=>{assert.equal(action,'batch-selected');assert.deepEqual(Array.from(data.ids),['sp']);return {records:[selectedResult]}};await vm.runInContext('RtcBatch.renderSelected()',sandbox);assert(fields['#batch-selected-output'].innerHTML.includes('SOMENTE SELECIONADO'));assert(fields['#batch-selected-output'].innerHTML.includes('Baixar XML original'));assert(!fields['#batch-selected-output'].innerHTML.includes('Memória de cálculo'));assert(fields['#batch-selected-output'].innerHTML.includes('Salvar no histórico'));for(const action of ['edit','duplicate','xml','delete'])assert(fields['#batch-selected-output'].innerHTML.includes('data-selected-action="'+action+'"'));

assert(!fields['#batch-selected-output'].innerHTML.includes('Dados da operação'));
assert(!fields['#batch-selected-output'].innerHTML.includes('data-selected-calculate'));
assert(!fields['#batch-selected-output'].innerHTML.includes('data-selected-edit'));
selectedResult.calculation.document.items.push({number:'2',batchCopy:true});
selectedResult.calculation.totals.complete=false;
await vm.runInContext('RtcBatch.renderSelected()',sandbox);
assert(fields['#batch-selected-output'].innerHTML.includes('data-selected-calculate'));
assert(fields['#batch-selected-output'].innerHTML.includes('data-selected-action="calculate"'));
assert(fields['#batch-selected-output'].innerHTML.includes('data-selected-edit="sp"'));
delete selectedResult.calculation.document.items[1].batchCopy;
selectedResult.generalEdited=true;
await vm.runInContext('RtcBatch.renderSelected()',sandbox);
assert(fields['#batch-selected-output'].innerHTML.includes('data-selected-calculate'));
selectedResult.calculation.document.items.pop();
selectedResult.calculation.totals.complete=true;
await vm.runInContext('RtcBatch.renderSelected()',sandbox);
let pendingWork; sandbox.work=fn=>{pendingWork=fn();return pendingWork};

// Salvar atualiza somente o cartão, sem reconstruir a página e provocar salto.
const statusNode={textContent:''},saveButton={disabled:false,dataset:{selectedSave:'sp'},closest:()=>({querySelector:()=>statusNode})};const beforeSave=fields['#batch-selected-output'].innerHTML;let savedActions=[];
sandbox.api=async(action,data)=>{savedActions.push(action);assert.equal(action,'batch-save');assert.equal(data.id,'sp');return {id:'42'}};
fields['#batch-selected-output'].onclick({target:{closest:()=>saveButton}});await pendingWork;assert.equal(fields['#batch-selected-output'].innerHTML,beforeSave);assert.equal(saveButton.textContent,'Salvo');assert(saveButton.disabled);assert(statusNode.textContent.includes('#42'));assert.deepEqual(savedActions,['batch-save']);
const sortable=[{id:'big',model:'55',number:'12',issuer:'Zeta',recipientName:'B',complete:true,totals:{cbs:'9007199254740993.01',ibs:'2.00',ibsCbs:'5.00'}},{id:'small',model:'55',number:'2',issuer:'Alfa',recipientName:'A',ready:true,complete:false,totals:{cbs:'9007199254740993.001',ibs:'1.00',ibsCbs:'4.00'}},{id:'absent',model:'55',number:'3',issuer:'Meio',recipientName:'C',complete:false}];sandbox.api=async()=>({records:sortable,limits:{files:100}});await vm.runInContext('RtcBatch.load()',sandbox);
const sort=key=>fields['#batch-head'].onclick({target:{closest:()=>({dataset:{batchSort:key}})}});
sort('cbs');let rendered=fields['#batch-body'].innerHTML;assert(rendered.indexOf('data-batch-select="small"')<rendered.indexOf('data-batch-select="big"'));assert(rendered.indexOf('data-batch-select="absent"')>rendered.indexOf('data-batch-select="big"'));sort('cbs');rendered=fields['#batch-body'].innerHTML;assert(rendered.indexOf('data-batch-select="big"')<rendered.indexOf('data-batch-select="small"'));sort('document');rendered=fields['#batch-body'].innerHTML;assert(rendered.indexOf('data-batch-select="small"')<rendered.indexOf('data-batch-select="big"'));sort('issuer');assert(fields['#batch-body'].innerHTML.indexOf('Alfa')<fields['#batch-body'].innerHTML.indexOf('Zeta'));for(const key of ['recipientName','status','ibs','ibsCbs'])sort(key);assert.equal(sortable[0].id,'big');
const groupReady={id:'grupo',name:'a.xml',model:'55',complete:false,addresses:{issuer:{uf:'SP',city:'3550308'}}};
const groupOther={id:'outro',name:'b.xml',model:'65',complete:false,addresses:{issuer:{uf:'SP',city:'3550308'},recipient:{uf:'RS',city:'4314902'}}};
const groupCity={id:'cidade',name:'c.xml',model:'55',complete:false,addresses:{issuer:{uf:'SP',city:'3509502'}}};
sandbox.api=async(action,data)=>{
 if(action==='batch-list')return {records:[groupReady,groupOther,groupCity]};
 if(action==='batch-group-preview'){assert.equal(data.filter.city,'3550308');return {documents:[{id:'grupo',name:'a.xml',items:[],issues:[]}]};}
 if(action==='batch-group-calculate'){assert.equal(data.id,'grupo');groupReady.complete=true;return {complete:true};}
 throw Error(action);
};
fields['#batch-group-model'].value='65';fields['#batch-group-source'].value='issuer';await vm.runInContext('RtcBatch.load()',sandbox);
assert(fields['#batch-group-source'].innerHTML.includes('value="recipient"'));
fields['#batch-group-source'].value='recipient';fields['#batch-group-model'].value='55';fields['#batch-group-model'].onchange();
assert.equal(fields['#batch-group-source'].value,'issuer');assert(!fields['#batch-group-source'].innerHTML.includes('value="recipient"'));
assert(!fields['#batch-body'].innerHTML.includes('data-batch-select="outro"'));
fields['#batch-group-uf'].value='SP';fields['#batch-group-uf'].onchange();
fields['#batch-group-city'].value='3550308';fields['#batch-group-city'].onchange();
assert(!fields['#batch-body'].innerHTML.includes('data-batch-select="cidade"'));
await fields['#batch-group-calculate'].onclick();
assert.equal(sandbox.location.hash,'batchreview');
console.log('OK lote: erro isolado não interrompe fila, segurança HTML, contexto de revisão e scripts em ordem');
})().catch(e=>{console.error(e);process.exitCode=1});
