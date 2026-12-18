'use strict';
globalThis.RtcUI=(()=>{
 let pending=0,interactions=0;
 function updateBusy(){
  const busy=document.getElementById('busy');if(!busy)return;
  const target=dialogTarget();if(busy.parentElement&&busy.parentElement!==target)target.appendChild(busy);
  busy.hidden=pending===0||interactions>0;
  document.querySelector('.workspace')?.setAttribute('aria-busy',String(pending>0&&interactions===0));
 }
 function busy(active){pending=Math.max(0,pending+(active?1:-1));updateBusy();}
 function dialogTarget(){return document.querySelector('dialog[open]')||document.body;}
 async function popup(options){
  interactions++;updateBusy();
  try{return await Swal.fire({target:dialogTarget(),confirmButtonText:'Entendi',cancelButtonText:'Cancelar',buttonsStyling:false,customClass:{popup:'rtc-alert',confirmButton:'button primary',cancelButton:'button secondary'},keydownListenerCapture:true,stopKeydownPropagation:true,...options});}
  finally{interactions--;updateBusy();}
 }
 function validation(message,field=null){
  toastr.options={closeButton:true,closeHtml:'<button type="button" aria-label="Fechar aviso"><span class="rtc-icon rtc-icon--close" aria-hidden="true"></span></button>',progressBar:true,timeOut:9000,extendedTimeOut:3000,preventDuplicates:true,escapeHtml:true,positionClass:'toast-top-right',showDuration:150,hideDuration:150};
  toastr.warning(String(message),'Confira os campos');
  const container=document.getElementById('toast-container');
  if(container)dialogTarget().appendChild(container);
  if(field){field.setAttribute('aria-invalid','true');field.focus();}
 }
 async function alert(message,error=false){return popup({icon:error?'error':'success',title:error?'Não foi possível concluir':'Tudo certo',text:String(message)});}
 function success(message){
  toastr.options={escapeHtml:true,positionClass:'toast-top-right',timeOut:2500,preventDuplicates:true};
  toastr.success(String(message));
  const container=document.getElementById('toast-container');
  if(container)dialogTarget().appendChild(container);
 }
 async function confirm(message){return (await popup({icon:'question',title:'Confirmar ação',text:String(message),showCancelButton:true,confirmButtonText:'Sim, continuar',focusCancel:true})).isConfirmed;}
 async function batchDuplicate(name,existing,count){
  const result=await popup({icon:'question',title:'Este XML já está no lote',text:String(name)+' já está aqui. Deseja adicionar novamente, substituir ou cancelar apenas este arquivo? Substituir troca '+String(existing)+(count>1?' (a ocorrência mais recente entre '+count+' iguais)':'')+' e descarta sua conferência e cálculo no lote. O histórico salvo é preservado.',showDenyButton:true,showCancelButton:true,confirmButtonText:'Adicionar novamente',denyButtonText:'Substituir',cancelButtonText:'Cancelar este XML',customClass:{popup:'rtc-alert',confirmButton:'button primary',denyButton:'button secondary',cancelButton:'button secondary'},focusCancel:true,allowOutsideClick:false});
  return result.isConfirmed?'repeat':result.isDenied?'replace':'cancel';
 }
 async function prompt(title,pattern){
  const result=await popup({title,input:'text',showCancelButton:true,confirmButtonText:'Continuar',inputAttributes:{autocomplete:'off'},preConfirm:value=>{
   const text=String(value||'').trim();
   if(!text||!pattern.test(text)){validation('Preencha '+title+' no formato indicado.');return false;}
   return text;
  }});return result.isConfirmed?result.value:null;
 }
 function initialize(){
  const themeButtons=[...document.querySelectorAll('[data-appearance-option]')];
  const cycle=document.getElementById('cycle-appearance'),cycleIcon=document.getElementById('cycle-appearance-icon');
  const themes=['light','dark','contrast'],names={light:'Claro',dark:'Escuro',contrast:'Contraste'},icons={light:'rtc-icon--theme-light',dark:'rtc-icon--theme-dark',contrast:'rtc-icon--theme-contrast'};
  const chooseTheme=value=>{
   const selected=applyAppearance(value);
   themeButtons.forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.appearanceOption===selected)));
   if(cycle){const next=themes[(themes.indexOf(selected)+1)%themes.length],label=`Tema atual: ${names[selected]}. Alterar para ${names[next]}.`;cycle.setAttribute('aria-label',label);cycle.setAttribute('title',label);}
   if(cycleIcon)cycleIcon.className='rtc-icon '+icons[selected];
  };
  chooseTheme(document.documentElement.dataset.appearance||'light');
  themeButtons.forEach(button=>button.addEventListener('click',()=>chooseTheme(button.dataset.appearanceOption)));
  cycle?.addEventListener('click',()=>chooseTheme(themes[(themes.indexOf(document.documentElement.dataset.appearance)+1)%themes.length]));
  document.addEventListener('invalid',event=>{event.preventDefault();const field=event.target;validation(field.validationMessage||'Confira este campo.',field);},true);
  document.addEventListener('input',event=>event.target.removeAttribute?.('aria-invalid'));
  document.getElementById('check-accessibility').onclick=async()=>{
   busy(true);
   try{
    const report=await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa']}});
    const lines=report.violations.map(v=>`${v.help} (${v.nodes.length} ocorrência(s))`);
    await popup({icon:lines.length?'warning':'success',title:'Verificação de acessibilidade',text:lines.length?lines.join('\n'):'Nenhuma violação automática encontrada nesta tela. A avaliação manual de teclado, leitura e contraste continua necessária.',footer:'axe-core executado localmente. A verificação automática não certifica conformidade completa.'});
    document.getElementById('accessibility-report').textContent=JSON.stringify({checkedAt:new Date().toISOString(),theme:document.documentElement.dataset.appearance,violations:report.violations.map(v=>({id:v.id,impact:v.impact,help:v.help,helpUrl:v.helpUrl,targets:v.nodes.map(n=>n.target)})),incomplete:report.incomplete.map(v=>({id:v.id,help:v.help}))},null,2);
   }catch(e){await alert('Não foi possível verificar a acessibilidade: '+e.message,true);}finally{busy(false);}
  };
 }
 return {busy,validation,alert,success,confirm,batchDuplicate,prompt,initialize};
})();
