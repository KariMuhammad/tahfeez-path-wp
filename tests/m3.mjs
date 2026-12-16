import { chromium } from 'playwright';
import { readFileSync } from 'node:fs';
import { createHash } from 'node:crypto';
import assert from 'node:assert/strict';
import { base } from './local.mjs';
const bytes = readFileSync('wp-content/plugins/tahfeez-path-core/resources/fatihah.txt');
assert.equal(createHash('sha256').update(bytes).digest('hex'),'50f0c136d74c586981a7abaaad2192f6e51ae22d4d5d7ade67e717ec130cadfc');
const source = bytes.toString().split('\n').slice(0,7).map((line,i)=>{
 const [s,v,text]=line.split('|');
 assert.equal(s+':'+v,'1:'+(i+1));
 assert.match(text,/\p{M}/u);
 return text;
});
const b = await chromium.launch();
try {
 const p = await b.newPage({reducedMotion:'reduce',deviceScaleFactor:.65});
 const errors=[];
 p.on('pageerror',e=>errors.push(e.message));
 p.on('request',r=>{if(/tp_pdf|\.mp4|quran\.foundation|vendor\/home/.test(r.url())) errors.push(new URL(r.url()).pathname);});
 await p.addInitScript(()=>{
   window.score=0;
   new PerformanceObserver(list=>{for(const e of list.getEntries()) if(!e.hadRecentInput) window.score+=e.value;}).observe({type:'layout-shift',buffered:true});
 });
 for(const lang of ['en','ar']) for(const slug of ['library','mushaf']){
   const url=base+'/'+lang+'/'+slug+'/';
   await p.setViewportSize({width:1440,height:960});
   assert.equal((await p.goto(url)).status(),200);
   assert.equal(await p.getAttribute('html','dir'),lang==='ar'?'rtl':'ltr');
   assert.equal(await p.getAttribute('link[rel=canonical]','href'),url);
   assert.equal(await p.getAttribute('#lang-toggle','href'),url.replace('/'+lang+'/',lang==='ar'?'/en/':'/ar/'));
   await p.evaluate(()=>document.fonts.ready);
   await p.waitForTimeout(250);
   const stats=await p.evaluate(()=>{
     const nav=performance.getEntriesByType('navigation')[0];
     const files=performance.getEntriesByType('resource');
     return {load:Math.round(nav.loadEventEnd),cls:window.score,js:files.filter(x=>x.name.includes('.js?')).reduce((n,x)=>n+x.decodedBodySize,0),images:files.filter(x=>x.initiatorType==='img').length};
   });
   const select=p.locator('.tp-study select').first();
   await select.focus();
   await p.keyboard.press('Tab');
   assert(await p.locator(':focus').evaluate(el=>getComputedStyle(el).outlineStyle!=='none'));
   if(slug==='mushaf'){
     assert.deepEqual(await p.locator('[data-ayah]').allTextContents(),source);
     assert.equal(await p.locator('.study-sheet bdi').count(),7);
     assert.equal(await p.locator('.study-sheet').getAttribute('dir'),'rtl');
     assert(await p.locator('.study-sheet p').evaluate(el=>getComputedStyle(el).fontFamily.includes('Amiri')));
     assert.equal(await p.locator('.study-opening').count(),0);
     await p.locator('.study-size input').press('ArrowRight');
   }
   for(const width of [360,390,768,1024,1440,1920]){
     await p.setViewportSize({width,height:1100});
     await p.evaluate(()=>window.scrollTo(0,0));
     await p.waitForTimeout(100);
     assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1 && [...document.querySelectorAll('.tp-study,.study-tools,.study-sheet')].every(el=>el.scrollWidth<=el.clientWidth+1)),url+width);
     await p.screenshot({path:'test-results/m3-'+lang+'-'+slug+'-'+width+'.png'});
   }
   await p.goto(url);
   console.log(lang,slug,stats,'warm ms',await p.evaluate(()=>Math.round(performance.getEntriesByType('navigation')[0].loadEventEnd)));
 }
 assert.deepEqual(errors,[]);
 const bare = await b.newPage({javaScriptEnabled:false});
 await bare.goto(base+'/ar/mushaf/?surah=2');
 assert.equal(await bare.locator('[data-ayah]').count(),0);
 await bare.click('.study-tools button');
 assert.deepEqual(await bare.locator('[data-ayah]').allTextContents(),source);
 await bare.goto(base+'/en/library/?tp_category=99999999');
 assert.equal(await bare.locator('.study-book').count(),0);
 assert.equal(await bare.locator('.tp-study [role=status]').count(),1);
 console.log('M3 bilingual, sample, no-JS and 24 viewport checks passed');
} finally { await b.close(); }
