// Integração real opcional. Exige Apache e motor Regular; não executada no GitHub Actions.
const fs=require('node:fs'),vm=require('node:vm'),path=require('node:path'),assert=require('node:assert/strict');
(async()=>{
const base=process.env.RTC_TEST_BASE_URL||'http://localhost/'+encodeURIComponent(path.basename(process.cwd()))+'/';
const init=await fetch(base+'api/index.php?action=init');assert.equal(init.status,200);
const cookie=init.headers.getSetCookie().map(value=>value.split(';')[0]).join('; '),session=await init.json();
const sandbox={document:{querySelector(){},querySelectorAll(){}},console};vm.createContext(sandbox);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);
for(const uf of vm.runInContext('brazilUfs',sandbox)){
 const response=await fetch(base+'api/index.php?action=catalog',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':session.csrf,Cookie:cookie},body:JSON.stringify({regime:'regular',path:'/calculadora/dados-abertos/ufs/municipios',parameters:{siglaUf:uf}})});
 const result=await response.json();assert.equal(response.status,200,result.error);sandbox.catalogRows=result.data;
 const normalized=vm.runInContext('municipalityCatalog(catalogRows)',sandbox),options=vm.runInContext('municipalityOptions(catalogRows)',sandbox);
 assert.equal(options.length,normalized.municipalities.length+1);assert(options.slice(1).every(option=>/^\d{7}$/.test(option[0])));
 if(uf==='SP'){assert(options.some(option=>option[0]==='3550308'));assert(options.some(option=>option[0]==='3539509'));assert(!options.some(option=>option[0]==='353950910'));}
 console.log(`OK REAL ${uf}: ${normalized.municipalities.length} municípios selecionáveis; ${normalized.excluded.length} registro(s) não municipal(is)`);
}
})().catch(error=>{console.error(error);process.exitCode=1});
