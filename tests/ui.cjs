const vm=require('node:vm'),fs=require('node:fs'),assert=require('node:assert/strict'),crypto=require('node:crypto');
(async()=>{
const busy={hidden:true},workspace={setAttribute(k,v){this[k]=v}},field={setAttribute(k,v){this[k]=v},focus(){this.focused=true}};
let resolvePopup,lastPopup,lastToast;
const sandbox={document:{documentElement:{dataset:{}},body:{},getElementById:id=>id==='busy'?busy:null,querySelector:s=>s==='.workspace'?workspace:null},localStorage:{getItem:()=>null,setItem(){}},window:{matchMedia:()=>({matches:false})},Swal:{fire:options=>{lastPopup=options;return new Promise(resolve=>resolvePopup=resolve)}},toastr:{warning:(...args)=>lastToast=args}};
vm.createContext(sandbox);vm.runInContext(fs.readFileSync('assets/js/appearance.js','utf8'),sandbox);vm.runInContext(fs.readFileSync('assets/js/ui.js','utf8'),sandbox);
for(const theme of ['light','dark','contrast']){assert.equal(sandbox.applyAppearance(theme),theme);assert.equal(sandbox.document.documentElement.dataset.bsTheme,theme==='light'?'light':'dark')}
assert.equal(sandbox.applyAppearance('<script>'),'light');console.log('OK temas válidos e preferência inválida neutralizada');
const ui=sandbox.RtcUI;ui.busy(true);ui.busy(true);ui.busy(false);assert.equal(busy.hidden,false);
const confirmation=ui.confirm('Excluir?');assert.equal(busy.hidden,true);assert.equal(lastPopup.focusCancel,true);resolvePopup({isConfirmed:false});assert.equal(await confirmation,false);assert.equal(busy.hidden,false);ui.busy(false);assert.equal(busy.hidden,true);console.log('OK loader concorrente e confirmação cancelada sem bloquear diálogo');
for(const [result,expected] of [[{isConfirmed:true},'repeat'],[{isDenied:true},'replace'],[{},'cancel']]){const decision=ui.batchDuplicate('<arquivo>.xml','existente.xml',2);assert(lastPopup.showDenyButton&&lastPopup.showCancelButton);assert.equal(lastPopup.html,undefined);assert(lastPopup.text.includes('<arquivo>.xml'));resolvePopup(result);assert.equal(await decision,expected);}console.log('OK duplicidade: três opções e nome do arquivo como texto seguro');
ui.validation('<img src=x>',field);assert.equal(sandbox.toastr.options.escapeHtml,true);assert.equal(lastToast[0],'<img src=x>');assert.equal(field['aria-invalid'],'true');assert.equal(field.focused,true);console.log('OK Toastr escapa mensagem e identifica campo inválido');
const input=ui.prompt('CST',/^\d{3}$/);assert.equal(lastPopup.preConfirm('12'),false);assert.equal(lastPopup.preConfirm('000'),'000');resolvePopup({isConfirmed:true,value:'000'});assert.equal(await input,'000');console.log('OK classificação exige formato antes de confirmar');
for(const asset of JSON.parse(fs.readFileSync('assets/vendor/manifest.json','utf8'))){const bytes=fs.readFileSync('assets/vendor/'+asset.file);assert.equal('sha384-'+crypto.createHash('sha384').update(bytes).digest('base64'),asset.integrity)}console.log('OK hashes de todas as bibliotecas locais');
})().catch(error=>{console.error(error);process.exitCode=1});
