import {chromium} from 'playwright';
import {admin,base} from './local.mjs';
import assert from 'node:assert/strict';

export async function startEditor(){
const browser=await chromium.launch();
const a=await admin(browser);
a.on('pageerror',e=>console.log('ERR',e.message.slice(0,140)));
a.on('response',r=>{if(r.status()>=400&&r.url().startsWith(base))console.log(r.status(),new URL(r.url()).pathname)});
const open=async(id)=>{
 await a.goto(base+'/wp-admin/'+(id?'post.php?post='+id+'&action=edit':'post-new.php?post_type=page'));
 await a.waitForFunction(()=>window.wp?.data?.select('core/editor')?.getCurrentPostId());
 await a.waitForTimeout(1200);
 await a.keyboard.press('Escape');
};

const tag='tp-visual-'+Date.now();
const frame=()=>a.frame({name:'editor-canvas'});
const names=()=>a.evaluate(()=>wp.data.select('core/block-editor').getBlocks().map(b=>b.name.replace(/^tp\//,'')));
const save=async()=>{
  await a.evaluate(async()=>{await wp.data.dispatch('core/editor').savePost()});
  await a.waitForFunction(()=>!wp.data.select('core/editor').isSavingPost());
  await a.waitForTimeout(900);
  const result=await a.evaluate(()=>{const s=wp.data.select('core/editor');return [s.getCurrentPostId(),s.getPermalink(),s.getCurrentPost().status]});
  console.log(result);
  assert.equal(result[2],'publish');
  return result;
};
return {a,browser,open,frame,tag,names,save};
}
