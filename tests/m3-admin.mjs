import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { admin, base } from './local.mjs';
const browser = await chromium.launch({channel:'chromium'});
try {
 const a = await admin(browser);
 a.setDefaultTimeout(30000);
 const guest = await browser.newPage({javaScriptEnabled:false});
 const sheet = await browser.newPage({viewport:{width:360,height:510}});
 const files = {};
 for (const kind of ['preview','full']) {
   await sheet.setContent('<body style="background:#071611;color:#e8cc84;text-align:center;padding:80px 12px"><h1>Practice workbook</h1><p>Local test · '+kind+'</p></body>');
   files[kind] = {name:kind+'.pdf',mimeType:'application/pdf',buffer:await sheet.pdf()};
 }
 const cover = await sheet.screenshot();
 const name = 'Practice workbook · '+Date.now();
 await a.goto(base+'/wp-admin/admin.php?page=tp-mushaf');
 assert.match(await a.innerText('#wpbody'),/Development sample/);
 await a.goto(base+'/wp-admin/post-new.php?post_type=tp_book');
 assert.doesNotMatch(await a.innerText('#tp-documents'),/unavailable/);
 await a.fill('#title',name);
 await a.click('#content-html');
 await a.fill('#content','Local test workbook');
 await a.fill('[name=tp_ar_title]','كراسة التمارين');
 await a.fill('[name=tp_ar_body]','نسخة تجريبية');
 const terms = {};
 for (const [tax,label] of [['tp_book_category','Arabic Reading Books'],['tp_level','Beginner']]) {
   const input = a.locator('#'+tax+'checklist label').filter({hasText:label}).first().locator('input');
   await input.check();
   terms[tax] = await input.inputValue();
 }
 await a.fill('#menu_order','-5');
 const attachment = await a.evaluate(async data=>{
   const form = new FormData();
   form.append('file',await (await fetch('data:image/png;base64,'+data)).blob(),'workbook.png');
   const file = await wp.apiFetch({path:'/wp/v2/media',method:'POST',body:form});
   wp.media.featuredImage.set(file.id);
   return file.id;
 },cover.toString('base64'));
 assert(attachment);
 await a.locator('#_thumbnail_id').evaluate((el,id)=>{el.value=id},attachment);
 for (const kind of Object.keys(files)) await a.setInputFiles('[name=tp_'+kind+']',files[kind]);
 async function save(policy) {
   await a.selectOption('[name=tp_access]',policy);
   await Promise.all([a.waitForNavigation(),a.click('#publish')]);
   if (await a.locator('.wp-die-message').count()) throw Error((await a.innerText('.wp-die-message')).slice(0,140));
   await a.waitForSelector('#tp-documents');
 }
 await save('public');
 const id = Number(await a.inputValue('#post_ID'));
 const url = kind=>base+'/wp-admin/admin-post.php?action=tp_pdf&book='+id+'&kind='+kind;
 console.log('Test book',id);
 assert.equal(await a.inputValue('[name=tp_access]'),'public');
 for (const kind of ['preview','full']) {
   const response = await guest.request.get(url(kind));
   assert.equal(response.status(),200);
   assert((await response.body()).equals(files[kind].buffer));
   assert.match(response.headers()['cache-control'],/private.*no-store/);
   assert.match(response.headers()['content-disposition'],kind==='full'?/attachment/:/inline/);
   assert.equal(response.headers()['x-content-type-options'],'nosniff');
 }
 await guest.goto(base+'/en/library/');
 await guest.selectOption('[name=tp_category]',terms.tp_book_category);
 await guest.selectOption('[name=tp_level]',terms.tp_level);
 await guest.click('.study-tools button');
 const card = guest.locator('.study-book').filter({hasText:name});
 assert.equal(await card.count(),1);
 assert.equal(await card.locator('img').count(),1);
 assert.equal(await card.locator('a').count(),2);
 const preview = await browser.newPage();
 const viewed = await preview.goto(url('preview'));
 assert.equal(viewed.headers()['content-type'],'application/pdf');
 await preview.close();
 await guest.goto(base+'/ar/library/');
 assert.match(await guest.innerText('main'),/نسخة تجريبية/);
 await save('preview');
 assert.equal((await guest.request.get(url('preview'))).status(),200);
 assert.equal((await guest.request.get(url('full'))).status(),404);
 await save('enrolled');
 for (const user of [guest,a]) for (const kind of Object.keys(files)) {
   const res = await user.request.get(url(kind));
   assert.equal(res.status(),404);
   assert.match(res.headers()['cache-control'],/no-store/);
 }
 // Separate CLI processes. Never install a web-accessible enrollment fixture.
 for (const state of ['approved','expired','revoked','unavailable']) {
   const result = execFileSync('docker',['compose','exec','-T','-u','www-data','wordpress','php'],{input:'<?php '+
     (state==='unavailable'?'define("TP_PRIVATE_DIR", "/var/www/html/wp-content");':'')+
     'require "wp-load.php"; if(wp_get_environment_type()!=="local") exit(2); $uid=get_user_by("login","tpadmin")->ID; wp_set_current_user($uid);'+
     'add_filter("tp_current_enrollment",static fn($default,$user,$book)=>$user===$uid && $book==='+id+' && "'+state+'"!=="expired" && "'+state+'"!=="revoked",10,3);'+
     '$_GET=["kind"=>"full","book"=>"'+id+'"]; $_SERVER["REQUEST_METHOD"]="GET"; do_action("admin_post_tp_pdf");'});
   if (state==='approved') assert(result.equals(files.full.buffer));
   else assert.equal(result.length,0);
 }
 await a.setInputFiles('[name=tp_preview]',{name:'invalid.pdf',mimeType:'application/pdf',buffer:Buffer.from('invalid')});
 await save('public');
 assert.match(await a.innerText('#wpbody'),/intact PDF/);
 assert.equal((await guest.request.get(url('full'))).status(),404);
 await a.setInputFiles('[name=tp_preview]',files.full);
 await save('public');
 assert.match(await a.innerText('#wpbody'),/different from the complete PDF/);
 await save('public');
 await a.click('.edit-post-status');
 await a.selectOption('#post_status','draft');
 await a.click('.save-post-status');
 await save('public');
 assert.equal((await guest.request.get(url('full'))).status(),404);
 console.log('Book editing, cover, filters, policies, fixture streaming, invalid upload and unpublishing passed');
} finally { await browser.close(); }
