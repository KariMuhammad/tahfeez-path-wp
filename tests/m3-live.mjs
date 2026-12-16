import { chromium } from 'playwright';
import { createHash } from 'node:crypto';
import { execFileSync } from 'node:child_process';
import assert from 'node:assert/strict';
import { base } from './local.mjs';

// Compare the browser's text with digests from the local maintained copy.
const expected = JSON.parse(execFileSync('docker', ['compose','exec','-T','-u','www-data','wordpress','php'], {
  input: '<?php require "wp-load.php"; $hash=[]; foreach(TahfeezPath\\Core\\mushaf_data() as $n=>$c) $hash[$n]=hash("sha256",implode("\\n",$c["verses"])); echo json_encode($hash);'
}));
assert.equal(Object.keys(expected).length,114);
const browser = await chromium.launch();
try {
  await Promise.all(['en','ar'].map(async lang => {
    const p = await browser.newPage({viewport:{width:lang==='en'?1440:360,height:850}});
    let total = 0;
    for (let n=1; n<=114; n++) {
      const response = await p.goto(base+'/'+lang+'/mushaf/?surah='+n,{waitUntil:'domcontentloaded'});
      assert.equal(response.status(),200);
      const verses = await p.locator('[data-ayah]').allTextContents();
      assert(createHash('sha256').update(verses.join('\n')).digest('hex')===expected[n],lang+' '+n);
      assert.equal(await p.locator('.study-turn a').count(),n===1||n===114?1:2);
      assert.equal(await p.locator('.study-opening').count(),n===1||n===9?0:1);
      assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1 && getComputedStyle(document.querySelector('[data-ayah]')).fontFamily.includes('Amiri')));
      total+=verses.length;
    }
    assert.equal(total,6236);
    console.log(lang,total,'verified');
  }));
} finally { await browser.close(); }
