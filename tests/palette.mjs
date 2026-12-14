import {startEditor} from './editor-session.mjs';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {base} from './local.mjs';
const {a,browser,open,frame}=await startEditor();
const campaigns=JSON.parse(readFileSync('test-results/campaigns.json'));
await open();

assert(await a.evaluate(()=>wp.blocks.getCategories().some(x=>x.title==='Tahfeez Path')));
await a.getByRole('button',{name:'Block Inserter',exact:true}).click();
const search=a.locator('.block-editor-inserter__search input, input.block-editor-inserter__search-input, input[placeholder="Search"]').first();
await search.fill('Simple hero');
const hero=a.locator('.editor-block-list-item-tp-hero').first();
await hero.hover();
await a.waitForTimeout(1100);
await a.screenshot({path:'test-results/inserter.png'});
await hero.click();
await frame().locator('.tp-s-hero').waitFor();
await a.keyboard.press('Escape');
await frame().locator('.wp-block-tp-hero').click();
await a.locator('.tp-lang-toggle button').last().click();
await frame().locator('.tp-s-hero[dir=rtl]').waitFor();
console.log('Inserter search and preview toggle passed');
for(const {url,lang} of campaigns){
 const c=a;
 c.setDefaultTimeout(30000);
 await c.goto(base+'/wp-admin/customize.php?url='+encodeURIComponent(url),{waitUntil:'domcontentloaded'});
 await c.waitForFunction(()=>window.wp?.customize?.control?.('tp_color_gold-300'));
 const preview=c.frameLocator('#customize-preview iframe').last();
 const button=preview.locator('.tp-s-hero .tp-link');
 await button.waitFor();
 await c.evaluate(()=>wp.customize('tp_color_gold-300').set('#dcba70'));
 await preview.locator('.tp-s-hero').waitFor();
 await c.waitForTimeout(3600);
 assert.equal(await button.evaluate(e=>getComputedStyle(e).backgroundColor),'rgb(220, 186, 112)');

 console.log(lang,'unsaved Customizer color passed');
}
await browser.close();
