import fs from 'node:fs';
import path from 'node:path';
import os from 'node:os';
import {spawn} from 'node:child_process';
const base=process.cwd();
const sleep=ms=>new Promise(r=>setTimeout(r,ms));
const profile=fs.mkdtempSync(path.join(os.tmpdir(),'andy-speed-attrib-'));
const chrome=spawn('/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',['--headless=new','--remote-debugging-port=0','--user-data-dir='+profile,'--no-first-run','--no-default-browser-check','--disable-background-networking','--disable-extensions','--disable-sync','--disable-component-update','--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE localhost','about:blank'],{stdio:'ignore'});
let ws,seq=0;const pending=new Map(),listeners=new Set();
async function connect(){for(let i=0;i<100&&!fs.existsSync(path.join(profile,'DevToolsActivePort'));i++)await sleep(100);const [port,url]=fs.readFileSync(path.join(profile,'DevToolsActivePort'),'utf8').trim().split('\n');ws=new WebSocket('ws://127.0.0.1:'+port+url);await new Promise((r,j)=>{ws.addEventListener('open',r,{once:true});ws.addEventListener('error',j,{once:true})});ws.addEventListener('message',e=>{const m=JSON.parse(e.data);if(m.id){const x=pending.get(m.id);if(x){pending.delete(m.id);m.error?x.reject(Error(JSON.stringify(m.error))):x.resolve(m.result||{})}}else for(const fn of listeners)fn(m)});}
function call(method,params={},sessionId){return new Promise((resolve,reject)=>{const id=++seq;pending.set(id,{resolve,reject});ws.send(JSON.stringify({id,method,params,...(sessionId?{sessionId}:{})}));setTimeout(()=>{if(pending.has(id)){pending.delete(id);reject(Error('timeout '+method))}},12000).unref()})}
const capture=`(()=>{const f=document.querySelector('#fixture-checkout'),a=window.wc_order_attribution;if(!f||!a)return null;const inputs=[...f.querySelectorAll('input[type=hidden]')],names=inputs.map(x=>x.name),attr=a.getAttributionData();return {groups:f.querySelectorAll('wc-order-attribution-inputs').length,inputCount:inputs.length,uniqueNames:new Set(names).size,nonempty:inputs.filter(x=>x.value!=='').length,source:attr.utm_source??null,medium:attr.utm_medium??null,campaign:attr.utm_campaign??null,inputSource:inputs.find(x=>x.name.endsWith('utm_source'))?.value??null,cookies:document.cookie.split(';').filter(x=>x.trim().startsWith('sbjs_')).length,hasOwnValues:Object.prototype.hasOwnProperty.call(f.querySelector('wc-order-attribution-inputs'),'values'),hasOwnUnderscoreValues:Object.prototype.hasOwnProperty.call(f.querySelector('wc-order-attribution-inputs'),'_values'),allow:a.params.allowTracking}})()`;
function check(state,allowed,stage){if(!state||state.groups!==1||state.inputCount!==16||state.uniqueNames!==16||state.allow!==allowed)throw Error(stage+' bad groups '+JSON.stringify(state));if(allowed){if(state.source!=='fixture_source'||state.medium!=='fixture_medium'||state.campaign!=='fixture_campaign'||state.cookies===0)throw Error(stage+' missing API attribution '+JSON.stringify(state));state.hiddenInputsMatch=state.inputSource==='fixture_source'}else{if(state.source!==null||state.medium!==null||state.campaign!==null||state.cookies!==0)throw Error(stage+' consent API/cookies not cleared '+JSON.stringify(state));state.hiddenInputsMatch=state.inputSource===''&&state.nonempty===0}}
const url='https://local.beyourlover.com/?utm_source=fixture_source&utm_medium=fixture_medium&utm_campaign=fixture_campaign';
const expectedScripts=new Map([
 ['/wp-content/plugins/woocommerce/assets/js/sourcebuster/sourcebuster.min.js','wordpress/wp-content/plugins/woocommerce/assets/js/sourcebuster/sourcebuster.min.js'],
 ['/wp-content/plugins/woocommerce/assets/js/frontend/order-attribution.min.js','wordpress/wp-content/plugins/woocommerce/assets/js/frontend/order-attribution.min.js']
]);
async function run(mode,allow){
 const ctx=(await call('Target.createBrowserContext')).browserContextId;const target=(await call('Target.createTarget',{url:'about:blank',browserContextId:ctx})).targetId;const sid=(await call('Target.attachToTarget',{targetId:target,flatten:true})).sessionId;const c=(m,p={})=>call(m,p,sid);
 const html=fs.readFileSync('attribution-'+mode+'-'+(allow?'yes':'no')+'.html');let loaded=false,errors=0,fulfilled=0,blocked=0,networkRequests=0;const scripts=[];
 const fn=m=>{if(m.sessionId!==sid)return;const p=m.params||{};if(m.method==='Page.loadEventFired')loaded=true;else if(m.method==='Runtime.exceptionThrown')errors++;
 if(m.method==='Fetch.requestPaused'){
  let bytes,contentType;
  try{const u=new URL(p.request.url);if(p.request.method==='GET'&&p.request.url===url&&p.resourceType==='Document'){bytes=html;contentType='text/html; charset=utf-8';}
  else if(p.request.method==='GET'&&u.origin==='https://local.beyourlover.com'&&expectedScripts.has(u.pathname)&&p.resourceType==='Script'){bytes=fs.readFileSync(expectedScripts.get(u.pathname));contentType='application/javascript';scripts.push(u.pathname.split('/').at(-1));}
  if(bytes){fulfilled++;c('Fetch.fulfillRequest',{requestId:p.requestId,responseCode:200,responseHeaders:[{name:'Content-Type',value:contentType},{name:'Cache-Control',value:'no-store'}],body:bytes.toString('base64')}).catch(()=>errors++);}
  else{blocked++;c('Fetch.failRequest',{requestId:p.requestId,errorReason:'BlockedByClient'}).catch(()=>errors++);}
  }catch(e){errors++;c('Fetch.failRequest',{requestId:p.requestId,errorReason:'BlockedByClient'}).catch(()=>{});}
 }
 if(m.method==='Network.requestWillBeSent')networkRequests++;
 };
 listeners.add(fn);
 try{
  await c('Page.enable');await c('Runtime.enable');await c('Network.enable');await c('Fetch.enable',{patterns:[{urlPattern:'*',requestStage:'Request'}]});
  await c('Page.navigate',{url});for(let i=0;i<60&&!loaded;i++)await sleep(100);await sleep(300);
  const read=async()=> (await c('Runtime.evaluate',{expression:capture,returnByValue:true})).result?.value;
  const initial=await read();check(initial,allow,'initial');
  if(!allow)await c('Runtime.evaluate',{expression:'wc_order_attribution.setOrderTracking(true)'});
  const granted=await read();check(granted,true,'granted');
  await c('Runtime.evaluate',{expression:'wc_order_attribution.setOrderTracking(false)'});
  const revoked=await read();check(revoked,false,'revoked');
  if(!loaded||errors||fulfilled!==3||scripts.join(',')!=='sourcebuster.min.js,order-attribution.min.js')throw Error('resource failure '+JSON.stringify({loaded,errors,fulfilled,scripts}));
  return {mode,initialConsent:allow,initial,granted,revoked,scriptOrder:scripts,fulfilledLocalFiles:fulfilled,blockedUnexpected:blocked,networkRequests,jsErrors:errors,actualExternalHttp:0};
 }finally{listeners.delete(fn);await call('Target.disposeBrowserContext',{browserContextId:ctx}).catch(()=>{});}
}
try{await connect();const out=[];for(const mode of ['off','on','kill'])for(const allow of [true,false]){const r=await run(mode,allow);out.push(r);console.log(JSON.stringify(r));}
fs.writeFileSync('attribution-browser-results.json',JSON.stringify(out,null,2)+'\n');
}catch(e){console.error(e);process.exitCode=1;}
finally{chrome.kill();if(ws)ws.close();await sleep(500);fs.rmSync(profile,{recursive:true,force:true});}
