import {startEditor} from './editor-session.mjs';
import assert from 'node:assert/strict';
import {writeFileSync} from 'node:fs';
const {a,browser,open,frame,tag,names,save}=await startEditor();
const results=[];
const title='Reading together • A personal learning plan for every level';
for(const lang of ['en','ar']){
 await open();
 await a.evaluate(({tag,lang,title})=>{
   const program=tpLibrary.records.programs[0].id;
   const blocks=Object.keys(tpLibrary.blocks).map((s,i)=>wp.blocks.createBlock('tp/'+s,{
     title:s==='hero'?title:tpLibrary.blocks[s].en,titleAr:s==='hero'?'نتعلم القراءة معًا بخطة تناسب جميع مستويات تعلم اللغة العربية':tpLibrary.blocks[s].ar,
     motion:['default','off','reduced'][i%3],program,
     ...(s==='hero'?{url:'#apply',urlAr:'#apply'}:{}),
     ...(s==='programs'?{ids:[program]}:{})
   }));
   blocks.splice(-1,0,wp.blocks.createBlock('core/heading',{content:lang==='ar'?'احجز':'Apply',anchor:'apply'}));
   wp.data.dispatch('core/editor').editPost({title:tag+' '+lang,status:'publish',template:'page-templates/campaign.php'});
   wp.data.dispatch('core/block-editor').resetBlocks(blocks);
 },{tag,lang,title});
 await a.locator('[name=tp_description]').evaluate((e,v)=>{e.value=v},'Description '+lang);
 if(lang==='ar')await a.locator('#tp_ar_page').evaluate(e=>e.click());
 await frame().locator('.tp-section').nth(15).waitFor({timeout:30000});
 assert.equal(await frame().locator('.tp-section form').count(),0);
 const [id,url]=await save();
 results.push({id,url,lang});
 writeFileSync('test-results/campaigns.json',JSON.stringify(results));
 await open(id);
 console.log('saved',lang,await names(),await a.locator('#tp_ar_page').isChecked());
 await frame().locator('.tp-section').nth(15).waitFor({timeout:30000});
 assert.equal(await frame().locator('.tp-section').first().getAttribute('dir'),lang==='ar'?'rtl':'ltr');
 const p=await browser.newPage({viewport:{width:360,height:800}});
 await p.goto(url);
 assert.equal(await p.locator('.tp-section').count(),16);
 assert.equal(await p.locator('.tp-study').count(),6);
 assert.equal(await p.locator('.tp-bar').count(),2);
 assert.equal(await p.locator('meta[name=description]').getAttribute('content'),'Description '+lang);
 await p.close();
}
await browser.close();
