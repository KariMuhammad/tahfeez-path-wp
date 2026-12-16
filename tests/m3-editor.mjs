import assert from 'node:assert/strict';
import {startEditor} from './editor-session.mjs';
const {a,browser,open,frame} = await startEditor();
try {
 await open();
 const ids = await a.evaluate(()=>{
   const ids = tpLibrary.records.books.slice(0,2).map(b=>b.id).reverse();
   const category = Number(Object.keys(tpLibrary.categories)[0]);
   const blocks = [
     wp.blocks.createBlock('tp/books',{ids,order:'selected'}),
     wp.blocks.createBlock('tp/collection',{category}),
     wp.blocks.createBlock('tp/mushaf'),
     wp.blocks.createBlock('tp/library-link'),
     wp.blocks.createBlock('tp/mushaf-link'),
     wp.blocks.createBlock('tp/library')
   ];
   wp.data.dispatch('core/block-editor').resetBlocks(blocks);
   wp.data.dispatch('core/block-editor').selectBlock(blocks[1].clientId);
   return ids;
 });
 const canvas=frame();
 await canvas.locator('.tp-study').nth(5).waitFor({timeout:45000});
 assert.equal(await canvas.locator('.tp-study-books .study-book').count(),ids.length);
 assert.equal(await canvas.locator('.tp-study a[href*="tp_pdf"]').count(),0);
 assert.equal(await canvas.locator('.tp-study [data-ayah]').count(),7);
 assert.equal(await canvas.locator('.tp-study[inert]').count(),6);
 assert.equal(await a.evaluate(()=>wp.data.select('core/block-editor').getBlocks()[1].attributes.category>0),true);
 await canvas.locator('.tp-study-collection').screenshot({path:'test-results/m3-editor.png'});
 console.log('Six Gutenberg previews, selected records, category and document isolation passed');
} finally {await browser.close();}
