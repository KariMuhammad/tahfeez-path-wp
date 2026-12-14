import {chromium} from 'playwright';
import {base,mail,admin} from './local.mjs';
import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
import {readFileSync} from 'node:fs';
const browser=await chromium.launch();
const a=await admin(browser);
await a.goto(base+'/wp-admin/post-new.php?post_type=page');
await a.waitForFunction(()=>window.tpLibrary&&window.wp?.apiFetch);
const tag='tp-forms-'+Date.now();
const url=await a.evaluate(async tag=>{
 const block='<!-- wp:tp/trial {"program":'+tpLibrary.records.programs[0].id+'} /-->';
 return (await wp.apiFetch({path:'/wp/v2/pages',method:'POST',data:{title:tag,status:'publish',content:block+block}})).link;
},tag);
console.log(url);
for(const {url:campaign,lang} of JSON.parse(readFileSync('test-results/campaigns.json'))){
 for(const javaScriptEnabled of [true,false]){
  const page=await browser.newPage({javaScriptEnabled,timezoneId:'Africa/Cairo',viewport:{width:360,height:820}});
  page.setDefaultTimeout(10000);
  await page.goto(lang==='en'?url:campaign);
  assert.equal(await page.locator('form.trial-form').count(),lang==='en'?3:1);
  assert(await page.evaluate(()=>{const ids=[...document.querySelectorAll('[id]')].map(el=>el.id);return new Set(ids).size===ids.length}));
  const form=page.locator('.tp-s-trial form').first();
  assert.match(await form.locator('[name=track]').inputValue(),/^\d+$/);
  if(javaScriptEnabled)assert.equal(await form.locator('[name=timezone]').inputValue(),'Africa/Cairo');
  else await form.locator('[name=timezone]').selectOption('Africa/Cairo');
  await form.locator('[name=name]').fill('Local Fixture');
  await form.locator('[name=email]').fill(tag+'-'+lang+Number(javaScriptEnabled)+'@example.test');
  await form.locator('[name=privacy]').check();
  const before=(await mail()).total;
  await form.locator('[type=submit]').click();
  await page.waitForURL(/tp_result=saved/);
  await page.waitForTimeout(400);
  assert.equal((await mail()).total,before+2);
  console.log(lang,javaScriptEnabled,'saved and two local messages');
  await page.close();
 }
}
const result=execFileSync('docker',['compose','run','--rm','--no-deps','-T','cli','eval-file','-'],{input:'<?php global $wpdb; echo $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}tp_trials WHERE email LIKE \''+tag+'-%@example.test\'");',encoding:'utf8'});
assert.equal(result.trim(),'4');
await browser.close();
