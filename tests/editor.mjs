import {chromium} from 'playwright';
import {execFileSync} from 'node:child_process';
import {base,admin} from './local.mjs';
import assert from 'node:assert/strict';

// Only act on the throwaway fixture created for this run.
const ref = 'tp-editor-' + Date.now();
const wp = code => execFileSync('docker',['compose','run','--rm','--no-deps','-T','cli','eval-file','-'],{
  input:'<?php if (home_url() !== "'+base+'" || ! file_exists(WPMU_PLUGIN_DIR."/local-mail.php")) throw new Exception("Local only"); $ref="'+ref+'"; '+code,
  encoding:'utf8'
}).trim();
const browser = await chromium.launch();
const errors = [];
try {
  const a = await admin(browser);
  a.on('pageerror',e=>errors.push(e.message));
  await a.goto(base + '/wp-admin/admin.php?page=tp-academy');
  assert.equal(await a.locator('[name^="tp_academy["]').count(),9);
  await a.goto(base + '/wp-admin/edit.php?post_type=tp_teacher');
  const edit = await a.locator('a.row-title').first().getAttribute('href');
  await a.goto(edit);
  await a.click('#tp-intro-choose');
  await a.waitForSelector('.media-modal');
  await a.keyboard.press('Escape');
  await a.waitForSelector('.media-modal',{state:'hidden'});
  console.log('Settings and teacher Media Library picker passed');

  const id = wp('echo TahfeezPath\\Core\\seed_record($ref,["post_type"=>"tp_faq","post_title"=>$ref],["demo"=>1]);');
  assert.match(id,/^[1-9]\d*$/);
  await a.goto(base+'/wp-admin/admin.php?page=tp-demo');
  const selector = 'input[name="ids[]"]';
  const ids = () => a.locator(selector).evaluateAll(es=>es.map(e=>e.value));
  const original = await ids();
  assert(original.includes(id));
  await a.check(selector+'[value="'+id+'"]');
  await a.click('button[value=cleanup]');
  await a.waitForSelector('.notice-success');
  assert.deepEqual(await ids(), original.filter(x=>x!==id));
  assert.equal(wp('echo get_post_status('+id+');'),'trash');
  assert.deepEqual(errors,[]);
  console.log('Selective demo cleanup preserved all other records');
} finally {
  await browser.close();
  wp('$index=get_option("tp_seed_records");$id=$index[$ref]??0;if($id && $ref===get_post_meta($id,"_tp_seed",true)){wp_delete_post($id,true);unset($index[$ref]);update_option("tp_seed_records",$index,false);}');
}
