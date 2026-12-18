const vm=require('node:vm'),fs=require('node:fs'),assert=require('node:assert/strict');
const classes=new Set(),elements={},events={},links=[{addEventListener(type,fn){this[type]=fn;}}];
for(const id of ['toggle-menu','sidebar','sidebar-backdrop','close-sidebar'])elements['#'+id]={attributes:{},setAttribute(k,v){this.attributes[k]=v;},focus(){this.focused=true;}};
const media={matches:true,addEventListener(type,fn){this[type]=fn;}};
const sandbox={document:{querySelector:s=>elements[s],querySelectorAll:()=>links,body:{classList:{contains:k=>classes.has(k),remove:k=>classes.delete(k),toggle(k){classes.has(k)?classes.delete(k):classes.add(k);}}}},window:{matchMedia:()=>media,addEventListener:(type,fn)=>events[type]=fn}};
vm.createContext(sandbox);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],sandbox);vm.runInContext('bindSidebar()',sandbox);
const toggle=elements['#toggle-menu'],backdrop=elements['#sidebar-backdrop'];
assert.equal(toggle.attributes['aria-expanded'],'false');
toggle.onclick();assert(classes.has('mobile-menu-open'));assert.equal(backdrop.hidden,false);
backdrop.onclick();assert(!classes.has('mobile-menu-open'));assert.equal(backdrop.hidden,true);assert(toggle.focused);
toggle.onclick();elements['#close-sidebar'].onclick();assert(!classes.has('mobile-menu-open'));
toggle.onclick();links[0].click();assert(!classes.has('mobile-menu-open'));
toggle.onclick();events.keydown({key:'Escape'});assert(!classes.has('mobile-menu-open'));
toggle.onclick();media.matches=false;media.change();assert(!classes.has('mobile-menu-open'));assert.equal(backdrop.hidden,true);
toggle.onclick();assert(classes.has('collapsed'));assert.equal(toggle.attributes['aria-expanded'],'false');
media.matches=true;media.change();toggle.onclick();assert(classes.has('mobile-menu-open'));assert.equal(toggle.attributes['aria-expanded'],'true');
events.hashchange();assert(!classes.has('mobile-menu-open'));
console.log('OK menu mobile: botão fechar, fundo, navegação, Escape e troca de largura; recolhimento desktop preservado.');

const sidebarMarkup=fs.readFileSync('index.php','utf8');
const icons=[...sidebarMarkup.matchAll(/p-sidebar-icon rtc-icon (rtc-icon--[\w-]+)/g)].map(match=>match[1]);
assert(icons.length>1);
assert.equal(new Set(icons).size,icons.length);
console.log('OK cada opção da barra lateral tem um ícone distinto.');

const crypto=require("node:crypto"),pManifest=JSON.parse(fs.readFileSync("assets/vendor/puppertino/manifest.json","utf8"));for(const [name,sha] of Object.entries(pManifest.files))assert.equal(crypto.createHash("sha256").update(fs.readFileSync("assets/vendor/puppertino/"+name)).digest("hex"),sha);assert(fs.readFileSync("index.php","utf8").includes("p-sidebar p-sidebar-touch"));console.log("OK Puppertino 2.0.0 local e integridade conferida");
