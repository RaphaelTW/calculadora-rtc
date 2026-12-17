const {page,pause,dir}=require('./runner.cjs'),fs=require('node:fs'),path=require('node:path');
(async()=>{const c=await page(),reports=[];try{
 await c.send('Page.reload',{ignoreCache:true});await pause(1400);
 for(const [device,width,height] of [['desktop',1440,1000],['mobile',390,844]]){
  await c.send('Emulation.setDeviceMetricsOverride',{width,height,deviceScaleFactor:1,mobile:device==='mobile'});
  for(const theme of ['light','dark','contrast'])for(const route of ['dashboard','calculator','batch','calchistory','history','catalog','settings','documentation']){
   await c.eval(`(async()=>{document.querySelector('[data-appearance-option="'+${JSON.stringify(theme)}+'"]').click();location.hash=${JSON.stringify(route)};await route();window.scrollTo(0,0);await document.fonts.ready;})()`);await pause(350);
   const scan=await c.eval(`(async()=>{const r=await axe.run(document,{runOnly:{type:'tag',values:['wcag2a','wcag2aa','wcag21aa']}});return {violations:r.violations.map(v=>({id:v.id,impact:v.impact,help:v.help,nodes:v.nodes.map(n=>({target:n.target,summary:n.failureSummary}))})),incomplete:r.incomplete.map(v=>({id:v.id,nodes:v.nodes.length})),viewport:[innerWidth,innerHeight],overflow:document.documentElement.scrollWidth>innerWidth+1,title:document.querySelector('#page-title').textContent};})()`);
   await c.eval('window.scrollTo(0,0)');const name=[device,theme,route].join('-');const shot=await c.send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});fs.writeFileSync(path.join(dir,name+'.png'),Buffer.from(shot.data,'base64'));reports.push({device,theme,route,...scan,screenshot:name+'.png'});fs.writeFileSync(path.join(dir,'scan.json'),JSON.stringify(reports,null,2));console.log(name+' violations='+scan.violations.map(x=>x.id).join(',')+' overflow='+scan.overflow);
  }
 }
}finally{c.close();}})().catch(e=>{console.error(e);process.exitCode=1;});
