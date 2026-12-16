import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { mkdir, readFile } from 'node:fs/promises';
import { PNG } from 'pngjs';
import path from 'node:path';

const base = process.env.TP_URL || 'http://localhost:8080';
const browser = await chromium.launch();
const folder = 'test-results';
await mkdir(folder, { recursive: true });
const problems = [];
const check = (pass, msg) => { if (!pass) problems.push(msg); };
const sizes = [[1920,1080],[1440,900],[1366,768],[1024,768],[768,1024],[390,844],[360,800]];
async function pageFor(width, height, mode = 'reduce', js = true) {
  const p = await browser.newPage({ viewport: { width, height }, reducedMotion: mode, javaScriptEnabled: js });
  p.setDefaultTimeout(8000);
  p.on('pageerror', err => problems.push(width + ' ' + err.message));
  p.on('response', r => { if (r.status() >= 400 && !r.url().endsWith('missing-page/')) problems.push(r.status() + ' ' + r.url()); });
  await p.route('**/*', async route => {
    const url = new URL(route.request().url());
    const map = [['https://reference.test/', '_reference'],['https://cdn.jsdelivr.net/npm/gsap@3.14.2/', 'node_modules/gsap'],['https://cdn.jsdelivr.net/npm/lenis@1.3.30/', 'node_modules/lenis']];
    for (const [prefix, dir] of map) {
      if (!url.href.startsWith(prefix)) continue;
      const file = path.resolve(dir, url.href.slice(prefix.length) || 'index.html');
      assert(file.startsWith(path.resolve(dir) + path.sep));
      return route.fulfill({ body: await readFile(file), headers: { 'Access-Control-Allow-Origin': '*' },
        contentType: ({'.js':'text/javascript','.mjs':'text/javascript','.html':'text/html','.css':'text/css','.svg':'image/svg+xml','.woff2':'font/woff2'})[path.extname(file)] || 'application/octet-stream' });
    }
    if (url.origin !== base) { problems.push('External URL ' + url.origin); return route.abort(); }
    return route.continue();
  });
  return p;
}
async function capture(page, name) {
  await page.evaluate(() => document.fonts.ready);
  return page.screenshot({ path: folder + '/' + name + '.png', animations: 'disabled' });
}
function difference(a, b) {
  const left = PNG.sync.read(a).data, right = PNG.sync.read(b).data;
  let n = 0;
  for (let i=0; i<left.length; i+=4) if (Math.abs(left[i]-right[i])+Math.abs(left[i+1]-right[i+1])+Math.abs(left[i+2]-right[i+2]) > 45) n++;
  return (400*n/left.length).toFixed(2);
}
async function dimensions(page, label) {
  const result = await page.evaluate(() => {
    const bad = [...document.querySelectorAll('.nav-inner > *, .quick-card, .memorize-card, .widget-card, .stats-grid > *, .marquee-group:first-child .testimonial-card')].filter(el => {
      const b = el.getBoundingClientRect();
      return b.width && (b.left < -1 || b.right > innerWidth+1);
    });
    return [document.documentElement.scrollWidth-innerWidth, ...bad.map(e => e.className)];
  });
  check(result.length===1 && result[0]<=0, label+' overflow '+result);
}
try {
  for (const [w,h] of sizes) {
    const p = await pageFor(w,h);
    await p.goto('https://reference.test/');
    const ref = await capture(p, 'ref-'+w);
    await p.goto(base);
    await p.waitForSelector('html.tp-enhanced');
    const img = await capture(p, 'wp-'+w);
    const delta = difference(ref,img);
    console.log(w, 'hero difference %', delta);
    if (w >= 768) check(Number(delta)<1, 'Unexpected hero difference at '+w);
    check(await p.evaluate(()=>document.querySelector('.hero__cta').getBoundingClientRect().bottom <= document.querySelector('.hero__scroll-hint').getBoundingClientRect().top), 'Scroll hint overlaps at '+w);
    await dimensions(p, 'en '+w);
    for (const [selector, count] of [['.quick-card',8],['.memorize-card',4],['.widget-card',4],['.stat-value',4],['#journey-svg',1],['#traveler',1]]) assert.equal(await p.locator(selector).count(), count);
    if (w===390) {
      await p.click('.menu-button');
      await p.waitForSelector('#site-menu:popover-open');
      await p.keyboard.press('Escape');
      await p.click('[data-track="Tajweed"]');
      await p.click('.nav-actions [data-open-trial]');
      assert.equal(await p.inputValue('#trial-track'),'Tajweed');
      await p.selectOption('#trial-teacher','female');
      assert(new URL(await p.getAttribute('#tp-trial-contact','href')).searchParams.get('text').includes('Female'));
      await p.keyboard.press('Escape');
      check(await p.locator('.nav-actions [data-open-trial]').evaluate(e=>e===document.activeElement),'dialog focus');
      await p.click('#ayah-next-btn');
      assert.match(await p.textContent('#ayah-ref-text'),/96:1/);
      await p.click('[data-prompt="ikhfa"]');
      await p.waitForFunction(()=>document.querySelector('.chat-bubble--ai')?.textContent.includes('Ghunnah'));
    }
    assert.equal(await p.textContent('#lang-toggle'), 'AR');
    assert.deepEqual(await p.locator('#site-menu a').evaluateAll(links => links.slice(0, 4).map(a => a.textContent.trim())), ['Path', 'Learn', 'Memorize', 'Grow']);
    await p.click('#lang-toggle');
    await p.waitForSelector('html[dir=rtl].tp-enhanced');
    assert.equal(await p.textContent('#lang-toggle'), 'EN');
    assert.equal(await p.textContent('#site-menu a[data-i18n="nav.path"]'), 'المسار');
    assert.match(await p.textContent('h1'),/القرآن/);
    await capture(p,'ar-'+w);
    await dimensions(p, 'ar '+w);
    await p.close();
  }
  const fallback = await pageFor(1366,768,'no-preference',false);
  await fallback.goto(base);
  check(!(await fallback.isVisible('#preloader')) && await fallback.isVisible('h1'),'no JS fallback');
  await fallback.close();
  const motion = await pageFor(1440,900,'no-preference');
  await motion.goto(base);
  await motion.waitForSelector('#preloader',{state:'hidden'});
  await motion.waitForSelector('.pin-spacer');
  await motion.waitForTimeout(5200);
  check(await motion.evaluate(()=>document.querySelector('video').currentTime > 0), 'desktop video playback');
  check(await motion.isVisible('#dust'), 'gold dust canvas');
  await motion.locator('.quick-card').first().hover();
  await motion.waitForTimeout(400);
  await motion.mouse.move(1, 1);
  await motion.evaluate(()=>window.scrollTo(0,0));
  await motion.waitForTimeout(1500);
  await capture(motion,'cinematic');
  for (const [id,cls] of [['learn','is-cream-scrolled'],['impact','is-scrolled'],['stories','is-cream-scrolled']]) {
    await motion.evaluate(id=>document.getElementById(id).scrollIntoView(),id);
    await motion.waitForTimeout(1250);
    check(await motion.isVisible('.nav.'+cls),id+' nav theme');
    await capture(motion,id);
  }
  await motion.locator('#marquee-pause-btn').evaluate(el=>el.click());
  assert.equal(await motion.getAttribute('.marquee-viewport','data-paused'),'true');
  await motion.emulateMedia({reducedMotion:'reduce'});
  await motion.waitForSelector('.pin-spacer',{state:'detached'});
  await motion.close();
  const phone = await pageFor(360,800,'no-preference');
  await phone.goto(base + '/?tp_lang=ar');
  await phone.waitForSelector('html.tp-animated');
  await phone.waitForSelector('#preloader',{state:'hidden'});
  check(!(await phone.isVisible('video')) && await phone.isVisible('.hero__poster img'),'mobile poster');
  await phone.waitForTimeout(5000);
  await capture(phone,'ar-mobile-motion');
  await phone.close();
  const inner = await pageFor(390,844);
  const missing = await inner.goto(base+'/missing-page/');
  assert.equal(missing.status(),404);
  await inner.waitForSelector('html.tp-enhanced');
  assert.equal(await inner.locator('h1').textContent(), 'Page not found');
  await inner.close();
} finally {
  await browser.close();
  console.log('Problems',problems);
}
assert.deepEqual(problems,[]);
