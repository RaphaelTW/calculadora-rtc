const fs=require('node:fs'),path=require('node:path'),crypto=require('node:crypto'),assert=require('node:assert/strict'),vm=require('node:vm');
const directory='assets/vendor/icons',manifest=JSON.parse(fs.readFileSync(directory+'/manifest.json','utf8'));
for(const asset of manifest){
 const bytes=fs.readFileSync(directory+'/'+asset.file),svg=bytes.toString('utf8');
 assert.equal(asset.integrity,'sha384-'+crypto.createHash('sha384').update(bytes).digest('base64'));
 assert.match(svg,/<svg\b[^>]*viewBox=/);assert.doesNotMatch(svg,/<(?:script|foreignObject|image|use)\b|\bon\w+\s*=|\b(?:href|src)\s*=/i);
 assert(asset.source.startsWith('https://cdn.jsdelivr.net/npm/'));assert(['Phosphor Icons','Bootstrap Icons'].includes(asset.family));
}
console.log('OK SVGs locais: integridade, origem e ausência de scripts/recursos externos');
const css=fs.readFileSync('assets/css/icons.css','utf8'),html=fs.readFileSync('index.php','utf8');
const cssNames=new Set([...css.matchAll(/\.rtc-icon--([a-z-]+)/g)].map(m=>m[1]));
for(const match of css.matchAll(/url\("([^"\n]+)"\)/g))assert(fs.existsSync(path.resolve('assets/css',match[1])));
for(const match of (html+fs.readFileSync('assets/js/ui.js','utf8')).matchAll(/rtc-icon--([a-z-]+)/g))assert(cssNames.has(match[1]),'Ícone sem CSS: '+match[1]);
console.log('OK ícones estáticos e caminhos CSS resolvem para arquivos locais');
const nav=html.match(/<nav\b[^>]*>([\s\S]*?)<\/nav>/)[1];assert.equal((nav.match(/rtc-icon--/g)||[]).length,8);assert.doesNotMatch(nav,/[▦▤⌕◷⚙≡]/);
assert(nav.match(/data-page="calchistory"[^>]*>.*?rtc-icon--detail/) && nav.match(/data-page="history"[^>]*>.*?rtc-icon--history/));
assert.match(nav,/data-page="manual"[^>]*>.*?rtc-icon--documentation/);
assert.equal((nav.match(/aria-hidden="true"/g)||[]).length,8);
console.log('OK sidebar usa oito ícones decorativos, incluindo o Manual');
const fields={};for(const id of ['search-items','filter-status','products-head','products-body','products-totals','item-count','table-info','page-number','previous-page','next-page','select-all'])fields['#'+id]={value:'',innerHTML:'',textContent:''};
const sandbox={document:{querySelector:s=>fields[s],querySelectorAll:()=>[]},console};vm.createContext(sandbox);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);
vm.runInContext('state.doc={items:[{number:"1",description:"Teste"}]};rows()',sandbox);
const buttons=[...fields['#products-body'].innerHTML.matchAll(/<button\b[^>]*data-item-action="([a-z]+)"[^>]*aria-label="([^"]+)"[^>]*>([\s\S]*?)<\/button>/g)];assert.equal(buttons.length,5);
for(const [,action,label,body] of buttons){assert(label);assert(cssNames.has(action==='xml'?'file-xml':action));assert(body.includes('rtc-icon--'+(action==='xml'?'file-xml':action)));assert(body.includes('aria-hidden="true"'))}
assert.doesNotMatch(fields['#products-body'].innerHTML,/[✎⧉▷≡×]/);
console.log('OK cinco ações da tabela têm ícone resolvido e nome acessível');
