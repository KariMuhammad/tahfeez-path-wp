import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { base, admin, mail } from './local.mjs';

const browser = await chromium.launch();
const errors = [];
try {
  if (process.argv.includes('--seed')) {
    const a = await admin(browser);
    const count = (await mail()).total;
    await a.goto(base + '/wp-admin/admin.php?page=tp-demo');
    let ids;
    for (const operation of ['pages', 'all', 'all']) {
      await a.click('button[value="' + operation + '"]');
      await a.waitForSelector('.notice-success');
      const pages = await a.locator('table a').count();
      const examples = await a.locator('input[type=checkbox][name="ids[]"]').evaluateAll(es => es.map(e=>e.value));
      console.log(operation, pages, 'pages,', examples.length, 'examples');
      assert.equal(pages, 26);
      if (operation === 'all') {
        assert(examples.length >= 26);
        if (ids) assert.deepEqual(examples, ids);
        ids = examples;
      }
    }
    assert.equal((await mail()).total, count);
    await a.close();
  }
  const p = await browser.newPage({ reducedMotion: 'reduce', timezoneId: 'Asia/Tokyo' });
  for (const path of ['', 'contact/', 'programs/', 'book-free-trial/']) {
    const response = await p.request.get(base + '/' + path + '?utm_source=test', {maxRedirects:0});
    assert.equal(response.status(),301);
    assert.equal(response.headers().location,base + '/en/' + path + '?utm_source=test');
  }
  p.setDefaultTimeout(10000);
  p.on('pageerror', e => errors.push(e.message));
  p.on('response', r => { if (r.status() >= 400) errors.push(r.url()); });
  for (const lang of ['en','ar']) {
    const prefix = lang === 'ar' ? '/ar/' : '/en/';
    for (const slug of ['', 'library', 'mushaf', 'programs', 'teachers', 'faq', 'about', 'contact', 'pricing', 'privacy-policy', 'terms', 'refund-reschedule', 'book-free-trial']) {
      const url = base + prefix + (slug ? slug + '/' : '');
      const res = await p.goto(url);
      assert.equal(res.status(),200,url);
      assert.equal(await p.getAttribute('html','dir'), lang === 'ar' ? 'rtl' : 'ltr',url);
      assert.equal(await p.locator('link[rel=canonical]').count(),1,url);
      if (slug === 'privacy-policy') assert.match(p.url(), /privacy-policy(-\d+)?\/$/);
      else assert.equal(p.url(),url);
      assert.equal(await p.getAttribute('link[rel=canonical]','href'),p.url());
      assert.equal(await p.getAttribute('link[hreflang='+lang+']','href'),p.url());
      assert.equal((await p.getAttribute('#lang-toggle','href')).replace(/privacy-policy-\d+/,'privacy-policy'),base + (lang === 'ar' ? '/en/' : '/ar/') + (slug ? slug + '/' : ''));
      assert(await p.getAttribute('meta[name=description]','content'),url);
      assert.equal(await p.locator('main h1').count(),1,url);
      for (const width of [1280, 360]) {
        await p.setViewportSize({width,height:800});
        assert(await p.evaluate(()=>document.documentElement.scrollWidth <= innerWidth + 1),url+' '+width);
      }
      if (['pricing','terms','privacy-policy','refund-reschedule','book-free-trial'].includes(slug)) {
        const txt = await p.locator('main').innerText();
        assert.match(txt, /24|٢٤/);
        assert.match(txt, /100%|١٠٠٪/);
      }
      if (slug === 'faq') assert(await p.locator('details').count() >= 6);
      if (slug === 'teachers' || slug === 'programs') {
        assert(await p.locator('.tp-card').count() >= 6);
        const detail = await p.locator('.tp-card h2 a').first().getAttribute('href');
        console.log('Checking',detail);
        await p.goto(detail);
        assert.equal(await p.getAttribute('link[rel=canonical]','href'),detail);
        assert.equal(await p.getAttribute('link[hreflang='+lang+']','href'),detail);
        assert.equal(await p.getAttribute('html','dir'),lang === 'ar' ? 'rtl' : 'ltr');
        const trial = await p.getAttribute('.tp-detail .btn','href');
        if (slug === 'programs') {
          await p.goto(trial);
          const program = new URL(trial).searchParams.get('program');
          assert(program);
          assert.equal(await p.inputValue('main [name=track]'),program);
          assert.equal(await p.inputValue('main [name=timezone]'),'Asia/Tokyo');
        }
      }
    }
  }
  assert.deepEqual(errors,[]);
  console.log('Bilingual pages, layout, profiles, guarantees, SEO and program selection passed');
} finally {
  await browser.close();
}
