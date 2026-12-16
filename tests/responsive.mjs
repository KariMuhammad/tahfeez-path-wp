import {startEditor} from './editor-session.mjs';
import assert from 'node:assert/strict';

const {a,browser,open,frame,tag,names,save}=await startEditor();
import {readFileSync} from 'node:fs';
for(const {id,url,lang} of JSON.parse(readFileSync('test-results/campaigns.json'))){
 await open(id);
 await frame().locator('.tp-section').nth(15).waitFor({timeout:30000});
 const p=await browser.newPage({reducedMotion:'reduce'});
 const assets=[];
 p.on('request',r=>assets.push(new URL(r.url()).pathname));
 await p.goto(url);
 assert(!assets.some(x=>/vendor\/(home|site)\.js|\.mp4|webm|gsap|lenis/.test(x)));
 assert.equal(await p.locator('h1').count(),1);
 assert.equal(await p.locator('#apply').count(),1);
 assert.equal(await p.locator('link[rel=canonical]').getAttribute('href'),p.url());
 await a.setViewportSize({width:1860,height:2600});
 for(const width of [360,768,1440]){
  await p.setViewportSize({width,height:900});
  await a.locator('iframe[name=editor-canvas]').evaluate((el,w)=>{el.style.setProperty('width',w+'px','important');el.style.setProperty('min-width',w+'px','important');},width);
  const stats=[];
  for(const [kind,view] of [['editor',frame()],['public',p]]){
   await view.evaluate(()=>document.fonts.ready);
   const values=await view.evaluate(()=>[innerWidth,document.documentElement.scrollWidth,[...document.querySelectorAll('.tp-section')].filter(e=>e.scrollWidth>e.clientWidth+1).map(e=>e.className),...Array.from(document.querySelectorAll('.tp-section')).map(e=>[e.dir,getComputedStyle(e).backgroundColor,e.querySelector('h2')?.textContent])]);
   assert.equal(values[0],width);
   if(values[1]>width)console.log(kind,width,await view.evaluate(()=>[...document.querySelectorAll('body *')].filter(e=>e.getBoundingClientRect().right>innerWidth+1).map(e=>e.className).slice(0,12)));
   assert(values[1]<=width);
   assert.deepEqual(values[2],[]);
   assert.equal(values[3][0],lang==='ar'?'rtl':'ltr');
   console.log(lang,width,kind,'no overflow');
   stats.push(values.slice(3));
   for(const slug of ['hero','cards','trial']){
    const section=view.locator('.tp-s-'+slug).first();
    await section.scrollIntoViewIfNeeded();
    await section.screenshot({path:'test-results/'+[kind,lang,width,slug].join('-')+'.png',timeout:10000});
   }
  }
  assert.deepEqual(stats[0],stats[1]);
 }
 await p.close();
}
await browser.close();
