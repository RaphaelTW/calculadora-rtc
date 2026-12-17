const {page,pause,dir}=require('./runner.cjs'),fs=require('node:fs'),path=require('node:path');
(async()=>{const c=await page(),only=process.argv[2]||'',reports=only?JSON.parse(fs.readFileSync(path.join(dir,'states.json'))).filter(r=>r.scenario!==only):[];try{
 await c.send('Page.reload',{ignoreCache:true});await pause(1400);
 const fixtures=Object.fromEntries(['nfe','nfse','cte-simplificado'].map(k=>[k,fs.readFileSync('samples/exemplo-'+k+'.xml','utf8')]));
 await c.eval(`globalThis.visualFixtures=${JSON.stringify(fixtures)};globalThis.visualImport=async function(kind){const form=new FormData();form.append('file',new File([visualFixtures[kind]],'exemplo-'+kind+'.xml',{type:'application/xml'}));const r=await api('import-xml',null,form);state.doc=r.document;state.calculation=null;render();location.hash='calculator';await route();await new Promise(r=>setTimeout(r,100));};`);
 await c.eval(`(async()=>{await api('batch-clear',{});globalThis.visualBatchIds=[];for(const kind of ['nfe','nfe','cte-simplificado']){const form=new FormData();form.append('file',new File([visualFixtures[kind]],'exemplo-'+kind+'.xml',{type:'application/xml'}));form.append('duplicateAction','repeat');const record=await api('batch-import',null,form);visualBatchIds.push(record.id);if(kind==='nfe'){const opened=await api('batch-open',{id:record.id});const doc=opened.document;Object.assign(doc.operation,{incidenceUf:'SP',incidenceMunicipality:'3550308',incidenceConfirmed:true,factDate:'2026-12-11T10:00:00-03:00'});for(const item of doc.items)Object.assign(item,{base:'200.00',baseMode:'manual',cst:'000',cClassTrib:'000001',classificationState:'confirmada'});await api('batch-confirm',{id:record.id,document:doc});const calc=await api('batch-calculate',{id:record.id});if(!calc.complete)throw Error('Fixture do lote não calculou');}}})()`);
 const cases={
  'batch-populated':`location.hash='batch';await route();document.querySelector('#page-batch article:last-of-type').scrollIntoView({block:'start'});`,
  'batch-review':`location.hash='batch';await route();for(const box of document.querySelectorAll('[data-batch-select]:not(:disabled)'))if(!box.checked)box.click();document.querySelector('#batch-review-selected').click();await new Promise(r=>setTimeout(r,600));window.scrollTo(0,0);`,
  'history-detail':`location.hash='calchistory';await route();const detail=await api('persistent-history-details',{id:'12'});persistentDetails(detail.calculation);`,
  'guided-regular':`await visualImport('nfe');await editItem('1');for(const box of document.querySelectorAll('#item-guided legend input:not(:disabled)'))if(!box.checked)box.click();`,
  'guided-simples':`await visualImport('nfe');document.querySelector('#op-regime').value='simples';document.querySelector('#op-regime').dispatchEvent(new Event('change'));await new Promise(r=>setTimeout(r,400));for(const box of document.querySelectorAll('#operation-guided legend input:not(:disabled)'))if(!box.checked)box.click();document.querySelector('#operation-guided-section').scrollIntoView({block:'start'});`,
  'nfse-base':`await visualImport('nfse');await editItem(state.doc.items[0].number);document.querySelector('#nfse-base-panel details').open=true;document.querySelector('#nfse-base-panel').scrollIntoView({block:'start'});`,
  'cte-simplificado':`await visualImport('cte-simplificado');document.querySelector('#cte-context').scrollIntoView({block:'start'});`,
  'review-dialog':`await visualImport('cte-simplificado');await requestReview(null,true);document.querySelector('#review-dialog').scrollTop=0;`,
  'original-dialog':`showOriginalXml(visualFixtures['cte-simplificado']);`,
  'alert-dialog':`void RtcUI.alert('Mensagem fictícia para conferir leitura, foco e cores dos alertas.');`,
  'required-toast':`RtcUI.validation('Mensagem fictícia: confira os campos obrigatórios.');`,
  'loader':`RtcUI.busy(true,'Aguarde enquanto os arquivos são carregados.');`,
 };
 for(const [device,width,height] of [['desktop',1440,1000],['mobile',390,844]]){
  await c.send('Emulation.setDeviceMetricsOverride',{width,height,deviceScaleFactor:1,mobile:device==='mobile'});
  for(const theme of ['light','dark','contrast'])for(const [scenario,action] of Object.entries(cases).filter(([name])=>!only||name===only)){
   await c.eval(`(async()=>{RtcUI.busy(false);if(Swal.isVisible())Swal.close();toastr.clear();document.querySelectorAll('dialog[open]').forEach(d=>d.close());document.body.classList.remove('mobile-menu-open');document.querySelector('[data-appearance-option="${theme}"]').click();${action};await document.fonts.ready;})()`);await pause(550);
   const scan=await c.eval(`(async()=>{const scroll={x:scrollX,y:scrollY,dialogs:Array.from(document.querySelectorAll('dialog[open]'),d=>[d.id,d.scrollTop])};const r=await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa']}});window.scrollTo(scroll.x,scroll.y);for(const [id,top] of scroll.dialogs)document.getElementById(id).scrollTop=top;return {violations:r.violations.map(v=>({id:v.id,impact:v.impact,nodes:v.nodes.map(n=>({target:n.target,summary:n.failureSummary}))})),incomplete:r.incomplete.map(v=>({id:v.id,nodes:v.nodes.length})),overflow:document.documentElement.scrollWidth>innerWidth+1,dialog:document.querySelector('dialog[open]')?.id};})()`);
   const name=[device,theme,scenario].join('-'),shot=await c.send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});fs.writeFileSync(path.join(dir,name+'.png'),Buffer.from(shot.data,'base64'));reports.push({device,theme,scenario,...scan,screenshot:name+'.png'});fs.writeFileSync(path.join(dir,'states.json'),JSON.stringify(reports,null,2));console.log(name+' violations='+scan.violations.map(x=>x.id).join(','));
  }
 }
 await c.eval('RtcUI.busy(false);document.querySelectorAll("dialog[open]").forEach(d=>d.close());');
}finally{c.close();}})().catch(e=>{console.error(e);process.exitCode=1;});
