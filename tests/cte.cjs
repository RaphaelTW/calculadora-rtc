// Funções de apresentação com DOM simulado; integração real está em tests/nfse.php.
const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const fields={};for(const id of ['search-items','filter-status','products-head','products-body','products-totals','item-count','table-info','page-number','previous-page','next-page','select-all','add-item','summary-cards','dashboard-cards'])fields['#'+id]={value:'',innerHTML:'',textContent:''};
const sandbox={document:{querySelector:s=>fields[s],querySelectorAll:()=>[]}};vm.createContext(sandbox);
vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);
vm.runInContext(`state.doc={operation:{model:'57',regime:'regular'},sourceTotals:{CTe:{vPrest:{vTPrest:'107.59',vRec:'100.00'},vTotDFe:'107.59'}},items:[{number:'1',description:'Prestação fictícia',base:'94.68',productValue:'107.59'}]};state.calculation=null;rows();summary();`,sandbox);
assert(fields['#summary-cards'].innerHTML.includes('Valor Total da prestação'));assert(fields['#summary-cards'].innerHTML.includes('Valor Total do CT-e'));assert(fields['#products-totals'].innerHTML.includes('107,59'));assert(!fields['#products-totals'].innerHTML.includes('100,00'));assert(fields['#add-item'].disabled);assert(/data-item-action="duplicate"[^>]*disabled/.test(fields['#products-body'].innerHTML));
assert.equal(vm.runInContext('importedTotals(state.doc).freight',sandbox),null);assert.equal(vm.runInContext('importedTotals(state.doc).discount',sandbox),null);
console.log('OK CT-e: prestação, total original, recebido separado, agregação única e ausência preservada');
assert.equal(vm.runInContext('documentSigla()',sandbox),'CTE');assert.equal(vm.runInContext('documentTitle()',sandbox),'CT-e');
assert(vm.runInContext(`historyMarkup([{id:'fixture',model:'57',number:'123',date:'teste',totals:{items:1,calculated:1}}])`,sandbox).includes('<h3>CT-e 123</h3>'));
console.log('OK CT-e tem sigla do catálogo e histórico próprios');
vm.runInContext(`state.doc={operation:{model:'55'},sourceTotals:{ICMSTot:{vProd:'200.00',vNF:'215.00'}},items:[{number:'1',ncm:'39269090',productValue:'200.00'}]};rows();summary();`,sandbox);
assert(fields['#products-head'].innerHTML.includes('>NCM<'));assert(fields['#products-body'].innerHTML.includes('39269090'));assert(fields['#products-body'].innerHTML.includes('data-item-action="duplicate"'));assert(!fields['#add-item'].disabled);assert(fields['#summary-cards'].innerHTML.includes('Valor Total dos produtos'));
console.log('OK retornar à NF-e mantém NCM, produtos, duplicação e totais originais');

vm.runInContext(`state.doc={operation:{model:'97',regime:'regular'},sourceTotals:{CTeSimplificado:{total:{vTPrest:'350.00',vTRec:'200.00',vTotDFe:'353.00'}}},items:[{number:'1',description:'SAO PAULO → CAMPINAS',base:'100.00',productValue:'120.00'},{number:'2',description:'SAO PAULO → SANTOS',base:'200.00',productValue:'230.00'}]};state.calculation=null;rows();summary();`,sandbox);
assert.equal(vm.runInContext('documentSigla()',sandbox),'CTESIMPLIFICADO');assert.equal(vm.runInContext('documentTitle()',sandbox),'CT-e Simplificado');
assert.equal(fields['#item-count'].textContent,'2 prestações na operação');assert(fields['#products-body'].innerHTML.includes('CAMPINAS'));assert(fields['#products-body'].innerHTML.includes('SANTOS'));assert(fields['#products-totals'].innerHTML.includes('353,00'));assert(fields['#summary-cards'].innerHTML.includes('350,00'));assert(!fields['#products-totals'].innerHTML.includes('200,00'));assert(fields['#add-item'].disabled);
assert(vm.runInContext(`historyMarkup([{id:'fixture',model:'97',number:'123',date:'teste',totals:{items:2,calculated:0}}])`,sandbox).includes('<h3>CT-e Simplificado 123</h3>'));
console.log('OK CT-e Simplificado: duas prestações, sigla própria, nomes, histórico e total original independente do recebido');
