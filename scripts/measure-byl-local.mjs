import fs from 'node:fs';
import path from 'node:path';
import os from 'node:os';
import {spawn} from 'node:child_process';
const base=process.cwd();
const sleep=(ms)=>new Promise(r=>setTimeout(r,ms));
const profile=fs.mkdtempSync(path.join(os.tmpdir(),'andy-speed-chrome-'));
const chrome=spawn('/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',['--headless=new','--remote-debugging-port=0','--user-data-dir='+profile,'--no-first-run','--no-default-browser-check','--disable-background-networking','--disable-extensions','--disable-sync','--metrics-recording-only','--disable-component-update','about:blank'],{stdio:'ignore'});
let ws,seq=0;const pending=new Map(),listeners=new Set();
async function connect(){
 for(let i=0;i<100;i++){if(fs.existsSync(path.join(profile,'DevToolsActivePort')))break;await sleep(100)}
 const [port,url]=fs.readFileSync(path.join(profile,'DevToolsActivePort'),'utf8').trim().split('\n');
 ws=new WebSocket('ws://127.0.0.1:'+port+url);
 await new Promise((res,rej)=>{ws.addEventListener('open',res,{once:true});ws.addEventListener('error',rej,{once:true})});
 ws.addEventListener('message',e=>{const m=JSON.parse(e.data);if(m.id){const p=pending.get(m.id);if(p){pending.delete(m.id);m.error?p.reject(Error(JSON.stringify(m.error))):p.resolve(m.result??{})}}else for(const fn of listeners)fn(m)});
}
function call(method,params={},sessionId){return new Promise((resolve,reject)=>{const id=++seq;pending.set(id,{resolve,reject});ws.send(JSON.stringify({id,method,params,...(sessionId?{sessionId}:{})}));setTimeout(()=>{if(pending.has(id)){pending.delete(id);reject(Error('CDP timeout '+method))}},20000).unref()})}
const observe=`window.__speedObs={lcp:[],cls:[],long:[]};for(const [type,key] of [['largest-contentful-paint','lcp'],['layout-shift','cls'],['longtask','long']])try{new PerformanceObserver(list=>{for(const e of list.getEntries())window.__speedObs[key].push({t:e.startTime,d:e.duration,v:e.value,recent:e.hadRecentInput,url:e.url||e.element?.currentSrc||'',tag:e.element?.tagName||''})}).observe({type,buffered:true})}catch(e){}`;
const details=`(()=>{const p=performance.getEntriesByType('navigation')[0],o=window.__speedObs||{lcp:[],cls:[],long:[]};const f=performance.getEntriesByName('first-contentful-paint')[0]?.startTime||0;let max=0,sum=0,first=0,prev=0;for(const e of o.cls.filter(e=>!e.recent)){if(!sum||e.t-prev>1000||e.t-first>5000){first=e.t;sum=0}sum+=e.v;max=Math.max(sum,max);prev=e.t}
const img=e=>e?{src:e.currentSrc||e.src,loaded:e.complete&&e.naturalWidth>0,w:Math.round(e.getBoundingClientRect().width),h:Math.round(e.getBoundingClientRect().height),top:Math.round(e.getBoundingClientRect().top),loading:e.loading,priority:e.fetchPriority}:null;
const all=[...document.images];return {titlePresent:!!document.title,lcp:o.lcp.at(-1)||null,cls:max,tbt:o.long.filter(e=>e.t>=f).reduce((a,e)=>a+Math.max(0,e.d-50),0),fcp:f,ttfb:p?.responseStart,hero:img(document.querySelector('.home-banner img')),logo:img(document.querySelector('.custom-logo')),minaka:img(all.find(e=>e.src.includes('minaka-main-pictures.png'))),creator:img(all.find(e=>e.src.includes('creator-signed-edtions-scaled.png'))),swiper:document.querySelector('.mySwiper')?.swiper?.activeIndex??null,domImages:all.length,preload:[...document.querySelectorAll('link[rel=preload][as=image]')].map(e=>({src:e.href,media:e.media,match:matchMedia(e.media||'all').matches})),nav:p?.duration||0}})()`;
const modes={M:{w:390,h:844,dpr:2,throttle:4,dl:10*1e6/8,ul:1e6/8,latency:80},W:{w:390,h:844,dpr:2,throttle:4,dl:4*1e6/8,ul:1e6/8,latency:150},D:{w:1440,h:900,dpr:1,throttle:1,dl:-1,ul:-1,latency:0}};
const ext=/\.(?:css|js|mjs|png|jpe?g|webp|svg|gif|avif|ico|woff2?|ttf|otf)(?:$)/i;
function isStatic(url,kind){
 const u=new URL(url); if(u.protocol!=='https:'||!['local.beyourlover.com','img.beyourlover.com'].includes(u.hostname))return false;
 if(!['Stylesheet','Script','Image','Font'].includes(kind)||!ext.test(u.pathname))return false;
 if(u.hostname==='local.beyourlover.com'&&!/^\/wp-(?:content|includes)\//.test(u.pathname))return false;
 if([...u.searchParams.keys()].some(k=>!['ver','v','rev'].includes(k)))return false;
 return true;
}
async function run(env,mode,iteration,pathname='/',customFile=null,interaction=false,noJS=false){
 const config=modes[env],f=customFile||('candidate-'+mode+'.html'),html=fs.readFileSync(path.join(base,f));
 const ctx=(await call('Target.createBrowserContext')).browserContextId;
 const target=(await call('Target.createTarget',{url:'about:blank',browserContextId:ctx})).targetId;
 const sid=(await call('Target.attachToTarget',{targetId:target,flatten:true})).sessionId;
 const c=(m,p={})=>call(m,p,sid);const reqs=new Map();let loaded=false,doc=false,blocked=0,fetchErrors=0,pageErrors=0;const start=Date.now();
 const url='https://local.beyourlover.com'+pathname;
 const fn=m=>{if(m.sessionId!==sid)return;const p=m.params||{};
  if(m.method==='Fetch.requestPaused'){
   let op;
   if(!doc&&p.request.url===url&&p.resourceType==='Document'&&p.request.method==='GET'){doc=true;op=c('Fetch.fulfillRequest',{requestId:p.requestId,responseCode:200,responseHeaders:[{name:'Content-Type',value:'text/html; charset=utf-8'},{name:'Cache-Control',value:'no-store'}],body:html.toString('base64')});}
   else if(p.request.method==='GET'&&isStatic(p.request.url,p.resourceType)){op=c('Fetch.continueRequest',{requestId:p.requestId});}
   else{blocked++;op=c('Fetch.failRequest',{requestId:p.requestId,errorReason:'BlockedByClient'})}
   op.catch(()=>fetchErrors++);
  }else if(m.method==='Page.loadEventFired')loaded=true;
  else if(m.method==='Runtime.exceptionThrown')pageErrors++;
  else if(m.method==='Network.requestWillBeSent'){const allowed=p.request.url===url||isStatic(p.request.url,p.type);if(allowed)reqs.set(p.requestId,{url:p.request.url,type:p.type,s:p.timestamp,priority:p.request.initialPriority});}
  else if(m.method==='Network.responseReceived'&&reqs.has(p.requestId)){Object.assign(reqs.get(p.requestId),{status:p.response.status,r:p.timestamp,mime:p.response.mimeType});}
  else if(m.method==='Network.loadingFinished'&&reqs.has(p.requestId)){Object.assign(reqs.get(p.requestId),{end:p.timestamp,bytes:p.encodedDataLength});}
  else if(m.method==='Network.loadingFailed'&&reqs.has(p.requestId)){Object.assign(reqs.get(p.requestId),{error:p.errorText});}
 };
 listeners.add(fn);
 try{
  await c('Page.enable');await c('Network.enable');await c('Runtime.enable');await c('Network.setCacheDisabled',{cacheDisabled:true});
  await c('Emulation.setDeviceMetricsOverride',{width:config.w,height:config.h,deviceScaleFactor:config.dpr,mobile:env!=='D'});
  await c('Emulation.setCPUThrottlingRate',{rate:config.throttle});await c('Network.emulateNetworkConditions',{offline:false,latency:config.latency,downloadThroughput:config.dl,uploadThroughput:config.ul});
  if(env!=='D')await c('Emulation.setUserAgentOverride',{userAgent:'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Mobile Safari/537.36'});
  if(noJS) await c('Emulation.setScriptExecutionDisabled',{value:true});
  await c('Page.addScriptToEvaluateOnNewDocument',{source:observe});await c('Fetch.enable',{patterns:[{urlPattern:'*',requestStage:'Request'}]});
  await c('Page.navigate',{url});
  for(let i=0;i<240&&!loaded;i++)await sleep(250);
  await sleep(3000);
  const r=await c('Runtime.evaluate',{expression:details,returnByValue:true});
  const d=r.result?.value||{};
  let ix=null;
  if(interaction){
   const rr=await c('Runtime.evaluate',{expression:`(async()=>{const el=document.querySelector('.mySwiper03');const s=el?.swiper;const before=s?.activeIndex??null;if(s&&s.slideNext)s.slideNext(0);const after=s?.activeIndex??null;const targets=[...document.images].filter(e=>/minaka-main-pictures|creator-signed-edtions/.test(e.src));for(const t of targets){t.scrollIntoView();for(let i=0;i<40&&!t.complete;i++)await new Promise(r=>setTimeout(r,250));}return {carouselBefore:before,carouselAfter:after,targets:targets.map(e=>({loaded:e.complete&&e.naturalWidth>0,src:e.currentSrc||e.src})),search:!!document.querySelector('form[role=search],.site-search'),cart:!!document.querySelector('.site-header-cart,.cart-contents'),review:!!document.querySelector('#reviews,.cr-all-reviews-shortcode')};})()`,returnByValue:true,awaitPromise:true});ix=rr.result?.value??null;
  }
  let controls=null;
  if(pathname!=='/'){
   const rr=await c('Runtime.evaluate',{expression:`(async()=>{const q=x=>document.querySelector(x),n=x=>document.querySelectorAll(x).length,vis=e=>!!(e&&getComputedStyle(e).display!=='none'&&getComputedStyle(e).visibility!=='hidden'&&e.getBoundingClientRect().width>0&&e.getBoundingClientRect().height>0);const out={cards:n('.products li.product'),sort:n('select.orderby option'),pagination:n('.woocommerce-pagination'),add:n('.single_add_to_cart_button,.add_to_cart_button'),variation:n('.variations_form'),price:n('.price'),gallery:n('.woocommerce-product-gallery__image'),reviews:n('#reviews'),reviewFilters:n('.byl-review-filters a,.byl-review-filters button'),reviewThumbs:n('.cr-comment-image-top-item'),reviewSort:n('.cr-ajax-reviews-sort option'),reviewForm:n('.cr-ajax-reviews-review-form,#review_form'),cart:n('.woocommerce-cart,.woocommerce-cart-form'),checkout:n('form.checkout,.woocommerce-checkout'),payment:n('#payment,.woocommerce-checkout-payment'),coupon:n('#coupon_code,.woocommerce-form-coupon')}; if(q('#cgkit-tab-reviews-title')){q('#cgkit-tab-reviews-title').click();await new Promise(r=>setTimeout(r,500));}const thumb=q('.cr-comment-image-top-item'),modal=q('.cr-ajax-reviews-cus-images-modal-cont'),close=q('.cr-ajax-reviews-cus-images-close');if(thumb&&modal&&close){out.modalBefore=vis(modal);thumb.scrollIntoView();thumb.click();await new Promise(r=>setTimeout(r,500));out.modalOpened=vis(modal);close.click();await new Promise(r=>setTimeout(r,300));out.modalClosed=!vis(modal);}return out;})()`,returnByValue:true,awaitPromise:true});controls=rr.result?.value??null;
  }
  if(noJS){
   const rr=await c('Runtime.evaluate',{expression:`(async()=>{const targets=[...document.images].filter(e=>/minaka-main-pictures|creator-signed-edtions/.test(e.src));for(const t of targets){t.scrollIntoView();for(let i=0;i<30&&!t.complete;i++)await new Promise(r=>setTimeout(r,250));}return {targets:targets.map(e=>e.complete&&e.naturalWidth>0),hero:!!document.querySelector('.home-banner img')?.naturalWidth};})()`,returnByValue:true,awaitPromise:true});controls=rr.result?.value??null;
  }
  const done=[...reqs.values()].filter(x=>x.end),bytes=done.reduce((a,x)=>a+(x.bytes||0),0),bad=[...reqs.values()].filter(x=>x.status>=400||x.error).map(x=>({name:new URL(x.url).pathname.split('/').pop(),status:x.status,error:x.error}));
  const targetNames=['minaka-main-pictures','creator-signed-edtions','black-friday-20262','logo-slogan-red'];
  const assets=[...reqs.values()].filter(x=>targetNames.some(n=>x.url.includes(n))).map(x=>({name:new URL(x.url).pathname.split('/').pop(),p:x.priority,b:x.bytes,status:x.status,start:x.s,end:x.end}));
  return {env,mode,iteration,path:pathname,completed:loaded,elapsed:Date.now()-start,doc,blocked,fetchErrors,pageErrors,req:done.length,bytes,bad,assets,d,interaction:ix,controls};
 }finally{listeners.delete(fn);await call('Target.disposeBrowserContext',{browserContextId:ctx}).catch(()=>{});}
}
const output=process.argv[2]||'browser-smoke.jsonl',plan=process.argv[3]||'smoke';
try{
 await connect();
 if(plan==='smoke'){
  for(const mode of ['off','all','kill']){const result=await run('M',mode,1,'/',null,mode==='all');fs.appendFileSync(output,JSON.stringify(result)+'\n');console.log(JSON.stringify({env:result.env,mode:result.mode,loaded:result.completed,lcp:result.d.lcp?.t,hero:result.d.hero?.loaded,logo:result.d.logo?.w,logoSrc:result.d.logo?.src,bad:result.bad.slice(0,8),req:result.req,interaction:result.interaction}));}
 }else if(plan==='regress'){
  for(const route of ['all-vibrators','clock','cart','checkout','my-account'])for(const mode of ['off','all']){const result=await run('M',mode,1,'/'+route+'/',route+'-'+mode+'.html');fs.appendFileSync(output,JSON.stringify(result)+'\n');console.log(JSON.stringify({route,mode,loaded:result.completed,logo:result.d.logo?.w,bad:result.bad.length,controls:result.controls}))}
  const result=await run('M','all',1,'/',null,false,true);fs.appendFileSync(output,JSON.stringify(result)+'\n');console.log(JSON.stringify({route:'home-no-js',loaded:result.completed,controls:result.controls,bad:result.bad.length}));
 }else{
  for(const env of ['M','W','D'])for(let i=1;i<=3;i++)for(const mode of ['off','offscreen','preload','logo','kill']){
   const result=await run(env,mode,i);fs.appendFileSync(output,JSON.stringify(result)+'\n');console.log(JSON.stringify({env,mode,i,loaded:result.completed,lcp:result.d.lcp?.t,hero:result.d.hero?.loaded,logo:result.d.logo?.w,bad:result.bad.length,req:result.req,elapsed:result.elapsed}));
  }
 }
}catch(err){console.error(err);process.exitCode=1;}finally{chrome.kill();if(ws)ws.close();await sleep(500);fs.rmSync(profile,{recursive:true,force:true});}
