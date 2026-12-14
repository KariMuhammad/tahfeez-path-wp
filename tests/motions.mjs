import {chromium} from 'playwright';
import {admin,base} from './local.mjs';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
const browser=await chromium.launch();
const a=await admin(browser);
await a.goto(base+'/wp-admin/post-new.php?post_type=page');
await a.waitForFunction(()=>window.wp?.apiFetch);
const pages=await a.evaluate(async()=>{
 const pages=[];
 for(const enabled of [true,false]){
  const data={title:'tp-motion-'+Date.now(),status:'publish',template:'page-templates/campaign.php',
  content:['default','reduced','off'].map((motion,i)=>'<!-- wp:tp/booking '+JSON.stringify({motion:enabled?motion:'off',title:'Motion '+i})+' /-->').join('')};
  const {id,link}=await wp.apiFetch({path:'/wp/v2/pages',method:'POST',data});
  pages.push({id,link});
 }
 return pages;
});
for(const [link,mode,javaScriptEnabled,count] of [[pages[0].link,'no-preference',true,2],[pages[0].link,'reduce',true,0],[pages[0].link,'no-preference',false,0],[pages[1].link,'no-preference',true,0]]){
 const p=await browser.newPage({reducedMotion:mode,javaScriptEnabled,viewport:{width:1100,height:1500}});
 await p.addInitScript(()=>{
   window.played=[];
   const animate=Element.prototype.animate;
   Element.prototype.animate=function(k,o){
    if(this.classList.contains('tp-section')) played.push([this.dataset.motion,o.duration]);
    return animate.call(this,k,o);
   };
 });
 const files=[];
 p.on('request',r=>files.push(new URL(r.url()).pathname));
 await p.goto(link);
 await p.waitForTimeout(700);
 assert.equal(await p.locator('.tp-section:visible').count(),3);
 assert.equal(await p.locator('.tp-section').evaluateAll(es=>es.every(e=>getComputedStyle(e).opacity==='1')),true);
 if(javaScriptEnabled){
   const plays=await p.evaluate(()=>played);
   assert.equal(plays.length,count);
   if(count)assert.deepEqual(plays,[['default',460],['reduced',160]]);
 }
 assert(!files.some(f=>f.endsWith('/trials.js')));
 if(link===pages[1].link)assert(!files.some(f=>f.endsWith('/sections.js')));
 await p.close();
}
console.log('Repeated motion, device override, disabled scripts and no JS passed');
for(const consent of [true,false]){
 const p=await browser.newPage();
 await p.goto(pages[1].link+'?utm_source=google');
 await p.evaluate(consent=>{
  window.events=[];
  window.tpMeasurementConsent=()=>consent;
  window.addEventListener('tp:measurement',e=>events.push(e.detail));
  const link=document.createElement('a');
  link.href='https://wa.me/?text=private';
  link.id='dummy';link.textContent='Dummy';
  link.addEventListener('click',e=>e.preventDefault());
  document.body.appendChild(link);
 },consent);
 await p.addScriptTag({content:readFileSync('wp-content/plugins/tahfeez-path-core/assets/measurement.js','utf8')});
 await p.click('#dummy');
 await p.evaluate(()=>window.tpMeasurementConsent=()=>false);
 await p.click('#dummy');
 assert.deepEqual(await p.evaluate(()=>JSON.parse(JSON.stringify(events))),consent?[{event:'campaign',source:'google'},{event:'whatsapp'}]:[]);
 await p.close();
}
for(const {id} of pages)await a.evaluate(id=>wp.apiFetch({path:'/wp/v2/pages/'+id,method:'POST',data:{status:'draft'}}).then(()=>true),id);
console.log('Measurement consent, revocation and event fields passed');
await browser.close();
