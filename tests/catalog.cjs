// DOM e respostas simulados; integração real opcional com RTC_TEST_CATALOG_REAL=1.
const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict'),path=require('node:path');
(async()=>{
const contracts=Object.fromEntries(['regular','simples'].map(regime=>[regime,JSON.parse(fs.readFileSync('docs/openapi/local-'+regime+'.json','utf8'))]));
const fields={'#catalog-regime':{value:'regular'},'#catalog-path':{value:'',markup:''},'#catalog-parameters':{markup:''},'#catalog-output':{innerHTML:''},'#catalog-search':{value:''}},requests=[],notices=[];
Object.defineProperty(fields['#catalog-path'],'innerHTML',{get(){return this.markup},set(value){this.markup=value;this.value=value.match(/<option value="([^"]+)"/)?.[1]||''}});
Object.defineProperty(fields['#catalog-parameters'],'innerHTML',{get(){return this.markup},set(value){
 this.markup=value;for(const key of Object.keys(fields))if(key.startsWith('#cat-'))delete fields[key];
 for(const match of value.matchAll(/<input\b([^>]*)>/g)){const attributes=Object.fromEntries([...match[1].matchAll(/([\w-]+)="([^"]*)"/g)].map(entry=>[entry[1],entry[2]]));fields['#'+attributes.id]={value:attributes.value||'',required:/\srequired(?:\s|$)/.test(match[1]),reportValidity(){return !this.required||this.value!==''}};}
}});
const context={document:{querySelector:selector=>fields[selector],querySelectorAll:()=>[]},RtcUI:{validation:(message,field)=>notices.push({message,field})}};vm.createContext(context);
vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],context);context.contractFixtures=contracts;
vm.runInContext('state.contracts=contractFixtures;state.doc={operation:{regime:"regular",factDate:"2026-12-11T23:59:59-04:00"},items:[]};state.calculation={fingerprint:"preservado"}',context);
const original=vm.runInContext('JSON.stringify([state.doc,state.calculation])',context);
const mockResponse=body=>({data:[],engine:{versaoApp:'SIMULADO',versaoDb:'SIMULADO'},retrievedAt:'teste',parameters:body.parameters,cached:!body.refresh});
context.api=async(action,body)=>{assert.equal(action,'catalog');requests.push(body);return mockResponse(body)};
for(const [display,iso] of [['14-12-2026','2026-12-14'],['29-02-2024','2024-02-29'],['29-02-2000','2000-02-29'],['01-01-0001','0001-01-01']]){assert.equal(context.catalogDateToIso(display),iso);assert.equal(context.catalogDateToInput(iso+'T23:00:00+05:30'),display)}
for(const invalid of ['31-04-2026','29-02-2026','29-02-1900','00-12-2026','14-13-2026','01-01-0000','2026-12-14','14/12/2026','now',''])assert.throws(()=>context.catalogDateToIso(invalid));
assert.equal(context.catalogDateToInput(''),'');console.log('OK datas brasileiras, calendário/bissextos e conversão ISO sem fuso presumido');
let dateFields=0;
for(const [regime,contract] of Object.entries(contracts)){
 fields['#catalog-regime'].value=regime;await context.catalogSetup();
 for(const [route,methods] of Object.entries(contract.paths)){
  if(!methods.get||!(route.startsWith('/calculadora/dados-abertos/')||route.startsWith('/calculadora/simples-nacional/atividades')))continue;
  fields['#catalog-path'].value=route;context.catalogParams();
  for(const parameter of methods.get.parameters||[])if(['query','path'].includes(parameter.in)&&parameter.schema?.format==='date'){
   const input=fields['#cat-'+parameter.name];assert.equal(input.value,'11-12-2026');assert.equal(input.placeholder,'dd-mm-yyyy');assert.equal(input.inputMode,'numeric');assert.equal(input.maxLength,10);assert.equal(input.required,!!parameter.required);dateFields++;
  }
 }
}
assert(dateFields>2);console.log('OK '+dateFields+' campos de data dos contratos Regular/Simples exibem dd-mm-yyyy e respeitam obrigatoriedade');
fields['#catalog-regime'].value='regular';fields['#catalog-path'].value='/calculadora/dados-abertos/situacoes-tributarias/cbs-ibs';context.catalogParams();await context.catalogQuery();
assert.equal(requests.at(-1).regime,'regular');assert.equal(requests.at(-1).parameters.data,'2026-12-11');assert.equal(requests.at(-1).parameters.siglaDfe,'NFE');assert.equal(requests.at(-1).refresh,false);
fields['#cat-data'].value='29-02-2024';await context.catalogQuery(true);assert.equal(requests.at(-1).parameters.data,'2024-02-29');assert.equal(requests.at(-1).refresh,true);
const validCount=requests.length;fields['#cat-data'].value='31-02-2026';await context.catalogQuery();assert.equal(requests.length,validCount);assert.equal(notices.at(-1).field,fields['#cat-data']);fields['#cat-data'].value='';await context.catalogQuery();assert.equal(requests.length,validCount);
fields['#catalog-path'].value='/calculadora/dados-abertos/dfe/grupos';context.catalogParams();fields['#cat-data'].value='';await context.catalogQuery();assert(!Object.hasOwn(requests.at(-1).parameters,'data'));
console.log('OK consultas enviam ISO, atualizam cache explicitamente e bloqueiam data inválida/obrigatória sem presumir opcional');
fields['#catalog-regime'].value='simples';await context.catalogSetup();fields['#catalog-path'].value='/calculadora/simples-nacional/atividades';context.catalogParams();assert.equal(fields['#catalog-output'].innerHTML,'');await context.catalogQuery();assert.equal(requests.at(-1).regime,'simples');assert.equal(requests.at(-1).parameters.data,'2026-12-11');assert.equal(vm.runInContext('JSON.stringify([state.doc,state.calculation])',context),original);
console.log('OK troca da API muda só o catálogo, limpa resultado anterior e preserva documento/regime/cálculo');
fields['#catalog-regime'].value='regular';fields['#catalog-path'].value='/calculadora/dados-abertos/situacoes-tributarias/cbs-ibs';context.catalogParams();let resolveOld;context.api=(_action,body)=>new Promise(resolve=>resolveOld=()=>resolve(mockResponse(body)));const pending=context.catalogQuery();fields['#catalog-regime'].value='simples';await context.catalogSetup();resolveOld();await pending;assert.equal(vm.runInContext('state.catalog',context),null);assert.equal(fields['#catalog-output'].innerHTML,'');
console.log('OK resposta atrasada de outra API/consulta não substitui a tela atual');
if(process.env.RTC_TEST_CATALOG_REAL==='1'){
 const base=process.env.RTC_TEST_BASE_URL||'http://localhost/'+encodeURIComponent(path.basename(process.cwd()))+'/';
 const init=await fetch(base+'api/index.php?action=init');assert.equal(init.status,200);const session=await init.json(),cookie=init.headers.getSetCookie().map(value=>value.split(';')[0]).join('; ');
 context.api=async(action,body)=>{const response=await fetch(base+'api/index.php?action='+action,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':session.csrf,Cookie:cookie},body:JSON.stringify(body)});const result=await response.json();assert.equal(response.status,200,result.error);assert.equal(result.parameters.data,'2026-12-11');return result};
 for(const [regime,route] of [['regular','/calculadora/dados-abertos/situacoes-tributarias/cbs-ibs'],['simples','/calculadora/simples-nacional/atividades']]){fields['#catalog-regime'].value=regime;fields['#catalog-path'].value=route;context.catalogParams();await context.catalogQuery(true);assert(vm.runInContext('state.catalog.engine.versaoApp',context));console.log('OK REAL '+regime+': data brasileira convertida e aceita pelo motor via Apache');}
}
})().catch(error=>{console.error(error);process.exitCode=1});
