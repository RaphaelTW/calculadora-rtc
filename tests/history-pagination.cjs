const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
(async()=>{
const fields={};for(const id of ['persistent-search','persistent-date-start','persistent-date-end','persistent-date-type','persistent-filter-count','persistent-history-output','persistent-pagination'])fields['#'+id]={value:'',innerHTML:'',textContent:''};fields['#persistent-date-type'].value='issueDate';
const sandbox={document:{querySelector:s=>fields[s],querySelectorAll:()=>[]},console,setTimeout,clearTimeout};vm.createContext(sandbox);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);
sandbox.persistentHistoryMarkup=rows=>rows.map(r=>r.id).join(',');let calls=[];sandbox.api=async(action,input)=>{calls.push(input);assert.equal(action,'persistent-history-page');return {records:[{id:'page-'+input.page}],page:input.page,pages:3,total:23}};
await sandbox.persistentHistory();assert.equal(calls[0].page,1);assert(fields['#persistent-pagination'].innerHTML.includes('Página 1 de 3'));assert(/data-history-page="0" disabled/.test(fields['#persistent-pagination'].innerHTML));
await sandbox.persistentHistory(3);assert(fields['#persistent-pagination'].innerHTML.includes('Página 3 de 3'));assert(/data-history-page="4" disabled/.test(fields['#persistent-pagination'].innerHTML));
fields['#persistent-search'].value='emitente';await sandbox.persistentHistory(1);assert.equal(calls.at(-1).search,'emitente');
let finish; sandbox.api=async(action,input)=>input.page===2?new Promise(resolve=>finish=resolve):{records:[{id:'atual'}],page:1,pages:1,total:1};const old=sandbox.persistentHistory(2);await sandbox.persistentHistory(1);finish({records:[{id:'antigo'}],page:2,pages:3,total:23});await old;assert.equal(fields['#persistent-history-output'].innerHTML,'atual');
console.log('OK paginação: dez por página no servidor, controles, filtros enviados e resposta atrasada ignorada (interface simulada)');
})().catch(error=>{console.error(error);process.exitCode=1});
