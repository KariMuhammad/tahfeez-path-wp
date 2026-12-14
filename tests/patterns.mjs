import {startEditor} from './editor-session.mjs';
import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
const {a,browser,open,frame,tag}=await startEditor();
const cli=code=>execFileSync('docker',['compose','run','--rm','--no-deps','-T','cli','eval-file','-'],{
 input:'<?php if(home_url()!=="http://localhost:8080" || !file_exists(WPMU_PLUGIN_DIR."/local-mail.php")) throw new Exception("Local only"); '+code,encoding:'utf8'
}).trim();
const ids=JSON.parse(cli(`
$make = static fn($type,$content)=>wp_insert_post(['post_type'=>$type,'post_status'=>'publish','post_title'=>'${tag}','post_content'=>$content]);
$program=$make('tp_program','Practice reading');
$teacher=$make('tp_teacher','Example profile');
$shared=$make('wp_block','<!-- wp:tp/booking {"title":"Welcome"} /-->');
$layout=WP_Block_Patterns_Registry::get_instance()->get_registered('tp/admissions')['content'];
$content=$layout.'<!-- wp:block {"ref":'.$shared.'} /--><!-- wp:tp/programs {"ids":['.$program.']} /--><!-- wp:tp/teachers {"ids":['.$teacher.']} /-->';
echo json_encode([$make('page',$content),$make('page',$content),$shared,$program,$teacher]);`));
const [one,two,shared,program,teacher]=ids;
const p=await browser.newPage();
try{
 await open(one);
 await frame().locator('.tp-s-pricing').waitFor();
 await frame().locator('.tp-s-booking').waitFor();
 assert.equal(await frame().locator('.tp-s-booking h2').innerText(),'Welcome');
 const urls=await a.evaluate(async ids=>Promise.all(ids.map(async id=>(await wp.apiFetch({path:'/wp/v2/pages/'+id})).link)),[one,two]);
 for(const url of urls){
  await p.goto(url);
  assert.equal(await p.locator('.tp-s-booking h2').innerText(),'Welcome');
  assert.equal(await p.locator('.tp-tiles h3').count(),2);
 }
 await a.evaluate(async ({one,shared})=>{
   const request=(path,data)=>wp.apiFetch({path,method:'POST',data});
   await request('/wp/v2/blocks/'+shared,{content:'<!-- wp:tp/booking {"title":"Shared revision"} /-->'});
   const blocks=wp.data.select('core/block-editor').getBlocks();
   const pricing=blocks.find(b=>b.name==='tp/pricing');
   wp.data.dispatch('core/block-editor').updateBlockAttributes(pricing.clientId,{title:'Local pricing'});
   await wp.data.dispatch('core/editor').savePost();
 },{one,shared});
 cli(`foreach([${teacher},${program}] as $id) wp_update_post(['ID'=>$id,'post_title'=>'Updated placement']);`);
 for(const url of urls){
   await p.goto(url);
   assert.equal(await p.locator('.tp-s-booking h2').innerText(),'Shared revision');
   assert.equal((await p.locator('.tp-s-pricing h2').innerText())==='Local pricing',url===urls[0]);
   assert.deepEqual(await p.locator('.tp-tiles h3').allInnerTexts(),['Updated placement','Updated placement']);
 }
 cli(`foreach([${teacher},${program}] as $id) wp_update_post(['ID'=>$id,'post_status'=>'draft']);`);
 for(const url of urls){
  await p.goto(url);
  assert.equal(await p.locator('.tp-tiles h3').count(),0);
  assert.equal(await p.locator('.tp-tiles').count(),2);
 }
 console.log('Synced and independent pattern edits, live records and unpublished states passed');
}finally{
 cli(`foreach([${ids.join(',')}] as $id) if($id) wp_update_post(['ID'=>$id,'post_status'=>'draft']);`);
 await browser.close();
}
