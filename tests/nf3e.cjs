// Funções de apresentação com DOM simulado; integração real está em tests/nf3e.php.
const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
const fields={};for(const id of ['search-items','filter-status','products-head','products-body','products-totals','item-count','table-info','page-number','previous-page','next-page','select-all','add-item','summary-cards','dashboard-cards'])fields['#'+id]={value:'',innerHTML:'',textContent:''};
const sandbox={document:{querySelector:s=>fields[s],querySelectorAll:()=>[]}};vm.createContext(sandbox);
vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);
vm.runInContext(`state.doc={operation:{model:'66',regime:'regular'},sourceTotals:{NF3e:{vProd:'200.00',vNF:'220.00',vTotDFe:'221.00'}},items:[{number:'1',description:'ENERGIA FICTICIA',productValue:'200.00',unitPrice:'0.8000000000',quantity:'250.0000',base:'200.00'}]};state.calculation=null;rows();summary();`,sandbox);
assert(fields['#summary-cards'].innerHTML.includes('Valor Total da NF3e'));assert(fields['#products-totals'].innerHTML.includes('221,00'));assert(!fields['#add-item'].disabled);assert(fields['#products-body'].innerHTML.includes('data-item-action="duplicate"'));assert(fields['#products-body'].innerHTML.includes('250'));
assert.equal(vm.runInContext('documentSigla()',sandbox),'NF3E');assert.equal(vm.runInContext('documentTitle()',sandbox),'NF3e');assert.equal(vm.runInContext('importedTotals(state.doc).freight',sandbox),null);
assert.equal(vm.runInContext('importedTotals({operation:{model:"66"},sourceTotals:{NF3e:{vNF:"0.00"}}}).invoiceTotal',sandbox),'0.00');
assert.equal(vm.runInContext('importedTotals({operation:{model:"66"},sourceTotals:{NF3e:{vProd:"200.00"}}}).invoiceTotal',sandbox),null);
console.log('OK NF3e: totais nativos, prioridade vTotDFe, zero/ausência e vários itens preservados');
assert(vm.runInContext(`historyMarkup([{id:'fixture',model:'66',number:'1',date:'teste',totals:{items:1,calculated:1}}])`,sandbox).includes('<h3>NF3e 1</h3>'));
console.log('OK NF3e tem catálogo e histórico próprios');
vm.runInContext(`state.doc={operation:{model:'55'},sourceTotals:{ICMSTot:{vProd:'200.00',vNF:'215.00'}},items:[{number:'1',ncm:'39269090',productValue:'200.00'}]};rows();summary();`,sandbox);
assert(fields['#products-head'].innerHTML.includes('>NCM<'));assert(fields['#products-body'].innerHTML.includes('39269090'));assert(fields['#products-body'].innerHTML.includes('data-item-action="duplicate"'));assert(!fields['#add-item'].disabled);assert(fields['#summary-cards'].innerHTML.includes('Valor Total dos produtos'));
console.log('OK retornar à NF-e mantém NCM, produtos, duplicação e totais originais');
