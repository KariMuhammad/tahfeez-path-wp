import {chromium} from 'playwright';
import {writeFileSync,readFileSync} from 'node:fs';
import {base} from './local.mjs';
const browser = await chromium.launch();
const campaigns=process.argv.slice(2);
if (!campaigns.length && process.env.TP_RUN!=='before') {
  const page=JSON.parse(readFileSync('test-results/campaigns.json'))[0];
  campaigns.push(new URL(page.url).pathname.split('/')[1]);
}
for (const slug of ['', 'sample-page', ...campaigns]) {
  const p = await browser.newPage({viewport:{width:390,height:844},isMobile:true,hasTouch:true});
  const c = await p.context().newCDPSession(p);
  await c.send('Network.enable');
  await c.send('Network.emulateNetworkConditions',{offline:false,latency:40,downloadThroughput:1250000,uploadThroughput:500000});
  await p.addInitScript(()=>{
    window.metrics={lcp:0,cls:0,event:0};
    for(const type of ['largest-contentful-paint','layout-shift','event']) new PerformanceObserver(list=>{
      for(const e of list.getEntries()){
        if(type==='largest-contentful-paint') metrics.lcp=e.startTime;
        if(type==='layout-shift'&&!e.hadRecentInput) metrics.cls+=e.value;
        if(type==='event'&&e.interactionId) metrics.event=Math.max(metrics.event,e.duration);
      }
    }).observe({type,buffered:true,durationThreshold:16});
  });
  const response=await p.goto(base+'/'+(slug?slug+'/':''));
  if(!response.ok()) throw Error(slug);
  await p.waitForTimeout(4500);
  await p.touchscreen.tap(12,220);
  await p.waitForTimeout(300);
  const control=p.locator('.menu-button:visible, .tp-s-faq summary').first();
  if(await control.count())await control.tap();
  await p.waitForTimeout(700);
  const data=await p.evaluate(()=>({...metrics,trace:performance.getEntriesByType('resource').map(e=>[new URL(e.name).pathname,e.transferSize,Math.round(e.duration)])}));
  const bytes=re=>data.trace.reduce((sum,[name,size])=>sum+(re.test(name)?size:0),0);
  console.log(slug||'home',data.lcp,data.cls,data.event,bytes(/\.js$/),bytes(/\.(mp4|webm|webp|svg|avif|jpg|png)$/));
  writeFileSync('test-results/'+(process.env.TP_RUN||'after')+'-'+(slug||'home').replaceAll('/','-')+'.json',JSON.stringify(data,null,2));
  await p.close();
}
await browser.close();
