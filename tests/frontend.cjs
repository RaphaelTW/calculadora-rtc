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
