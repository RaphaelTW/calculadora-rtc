// Node é usado somente para testar funções JavaScript, nunca como servidor.
const vm=require('node:vm'),fs=require('node:fs'),assert=require('node:assert/strict');
const code=fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0];
const sandbox={document:{querySelector(){},querySelectorAll(){}},console};vm.createContext(sandbox);vm.runInContext(code,sandbox);
vm.runInContext(fs.readFileSync('assets/js/revisao.js','utf8'),sandbox);
const longDescription='A'.repeat(43)+'a\u0301'+' <produto> & restante';
const descriptionMarkup=sandbox.descriptionCell(longDescription);
assert(descriptionMarkup.includes('A'.repeat(43)+'a\u0301…</button>'));
assert(descriptionMarkup.includes('title="'+ 'A'.repeat(43)+'a\u0301 &lt;produto&gt; &amp; restante"'));
assert(!sandbox.descriptionCell('A'.repeat(44)).includes('…'));
assert(!sandbox.descriptionCell('', 'Sem descrição').includes('button'));
const descriptionCopies=[];
sandbox.navigator={clipboard:{writeText:async value=>{descriptionCopies.push(value);}}};
sandbox.RtcUI={success:()=>{}};
sandbox.copyDescription({target:{closest:()=>({title:longDescription})}}).then(()=>{
 assert.deepEqual(descriptionCopies,[longDescription]);
 console.log('OK descrição mostra 44 caracteres, preserva acento e copia o texto completo');
}).catch(error=>{console.error(error);process.exitCode=1;});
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
vm.runInContext(`{
 const cte={operation:{model:'57',destinationAddress:{UF:'SP',cMun:'3548500'}},issuer:reviewFixture.issuer,recipient:reviewFixture.recipient};
 const source={},uf={value:'SP',onchange(){}},city={value:'3509502',onchange(){}},confirmed={checked:true};
 const originalLoad=loadIncidenceMunicipalities;
 loadIncidenceMunicipalities=()=>{};
 bindReviewAddressSource(source,cte,uf,city,confirmed);
 if(source.value!=='manual'||city.value!=='3509502'||!confirmed.checked)throw Error('Abrir revisão deve preservar os campos');
 if(!source.innerHTML.includes('Destinatário')||source.innerHTML.includes('tomador'))throw Error('Rótulos do endereço');
 source.value='recipient';source.onchange();
 if(city.value!=='3548500'||confirmed.checked)throw Error('Deve copiar o destinatário e pedir confirmação');
 source.value='issuer';source.onchange();
 if(city.value!=='3513801')throw Error('Deve copiar o emitente');
 source.value='manual';source.onchange();city.value='3509502';city.onchange();
 if(source.value!=='manual'||city.value!=='3509502')throw Error('A seleção manual deve permanecer disponível');
 loadIncidenceMunicipalities=originalLoad;
}`,sandbox);console.log('OK conferência alterna Emitente, Destinatário e Manual sem substituir endereço por tomador');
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
tableFields['#search-items'].value='';vm.runInContext(`state.doc={operation:{model:'55'},issuer:{CNPJ:'12345678000195',xNome:'EMITENTE <TESTE>'},items:[{number:'1',description:'Item A'},{number:'2',description:'Item B'}]};state.calculation=null;state.page=1;rows()`,sandbox);
assert(tableFields['#products-head'].innerHTML.includes('CNPJ do emitente'));assert(tableFields['#products-head'].innerHTML.includes('Nome do emitente'));
assert.equal((tableFields['#products-body'].innerHTML.match(/12\.345\.678\/0001-95/g)||[]).length,4);assert(tableFields['#products-body'].innerHTML.includes('EMITENTE &lt;TESTE&gt;'));assert.equal(vm.runInContext('state.doc.issuer.CNPJ',sandbox),'12345678000195');
for(const model of ['55','57','66','91']){sandbox.issuerModel=model;vm.runInContext('state.doc.operation.model=issuerModel;rows()',sandbox);assert(tableFields['#products-body'].innerHTML.includes('12.345.678/0001-95'));assert(tableFields['#products-body'].innerHTML.includes('EMITENTE &lt;TESTE&gt;'));}
vm.runInContext(`state.doc.issuer={CNPJ:'AB123456000195',xNome:'Companhia'};rows()`,sandbox);assert(tableFields['#products-body'].innerHTML.includes('AB.123.456/0001-95'));
vm.runInContext(`state.doc.issuer={CPF:'12345678901'};rows()`,sandbox);assert(!tableFields['#products-body'].innerHTML.includes('12345678901'));assert(tableFields['#products-body'].innerHTML.includes('>—</td>'));
console.log('OK CNPJ e nome do emitente nas linhas dos quatro modelos, com escaping, formato numérico/alfanumérico e ausência preservada');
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
const summaryFields={'#dashboard-cards':{innerHTML:''},'#summary-cards':{innerHTML:''}};
sandbox.document.querySelector=selector=>summaryFields[selector];
vm.runInContext('state.doc={items:[{number:"1"},{number:"2"}],sourceTotals:{ICMSTot:{vProd:"249.90",vNF:"254.90"}}};state.calculation=null;summary()',sandbox);
assert(summaryFields['#summary-cards'].innerHTML.includes('Valor Total dos produtos'));assert(summaryFields['#summary-cards'].innerHTML.includes('R$ 249,90'));assert(summaryFields['#summary-cards'].innerHTML.includes('Valor Total da Nota'));assert(summaryFields['#summary-cards'].innerHTML.includes('R$ 254,90'));
console.log('OK totais comerciais importados aparecem antes do cálculo sem confundir produtos com nota');
vm.runInContext('state.doc.sourceTotals.vNFTot="257.45";summary()',sandbox);
assert(summaryFields['#summary-cards'].innerHTML.includes('R$ 257,45'));assert(summaryFields['#summary-cards'].innerHTML.includes('vNFTot'));assert(!summaryFields['#summary-cards'].innerHTML.includes('R$ 254,90'));
vm.runInContext('state.calculation={totals:{items:2,calculated:2,productValue:"249.90",ibsCbs:"2.55",total:"2.55",complete:true}};summary()',sandbox);assert(summaryFields['#summary-cards'].innerHTML.includes('R$ 257,45'));assert(summaryFields['#summary-cards'].innerHTML.includes('não recalculado'));
console.log('OK vNFTot tem precedência quando informado e cálculo tributário não altera o total original da nota');
assert.equal(vm.runInContext('importedTotals({sourceTotals:{ICMSTot:{vProd:"0.00",vNF:"0.00"}}}).invoiceTotal',sandbox),'0.00');
assert.equal(vm.runInContext('importedTotals({sourceTotals:{ICMSTot:{vNF:"12345678901234567890.01"}}}).invoiceTotal',sandbox),'12345678901234567890.01');
for(const source of ['{}','{sourceTotals:{}}','{sourceTotals:{ICMSTot:{vNF:["12.00","13.00"]}}}','{sourceTotals:{vNFTot:"inválido",ICMSTot:{vNF:"12.00"}}}'])assert.equal(vm.runInContext('importedTotals('+source+').invoiceTotal',sandbox),null);
vm.runInContext('state.doc={items:[{number:"1"}],sourceTotals:{}};state.calculation=null;summary()',sandbox);assert(summaryFields['#summary-cards'].innerHTML.includes('Não informado'));assert(!summaryFields['#summary-cards'].innerHTML.includes('R$ 0,00'));
console.log('OK totais preservam zero e precisão decimal; ausência, duplicidade ou valor inválido não viram zero nem fórmula presumida');
sandbox.document.querySelector=selector=>tableFields[selector];sandbox.document.querySelectorAll=()=>[];tableFields['#search-items'].value='';
vm.runInContext('state.doc={items:Array.from({length:50},(_,n)=>({number:String(n+1),description:"Produto "+(n+1),productValue:"10.00"})),sourceTotals:{ICMSTot:{vNF:"500.00"},vNFTot:"515.00"}};state.calculation={totals:{items:50,complete:true,ibsCbs:"15.00"},document:{items:[]}};state.page=2;rows()',sandbox);
const head=tableFields['#products-head'].innerHTML,firstRow=tableFields['#products-body'].innerHTML.match(/<tr>([\s\S]*?)<\/tr>/)[1];
assert(!head.includes('Valor Total da Nota'));assert(!head.includes('data-sort="invoiceTotal"'));assert(!firstRow.includes('R$ 515,00'));assert.equal((firstRow.match(/<td\b/g)||[]).length,26);
const headerCells=[...head.matchAll(/<th\b([^>]*)>/g)],footerCells=[...tableFields['#products-totals'].innerHTML.matchAll(/<(?:td|th)\b([^>]*)>([\s\S]*?)<\/(?:td|th)>/g)];let footerWidth=0;
for(const cell of footerCells){if(cell[2].includes('Valor Total da Nota'))assert.equal(footerWidth,headerCells.findIndex(entry=>entry[1].includes('data-sort="productValue"')));if(cell[1].includes('fixed-tax-total'))assert.equal(footerWidth,headerCells.findIndex(entry=>entry[1].includes('data-sort="ibsCbs"')));footerWidth+=Number(cell[1].match(/colspan="(\d+)"/)?.[1]||1)}assert.equal(footerWidth,headerCells.length);assert.equal(footerWidth,26);
assert(tableFields['#products-totals'].innerHTML.includes('R$ 515,00'));assert(tableFields['#products-totals'].innerHTML.includes('R$ 15,00'));assert(!tableFields['#products-totals'].innerHTML.includes('R$ 25.750,00'));
tableFields['#search-items'].value='Produto 50';vm.runInContext('rows()',sandbox);assert(tableFields['#products-totals'].innerHTML.includes('R$ 515,00'));assert(!tableFields['#products-body'].innerHTML.includes('R$ 515,00'));tableFields['#search-items'].value='sem correspondência';vm.runInContext('rows()',sandbox);assert(tableFields['#products-body'].innerHTML.includes('colspan="26"'));assert(tableFields['#products-totals'].innerHTML.includes('R$ 515,00'));
console.log('OK nota sem coluna própria; rodapé alinhado a Produto e IBS + CBS, sem alterar totais com 50 itens, busca, paginação ou estado vazio');
for(const [input,expected] of [['2.0000','2'],['2.5000','2,5'],['0.0000','0'],['0.0010','0,001'],['12345.6000','12.345,6'],['9007199254740993.1234567890123450','9.007.199.254.740.993,123456789012345'],['','—'],[null,'—']]){sandbox.quantityInput=input;assert.equal(vm.runInContext('formatQuantity(quantityInput)',sandbox),expected)}
tableFields['#search-items'].value='';vm.runInContext('state.doc.items[0].quantity="2.0000";state.page=1;rows()',sandbox);const quantityRow=tableFields['#products-body'].innerHTML.match(/<tr>([\s\S]*?)<\/tr>/)[1];assert.equal([...quantityRow.matchAll(/<td\b[^>]*>([\s\S]*?)<\/td>/g)][10][1],'2');assert.equal(vm.runInContext('state.doc.items[0].quantity',sandbox),'2.0000');
console.log('OK quantidade remove só zeros decimais finais, preserva frações/precisão e mantém o valor original do documento');
sandbox.document.querySelector=selector=>summaryFields[selector];
vm.runInContext('state.doc={items:[{number:"1"}],sourceTotals:{ICMSTot:{vProd:"100.00",vNF:"105.00",vFrete:"12.00",vDesc:"7.00"}}};state.calculation=null;summary()',sandbox);
const renderedCards=()=>[...summaryFields['#summary-cards'].innerHTML.matchAll(/<span class="label">([^<]+)<\/span><span class="value">([^<]+)<\/span>/g)].map(match=>({label:match[1],value:match[2]}));
assert.deepEqual(renderedCards().map(entry=>entry.label),['Valor Total dos produtos','Valor Total da Nota','Frete','Descontos']);assert.equal(renderedCards()[2].value,'R$ 12,00');assert.equal(renderedCards()[3].value,'R$ 7,00');
vm.runInContext('state.calculation={totals:{items:1,calculated:1,productValue:"100.00",freight:null,discount:null,complete:true}};summary()',sandbox);assert.equal(renderedCards().length,12);assert.deepEqual(renderedCards().slice(0,4).map(entry=>entry.label),['Valor Total dos produtos','Valor Total da Nota','Frete','Descontos']);assert.equal(renderedCards()[2].value,'R$ 12,00');assert.equal(renderedCards()[3].value,'R$ 7,00');
vm.runInContext('state.calculation.totals.freight="0.00";state.calculation.totals.discount="0.00";summary()',sandbox);assert.equal(renderedCards()[2].value,'R$ 0,00');assert.equal(renderedCards()[3].value,'R$ 0,00');
vm.runInContext('state.doc.sourceTotals={};state.calculation=null;summary()',sandbox);assert.equal(renderedCards()[2].value,'—');assert.equal(renderedCards()[3].value,'—');
console.log('OK produtos e nota ficam juntos; frete e descontos separados completam 12 cards e preservam zero/ausência e totais importados');
// Totais por tributo permanecem alinhados e independentes da busca/página.
sandbox.document.querySelector=selector=>tableFields[selector];sandbox.document.querySelectorAll=()=>[];tableFields['#search-items'].value='';
vm.runInContext(`state.doc={operation:{model:'57'},issuer:{xNome:'EMPRESA COM NOME COMPLETO'},recipient:{xNome:'TOMADOR FICTICIO'},sourceTotals:{CTe:{vPrest:{vTPrest:'500.00'}}},items:Array.from({length:50},(_,n)=>({number:String(n+1)}))};state.calculation={document:{items:[]},totals:{items:50,complete:true,cbs:'12.34',ibs:'5.67',ibsCbs:'18.01'}};state.page=2;rows()`,sandbox);
const allFooter=tableFields['#products-totals'].innerHTML;
let position=0;const headers=[...tableFields['#products-head'].innerHTML.matchAll(/<th\b([^>]*)>/g)];
for(const cell of allFooter.matchAll(/<(?:td|th)\b([^>]*)>([\s\S]*?)<\/(?:td|th)>/g)){const key=cell[1].match(/data-total="([^"]+)"/)?.[1];if(key)assert(headers[position][1].includes('data-sort="'+key+'"'));position+=Number(cell[1].match(/colspan="(\d+)"/)?.[1]||1);}
assert(allFooter.includes('R$ 12,34')&&allFooter.includes('R$ 5,67'));assert(tableFields['#products-body'].innerHTML.includes('class="party-name-text">EMPRESA COM NOME COMPLETO</span>'));assert(tableFields['#products-body'].innerHTML.includes('title="EMPRESA COM NOME COMPLETO"'));assert(tableFields['#products-body'].innerHTML.includes('TOMADOR FICTICIO'));assert(tableFields['#products-head'].innerHTML.indexOf('Nome do tomador')>tableFields['#products-head'].innerHTML.indexOf('Nome do emitente'));
tableFields['#search-items'].value='sem correspondência';vm.runInContext('rows()',sandbox);assert.equal(tableFields['#products-totals'].innerHTML,allFooter);
vm.runInContext(`state.calculation.totals.cbs='0.00';state.calculation.totals.ibs=null;rows()`,sandbox);assert(tableFields['#products-totals'].innerHTML.includes('data-total="cbs" aria-label="Total CBS"><strong>R$ 0,00'));assert(tableFields['#products-totals'].innerHTML.includes('data-total="ibs" aria-label="Total IBS"><strong>—'));
console.log('OK CBS e IBS alinhados, busca/paginação preservam totais; emitente abreviado e tomador');

vm.runInContext(`state.doc.recipient={CNPJ:'AB123456000195',xNome:'TOMADOR FICTICIO'};`,sandbox);tableFields['#search-items'].value='';vm.runInContext('rows()',sandbox);
assert(tableFields['#products-head'].innerHTML.indexOf('CNPJ do tomador')<tableFields['#products-head'].innerHTML.indexOf('Nome do tomador'));assert(tableFields['#products-body'].innerHTML.includes('AB.123.456/0001-95'));
vm.runInContext(`state.doc.recipient={CPF:'12345678901'};rows()`,sandbox);assert(!tableFields['#products-body'].innerHTML.includes('12345678901'));assert.equal(vm.runInContext('recipientCnpj(state.doc)',sandbox),'—');
console.log('OK CNPJ do tomador antes do nome, formato alfanumérico e CPF não convertido');

assert(!tableFields['#products-totals'].innerHTML.replace(/<[^>]*>/g,'').includes('Total'));
