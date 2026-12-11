// Node é usado somente para testar funções JavaScript, nunca como servidor.
const vm=require('node:vm'),fs=require('node:fs'),assert=require('node:assert/strict');
const code=fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0];
const sandbox={document:{querySelector(){},querySelectorAll(){}},console};vm.createContext(sandbox);vm.runInContext(code,sandbox);
vm.runInContext(fs.readFileSync('assets/js/revisao.js','utf8'),sandbox);
for(const [expr,expected] of [
 ['decimal("1.234,567890123456")','1234.567890123456'],
 ['money("12345678901234567890.01")','R$ 12.345.678.901.234.567.890,01'],
 ['parseExact(\'{"base":0.1000000000000001}\').base','0.1000000000000001'],
 ['money(null)','—'],
 ['esc("<img src=x onerror=alert(1)>")','&lt;img src=x onerror=alert(1)&gt;']
]){assert.equal(vm.runInContext(expr,sandbox),expected);console.log('OK',expr);}
assert.throws(()=>vm.runInContext('decimal("1,2,3")',sandbox));console.log('OK decimal malformado bloqueado');
vm.runInContext(`globalThis.reviewFixture={operation:{regime:'regular'},issuer:{enderEmit:{UF:'SP',cMun:'3513801',xMun:'Cidade A'}},recipient:{enderDest:{UF:'SP',cMun:'3554102',xMun:'Cidade B'}},items:[{number:'1',cst:'000',cClassTrib:'000001',classificationState:'importada'},{number:'2',cst:'200',cClassTrib:'200035',classificationState:'importada'},{number:'3',cst:'',cClassTrib:'',classificationState:'pendente'}]};`,sandbox);
assert.equal(vm.runInContext('reviewItems(reviewFixture).length',sandbox),3);console.log('OK revisão inclui todos os itens');
assert.equal(vm.runInContext('reviewItems(reviewFixture,"2")[0].cClassTrib',sandbox),'200035');console.log('OK revisão individual preserva classificação diferente');
assert.equal(vm.runInContext('reviewItems(reviewFixture)[2].confirmable',sandbox),false);console.log('OK revisão não confirma código ausente');
assert.equal(vm.runInContext('reviewFixture.items.every(i=>i.classificationState!=="confirmada")',sandbox),true);console.log('OK abrir revisão não confirma classificações automaticamente');
assert.equal(vm.runInContext('reviewAddresses(reviewFixture).length',sandbox),2);console.log('OK endereços do XML ficam disponíveis para escolha explícita');
assert.equal(vm.runInContext('reviewFixture.operation.incidenceMunicipality===undefined',sandbox),true);console.log('OK listar endereços não determina incidência');
assert.equal(vm.runInContext('reviewAddresses({issuer:{enderEmit:{UF:"SP",cMun:"123"}}}).length',sandbox),0);console.log('OK endereço com IBGE incompleto não vira opção');
const reviewFields={'#review-uf':{value:'sp'},'#review-municipality':{value:'3513801'},'#review-incidence-confirmed':{checked:true}};
const reviewChecks=[{dataset:{id:'1'},checked:true},{dataset:{id:'2'},checked:true}];
sandbox.document.querySelector=selector=>reviewFields[selector];sandbox.document.querySelectorAll=()=>reviewChecks;
vm.runInContext('state.doc=JSON.parse(JSON.stringify(reviewFixture));state.calculation={};applyReview();',sandbox);
assert.equal(vm.runInContext('state.doc.items.map(i=>i.cClassTrib).join(",")',sandbox),'000001,200035,');console.log('OK confirmação em lote mantém códigos distintos por item');
assert.equal(vm.runInContext('state.doc.items.map(i=>i.classificationState).join(",")',sandbox),'confirmada,confirmada,pendente');console.log('OK somente classificações conferidas são confirmadas');
assert.equal(vm.runInContext('state.doc.operation.incidenceUf+":"+state.doc.operation.incidenceMunicipality+":"+state.doc.operation.incidenceConfirmed',sandbox),'SP:3513801:true');console.log('OK revisão aplica o local explicitamente escolhido e confirmado');
assert.equal(vm.runInContext('productsTotal({totals:{items:50,complete:true,ibsCbs:"15.00",total:"999.00"}},50).value',sandbox),'15.00');console.log('OK rodapé usa IBS + CBS, separado de IS e outros tributos');
assert.equal(vm.runInContext('productsTotal({totals:{items:50,complete:true,ibsCbs:"15.00"}},50).complete',sandbox),true);console.log('OK total corresponde a todos os 50 itens');
assert.equal(vm.runInContext('productsTotal({partialSelection:true,totals:{items:1,complete:true,ibsCbs:"0.30"}},50).complete',sandbox),false);console.log('OK cálculo individual não vira total definitivo de 50 itens');
assert.equal(vm.runInContext('productsTotal({totals:{items:50,complete:false,ibsCbs:"14.70"}},50).complete',sandbox),false);console.log('OK falha em item sinaliza subtotal parcial');
const tableFields={};for(const id of ['search-items','filter-status','products-head','products-body','products-totals','item-count','table-info','page-number','previous-page','next-page','select-all'])tableFields['#'+id]={value:'',innerHTML:'',textContent:''};
sandbox.document.querySelector=s=>tableFields[s];sandbox.document.querySelectorAll=()=>[];
vm.runInContext('state.doc={items:Array.from({length:50},(_,n)=>({number:String(n+1),description:"Produto "+(n+1)}))};state.calculation={totals:{items:50,complete:true,ibsCbs:"15.00"},document:{items:[]}};state.page=2;rows();',sandbox);
assert(tableFields['#products-totals'].innerHTML.includes('R$ 15,00'));assert(tableFields['#products-body'].innerHTML.includes('Produto 21'));console.log('OK paginação mantém total da operação, sem somar apenas a página');
tableFields['#search-items'].value='Produto 50';vm.runInContext('rows()',sandbox);assert(tableFields['#products-totals'].innerHTML.includes('R$ 15,00'));console.log('OK busca não altera total da operação');
assert(tableFields['#products-head'].innerHTML.includes('fixed-tax-total'));assert(tableFields['#products-head'].innerHTML.includes('fixed-status'));assert(tableFields['#products-body'].innerHTML.includes('fixed-actions'));console.log('OK cabeçalho, células e rodapé possuem colunas fixas');
const savedItems=vm.runInContext('state.doc.items.length',sandbox);let validityChecked=false;
sandbox.document.querySelector=selector=>selector==='#item-form'?{reportValidity(){validityChecked=true;return false}}:undefined;
vm.runInContext('updateItemRequirements=()=>{};saveItem({preventDefault(){}})',sandbox);
assert.equal(validityChecked,true);assert.equal(vm.runInContext('state.doc.items.length',sandbox),savedItems);console.log('OK formulário inválido bloqueia inclusão antes de alterar os itens');
for(const [original,local] of [
 ['2026-12-11T03:00:00-03:00','2026-12-11T03:00:00'],
 ['2026-12-11T23:59:59+05:30','2026-12-11T23:59:59'],
 ['2026-12-11T00:00:00Z','2026-12-11T00:00:00'],
 ['2026-12-11','2026-12-11T00:00:00'],['',''],['data inválida','']
]){
 sandbox.originalDate=original;sandbox.localDate=local;
 assert.equal(vm.runInContext('factDateInputValue(originalDate)',sandbox),local);
 assert.equal(vm.runInContext('factDateFromInput(localDate,originalDate,localDate)',sandbox),original);
}
console.log('OK datetime-local preserva datas importadas, fusos, segundos e datas ausentes até edição');
assert.equal(vm.runInContext('factDateFromInput("2026-12-12T08:15","2026-12-11T23:59:59+05:30","",true)',sandbox),'2026-12-12T08:15:00+05:30');
assert.equal(vm.runInContext('factDateFromInput("2026-12-12T08:15:42","2026-12-11T00:00:00Z","",true)',sandbox),'2026-12-12T08:15:42Z');
assert.equal(vm.runInContext('factDateFromInput("2026-12-12T08:15","","",true)',sandbox),'2026-12-12T08:15:00-03:00');
assert.equal(vm.runInContext('factDateFromInput("","2026-12-11T03:00:00-03:00","2026-12-11T03:00:00",true)',sandbox),'');
console.log('OK edição mantém fuso, completa segundos e permite limpar sem repor a data');
for(const regime of ['regular','simples']){
 sandbox.regime=regime;
 for(const key of ['factDate','regime','incidenceUf','incidenceMunicipality','number','series']){
  sandbox.operationKey=key;
  assert.equal(vm.runInContext('operationRequired(operationKey,regime)',sandbox),['factDate','regime'].includes(key)||(regime==='regular'&&key.startsWith('incidence')));
 }
}
assert.match(vm.runInContext('operationField("factDate","Fato gerador",null,{regime:"regular",factDate:"2026-12-11T03:00:00-03:00"})',sandbox),/type="datetime-local"[^>]+required/);
assert.match(vm.runInContext('operationField("incidenceUf","UF",null,{regime:"regular"})',sandbox),/required-mark/);
assert.doesNotMatch(vm.runInContext('operationField("incidenceUf","UF",null,{regime:"simples"})',sandbox),/required-mark| required/);
console.log('OK asteriscos e required acompanham o regime; data usa datetime-local');
const originalTimestamp='2026-12-11T23:59:59-04:00';
const syncDate={value:'2026-12-11T23:59:59',dataset:{originalFactDate:originalTimestamp,initialValue:'2026-12-11T23:59:59'}};
const syncFields={'#op-factDate':syncDate,'#incidence-confirmed':{checked:false},'#operation-extra':{value:'{}'},'#issuer-json':{value:'{}'},'#recipient-json':{value:'{}'}};
sandbox.document.querySelector=s=>syncFields[s];
vm.runInContext('state.doc={operation:{regime:"regular",factDate:"2026-12-11T23:59:59-04:00"}};sync()',sandbox);
assert.equal(vm.runInContext('state.doc.operation.factDate',sandbox),originalTimestamp);
syncDate.value='2026-12-12T08:30';syncDate.dataset.edited='true';vm.runInContext('sync()',sandbox);
assert.equal(vm.runInContext('state.doc.operation.factDate',sandbox),'2026-12-12T08:30:00-04:00');
syncDate.value='';vm.runInContext('sync()',sandbox);assert.equal(vm.runInContext('state.doc.operation.factDate',sandbox),'');
console.log('OK sincronização mantém data intacta, converte edição com fuso e não repõe data apagada');
