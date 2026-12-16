import {startEditor} from './editor-session.mjs';
import assert from 'node:assert/strict';

const {a,browser,open,frame,tag,names,save}=await startEditor();
import {readFileSync} from 'node:fs';
const campaigns=JSON.parse(readFileSync('test-results/campaigns.json'));
for(const {id,url,lang} of campaigns){
 await open(id);
 const other=campaigns.find(c=>c.id!==id);
 await a.locator('[name=tp_pair]').evaluate((el,v)=>{el.value=String(v);el.dispatchEvent(new Event('change',{bubbles:true}));},other.id);
 await a.evaluate(()=>wp.data.dispatch('core/editor').editPost({excerpt:'Local preview '+Date.now()}));
 await save();
}
const p=await browser.newPage({viewport:{width:360,height:800}});
for(const {url,lang} of campaigns){
 await p.goto(url);
 assert.equal(await p.locator('[hreflang]').count(),3);
 assert(new URL(p.url()).pathname.startsWith('/'+lang+'/'));
 assert.equal(await p.locator('link[hreflang="'+lang+'"]').getAttribute('href'),p.url());
 assert.equal(await p.locator('footer.tp-bar a').count(),3);
 if(lang==='ar')assert.match(await p.locator('footer.tp-bar').innerText(),/الخصوصية/);
 await p.keyboard.press('Tab');assert.equal(await p.locator(':focus').getAttribute('href'),'#main-content');
 await p.keyboard.press('Enter');await p.keyboard.press('Tab');
 assert.equal(await p.locator(':focus').getAttribute('href'),'#apply');
 assert.equal(await p.locator(':focus').evaluate(e=>getComputedStyle(e).outlineStyle),'solid');
 const link=p.locator('.tp-s-programs .tp-link').first();
 const program=new URL(await link.getAttribute('href')).searchParams.get('program');
 await link.click();
 await p.waitForURL(/program=/);
 assert.equal(await p.locator('.tp-placement select[name=track]').inputValue(),program);
 console.log(lang,'pair, policies, keyboard focus, program passed');
}
await open();
await a.evaluate(tag=>{
 wp.data.dispatch('core/editor').editPost({title:tag+' media',status:'publish'});
 wp.data.dispatch('core/block-editor').insertBlocks(['feature','feature','booking','divider'].map((s,i)=>wp.blocks.createBlock('tp/'+s,{motion:['default','reduced','off','off'][i]})));
},tag);
await frame().locator('.wp-block-tp-feature').first().click();await a.waitForTimeout(600);
if(!await a.getByLabel('Title (EN)',{exact:true}).isVisible())await a.keyboard.press('Control+Shift+,');
console.log('controls',await a.getByLabel('Title (EN)',{exact:true}).count());
await a.getByLabel('Title (EN)',{exact:true}).fill('A lesson together');
await a.getByLabel('Title (AR)',{exact:true}).fill('درس معًا');
await a.getByRole('button',{name:'Select Image',exact:true}).click();
await a.locator('input[type=file][accept*="image"], .moxie-shim input[type=file]').first().setInputFiles('wp-content/themes/tahfeez-path/assets/icons-3d/recite.webp');
const insert=a.locator('.media-modal .media-button-select').last();
await insert.click();
await frame().locator('.tp-s-feature img[src*="recite"]').first().waitFor();
const [mediaId,mediaUrl]=await save();
await open(mediaId);
await frame().locator('.tp-s-feature img[src*="recite"]').first().waitFor();
await p.goto(mediaUrl);
assert.equal(await p.locator('.tp-s-feature h2').first().textContent(),'A lesson together');
assert.match(await p.locator('.tp-s-feature img').first().getAttribute('src'),/recite/);
console.log('media saved and reopened',mediaId);
await browser.close();
