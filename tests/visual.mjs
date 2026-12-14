import {startEditor} from './editor-session.mjs';
import assert from 'node:assert/strict';

const {a,browser,open,frame,tag,names,save}=await startEditor();
await open();
const rows=a.locator('.block-editor-list-view-block-select-button');
await a.evaluate(async tag=>{
 const sample=(await wp.apiFetch({path:'/wp/v2/pages?slug=sample-page&context=edit'}))[0];
 wp.data.dispatch('core/editor').editPost({title:tag+' copy',status:'publish'});
 const ed=wp.data.dispatch('core/block-editor');
 ed.resetBlocks([...['hero','divider','booking'].map(s=>wp.blocks.createBlock('tp/'+s)),...wp.blocks.parse(sample.content.raw)]);

},tag);
await a.keyboard.press('Alt+Shift+O');
await rows.first().waitFor();
await a.waitForTimeout(700);
const start=await rows.first().boundingBox(),end=await rows.nth(2).boundingBox();

await a.mouse.move(start.x+38,start.y+10);await a.mouse.down();
await a.mouse.move(end.x+35,end.y+end.height-3,{steps:30});
await a.waitForTimeout(400);
await a.mouse.move(end.x+36,end.y+end.height-2);
await a.screenshot({path:'test-results/dropping.png'});
await a.mouse.up();
await a.waitForTimeout(700);
console.log('drag',await names());
assert.notEqual((await names())[0],'hero');
await rows.first().click();
await a.keyboard.press('Control+Shift+D');
await a.waitForTimeout(450);
console.log('duplicate',await names());
assert.equal((await names())[0],(await names())[1]);
await rows.nth(1).click();
await a.waitForTimeout(350);
const move=a.locator('button[aria-label^="Move down"]').first();

await move.focus();
await a.keyboard.press('Enter');
await a.waitForTimeout(400);
assert.deepEqual((await names()).slice(0,4),['divider','booking','divider','hero']);
await rows.nth(3).click();
await a.keyboard.press('Shift+Alt+Z');
await a.waitForTimeout(400);
console.log('remove',await names());
const [copy,copyUrl]=await save();
await open(copy);
assert.deepEqual((await names()).slice(0,3),['divider','booking','divider']);
const p=await browser.newPage();
await p.goto(copyUrl);
assert.equal(await p.locator('.tp-s-divider').count(),2);
assert.equal(await p.locator('h1').count(),1);
assert(await p.locator('main blockquote').count()>0);
assert.match(await p.locator('.tp-s-booking a').getAttribute('href'),/book-free-trial/);
console.log('Existing copy and saved order passed');
await browser.close();
