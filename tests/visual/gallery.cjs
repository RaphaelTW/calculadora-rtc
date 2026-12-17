// Painéis de capturas para inspeção humana; não produz aprovação automática.
const {page,CDP,pause,dir}=require('./runner.cjs'),fs=require('node:fs'),path=require('node:path');
(async()=>{const settings=JSON.parse(fs.readFileSync(path.join(dir,'browser.json'))),version=await(await fetch(settings.endpoint+'/json/version')).json(),browser=await CDP.connect(version.webSocketDebuggerUrl);try{
 const all=['scan.json','states.json'].flatMap(file=>JSON.parse(fs.readFileSync(path.join(dir,file))));
 for(const scenario of [...new Set(all.map(r=>r.route||r.scenario))]){
  const records=all.filter(r=>(r.route||r.scenario)===scenario),html='<!doctype html><meta charset="utf-8"><style>body{margin:16px;background:#ddd;color:#111;font:16px Arial}h1{font-size:20px}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}figure{margin:0;text-align:center;background:#eee}figcaption{padding:7px}img{display:block;margin:auto;width:100%;height:auto}.mobile img{width:290px}</style><h1>'+scenario+' — capturas reais / dados fictícios</h1><div class="grid">'+records.map(r=>'<figure class="'+r.device+'"><figcaption>'+r.device+' · '+r.theme+'</figcaption><img src="'+r.screenshot+'"></figure>').join('')+'</div>';
  const filename=path.join(dir,'gallery-'+scenario+'.html');fs.writeFileSync(filename,html);const created=await browser.send('Target.createTarget',{url:'file:///'+filename.replaceAll('\\','/')});const list=await(await fetch(settings.endpoint+'/json/list')).json(),target=list.find(t=>t.id===created.targetId),c=await CDP.connect(target.webSocketDebuggerUrl);
  try{await c.send('Emulation.setDeviceMetricsOverride',{width:1680,height:1160,deviceScaleFactor:1,mobile:false});await pause(260);const shot=await c.send('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});fs.writeFileSync(path.join(dir,'gallery-'+scenario+'.png'),Buffer.from(shot.data,'base64'));}finally{c.close();await browser.send('Target.closeTarget',{targetId:created.targetId});}
 }
 console.log('Galerias criadas para inspeção visual.');
}finally{browser.close();}})().catch(e=>{console.error(e);process.exitCode=1;});
