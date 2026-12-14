import { chromium } from 'playwright';
import { readFileSync } from 'node:fs';
import assert from 'node:assert/strict';

const base = process.env.TP_URL || 'http://localhost:8080';
assert.match(base, /^http:\/\/(localhost|127\.0\.0\.1):\d+$/);
const browser = await chromium.launch();
const p = await browser.newPage({reducedMotion:'reduce'});
const errors = [];
p.on('pageerror', err=>errors.push(err.message));
p.setDefaultTimeout(20000);
try {
  await p.goto(base+'/wp-login.php');
  await p.fill('#user_login','tpadmin');
  await p.fill('#user_pass',readFileSync('.env','utf8').match(/^ADMIN_PASSWORD=(\w+)/m)[1]);
  await p.click('#wp-submit');
  await p.waitForSelector('#wpadminbar');
  await p.goto(base+'/');
  const shortcut = await p.getAttribute('#wp-admin-bar-tp-edit-home a','href');
  assert.equal(new URL(shortcut).searchParams.get('autofocus[panel]'),'tp_home');
  await p.goto(shortcut,{waitUntil:'domcontentloaded'});
  await p.waitForFunction(()=>window.wp?.customize?.control?.('tp_home_copy[en][hero_heading]'));
  const frame = p.frameLocator('#customize-preview iframe').last();
  await frame.locator('.hero__title').waitFor();
  const before = await frame.locator('.hero__title').innerText();
  const label = 'Preview the academy homepage';
  await frame.locator('.hero .tp-edit-shortcut').click();
  await p.waitForFunction(()=>wp.customize.section('tp_hero').expanded());
  await p.locator('[data-customize-setting-link="tp_home_copy[en][hero_heading]"]').fill(label);
  await p.evaluate(()=>{
    wp.customize('tp_home_copy[ar][hero_heading]').set('تجربة العنوان العربي');
    wp.customize('tp_card_url_en_1').set('http://localhost:8080/pricing/');
    wp.customize('tp_home_numbers[value_1]').set(712);
    wp.customize('tp_color_gold-500').set('#b68e33');
    wp.customize('tp_show_grow').set(false);
  });
  await frame.getByRole('heading',{name:label,exact:true}).waitFor();
  await frame.locator('[data-count-to="712"]').waitFor({state:'attached'});
  assert.equal(await frame.locator('#grow').count(), 0);
  assert.equal(await frame.locator('html').evaluate(e=>getComputedStyle(e).getPropertyValue('--gold-500').trim()),'#b68e33');
  assert.equal(new URL(await frame.locator('.tp-card-link').first().getAttribute('href')).pathname,'/pricing/');
  await frame.locator('#lang-toggle').click();
  await frame.getByRole('heading',{name:'تجربة العنوان العربي',exact:true}).waitFor();
  const publicPage = await browser.newPage({reducedMotion:'reduce'});
  await publicPage.goto(base);
  assert.equal(await publicPage.locator('.hero__title').innerText(),before);
  assert.equal(await publicPage.locator('#grow').count(), 1);
  assert.equal(await publicPage.locator('.tp-edit-shortcut').count(),0);
  console.log('Live preview of text, numbers, color and section visibility passed. Public page unchanged.');
  assert.deepEqual(errors,[]);
} finally {
  console.log('Browser errors', errors);
  await browser.close();
}
