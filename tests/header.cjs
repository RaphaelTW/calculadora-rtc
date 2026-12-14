const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
(async()=>{
const html=fs.readFileSync('index.php','utf8'),header=html.match(/<header class="app-header">([\s\S]*?)<\/header>/)[1];
assert(!header.includes('Reforma Tributária'));assert(!header.includes('appearance-select'));assert(!header.includes('Aparência e acessibilidade'));assert.equal((header.match(/data-appearance-option=/g)||[]).length,3);assert(header.includes('role="group"'));console.log('OK cabeçalho tem título e três botões de tema sem o breadcrumb/select antigos');
const links=[...html.matchAll(/<a href="#([a-z]+)" data-page="[a-z]+">([\s\S]*?)<\/a>/g)].map(match=>({dataset:{page:match[1]},textContent:match[2].replace(/<[^>]+>/g,''),classList:{toggle(_name,value){this.active=value}}}));
assert.equal(links.length,6);const pages=links.map(link=>({id:'page-'+link.dataset.page,hidden:false})),title={textContent:''},loaders=[];
const routing={document:{querySelector:selector=>selector==='#page-title'?title:links.find(link=>selector===`nav a[data-page="${link.dataset.page}"]`),querySelectorAll:selector=>selector==='.page'?pages:links},location:{hash:''}};
vm.createContext(routing);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],routing);
for(const name of ['catalogSetup','history','settings','docs'])routing[name]=async()=>loaders.push(name);
for(const link of links){routing.location.hash='#'+link.dataset.page;await routing.route();assert.equal(title.textContent,link.textContent.trim());assert.equal(links.filter(item=>item.classList.active).length,1);assert.equal(pages.filter(page=>!page.hidden)[0].id,'page-'+link.dataset.page)}
console.log('OK seis rotas mantêm nome completo, tela correta e navegação ativa');
const preferences=new Map([['rtc.appearance','dark']]);
function appearanceContext(){
 const buttons=['light','dark','contrast'].map(value=>({dataset:{appearanceOption:value},attributes:{},events:{},setAttribute(key,value){this.attributes[key]=value},addEventListener(name,listener){this.events[name]=listener}}));
 const report={textContent:''},audit={},busy={hidden:true};
 const context={document:{documentElement:{dataset:{}},body:{},querySelector:()=>null,querySelectorAll:selector=>selector==='[data-appearance-option]'?buttons:[],getElementById:id=>id==='check-accessibility'?audit:id==='accessibility-report'?report:id==='busy'?busy:null,addEventListener(){}},localStorage:{getItem:key=>preferences.get(key)||null,setItem:(key,value)=>preferences.set(key,value)},window:{matchMedia:()=>({matches:false})},axe:{run:async()=>({violations:[],incomplete:[]})},Swal:{fire:async()=>({isConfirmed:true})}};
 vm.createContext(context);for(const file of ['appearance','ui'])vm.runInContext(fs.readFileSync('assets/js/'+file+'.js','utf8'),context);context.RtcUI.initialize();return {context,buttons,report,audit};
}
const first=appearanceContext();assert.equal(first.buttons[1].attributes['aria-pressed'],'true');
for(const theme of ['light','dark','contrast']){first.buttons.find(button=>button.dataset.appearanceOption===theme).events.click();assert.equal(first.context.document.documentElement.dataset.appearance,theme);assert.equal(preferences.get('rtc.appearance'),theme);assert.equal(first.buttons.filter(button=>button.attributes['aria-pressed']==='true').length,1)}
console.log('OK botões aplicam os três temas imediatamente e mantêm apenas um estado pressionado');
const reloaded=appearanceContext();assert.equal(reloaded.buttons[2].attributes['aria-pressed'],'true');assert.equal(reloaded.context.document.documentElement.dataset.bsTheme,'dark');
await reloaded.audit.onclick();assert.equal(JSON.parse(reloaded.report.textContent).theme,'contrast');console.log('OK preferência persiste ao recarregar e relatório axe usa o tema ativo sem depender de select');
const scrollEvents={},scrollOptions={},scrollCalls=[],rootStyle={},main={focus(options){this.focusOptions=options}},topButton={hidden:true};let headerHeight=76,headerObserver,reducedMotion=false;
const scrollContext={document:{documentElement:{style:{setProperty(key,value){rootStyle[key]=value}}},querySelector:selector=>selector==='#back-to-top'?topButton:selector==='.app-header'?{getBoundingClientRect:()=>({height:headerHeight})}:main},window:{scrollY:0,matchMedia:()=>({matches:reducedMotion}),scrollTo(options){scrollCalls.push(options)},addEventListener(name,listener,options){scrollEvents[name]=listener;scrollOptions[name]=options},ResizeObserver:class{constructor(callback){headerObserver=callback}observe(element){assert(element.getBoundingClientRect)}}}};
vm.createContext(scrollContext);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],scrollContext);scrollContext.bindScrollNavigation();
assert(topButton.hidden);assert.equal(rootStyle['--header-height'],'76px');assert.equal(scrollOptions.scroll.passive,true);
scrollContext.window.scrollY=301;scrollEvents.scroll();assert(!topButton.hidden);topButton.onclick();assert.equal(scrollCalls[0].top,0);assert.equal(scrollCalls[0].behavior,'smooth');assert.equal(main.focusOptions.preventScroll,true);
reducedMotion=true;topButton.onclick();assert.equal(scrollCalls[1].behavior,'auto');
scrollContext.window.scrollY=300;scrollEvents.scroll();assert(topButton.hidden);scrollContext.window.scrollY=900;scrollEvents.pageshow();assert(!topButton.hidden);
headerHeight=156.3;headerObserver();assert.equal(rootStyle['--header-height'],'157px');headerHeight=124;scrollContext.window.scrollY=0;scrollEvents.resize();assert.equal(rootStyle['--header-height'],'124px');assert(topButton.hidden);
console.log('OK voltar ao topo acompanha rolagem/restauração, devolve foco e respeita movimento reduzido; altura do cabeçalho acompanha quebras de linha');
})().catch(error=>{console.error(error);process.exitCode=1});
