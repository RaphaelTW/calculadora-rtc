const fs=require('node:fs'),vm=require('node:vm'),assert=require('node:assert/strict');
(async()=>{
const notice={hidden:true,textContent:''},memory=new Map(),alerts=[];
const ctx={document:{querySelector:s=>s==='#engine-update-notice'?notice:null,querySelectorAll:()=>[]},sessionStorage:{getItem:key=>memory.get(key),setItem:(key,value)=>memory.set(key,value)}};vm.createContext(ctx);vm.runInContext(fs.readFileSync('assets/js/app.js','utf8').split('work(async()=>{const init=await api')[0],ctx);ctx.show=async text=>alerts.push(text);
const local={regular:{version:{versaoApp:'1.7.3-a'}},simples:{version:{versaoApp:'1.0.2-a'}}};
ctx.api=async()=>({engines:{regular:{available:true,version:'1.10.0-b'},simples:{available:true,version:'1.0.2-b'}}});await ctx.checkEngineUpdates(local);assert(!notice.hidden&&notice.textContent.includes('Aguarde')&&alerts.length===1);await ctx.checkEngineUpdates(local);assert.equal(alerts.length,1);
ctx.api=async()=>({engines:{regular:{available:true,version:'1.7.3-a'},simples:{available:true,version:'1.0.2-a'}}});await ctx.checkEngineUpdates(local);assert(notice.hidden);
ctx.api=async()=>({engines:{regular:{available:true,version:'1.7.3-b'},simples:{available:false}}});await ctx.checkEngineUpdates(local);assert(!notice.hidden&&!notice.textContent.includes('Nova versão')&&alerts.length===1);
ctx.api=async()=>{throw Error('Falha simulada')};await ctx.checkEngineUpdates(local);assert(notice.textContent.includes('Não foi possível'));
assert.equal(ctx.engineVersionState('1.10.0-a','1.9.0-a'),'local_ahead');assert.equal(ctx.engineVersionState(null,'1.9.0-a'),'unknown');
console.log('OK aviso de versão, cache da sessão, revisão distinta, recuperação e indisponibilidade (simulados)');
})().catch(error=>{console.error(error);process.exitCode=1});
