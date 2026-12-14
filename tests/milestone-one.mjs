import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';

const origin = process.env.TP_URL || 'http://localhost:8080';
const browser = await chromium.launch();
const problems = [];
const figures = ['500+', '20+', '15+', '24/7'];

async function open(url, { blockPlayback, ...options } = {}) {
  const p = await browser.newPage({ viewport: { width: 1280, height: 800 }, ...options });
  p.setDefaultTimeout(10000);
  p.on('pageerror', error => problems.push(error.message));
  p.on('console', msg => {
    if (msg.type() === 'error' || msg.type() === 'warning') problems.push(msg.text());
  });
  p.on('response', response => {
    if (response.status() >= 400) problems.push(response.status() + ' ' + response.url());
  });
  await p.route('**/*', route => {
    const u = new URL(route.request().url());
    if (u.origin === origin) return route.continue();
    problems.push('Unexpected dependency: ' + u.origin);
    return route.abort();
  });
  if (blockPlayback) {
    await p.addInitScript(() => {
      HTMLMediaElement.prototype.play = () => Promise.reject(new DOMException('Autoplay blocked','NotAllowedError'));
    });
  }
  const response = await p.goto(origin + url);
  assert.equal(response.status(), 200);
  p.originalPath = new URL(p.url()).pathname;
  await p.evaluate(() => document.fonts.ready);
  return p;
}

async function skip(p) {
  await p.locator('.skip-link').focus();
  await p.keyboard.press('Enter');
  await p.waitForSelector('#main-content:focus');
  assert.equal(new URL(p.url()).pathname, p.originalPath);
}

async function scroll(p, selector) {
  await p.locator(selector).evaluate(e => e.scrollIntoView());
  await p.waitForTimeout(1250);
  return p.evaluate(() => ({
    x: new DOMMatrix(getComputedStyle(document.querySelector('.memorize-track')).transform).m41,
    path: parseFloat(document.querySelector('#journey-path').style.strokeDasharray),
    y: new DOMMatrix(getComputedStyle(document.getElementById('traveler')).transform).m42,
    layers: [...document.querySelectorAll('[data-parallax]')].map(el => getComputedStyle(el).transform),
  }));
}

async function keyboardDialog(p) {
  const trigger = p.locator('.nav-actions [data-open-trial]');
  await trigger.focus();
  await p.keyboard.press('Enter');
  await p.waitForSelector('#trial-dialog[open] .dialog-close:focus');
  await p.keyboard.press('Tab');
  assert(await p.locator('#trial-track:focus').count());
  await p.keyboard.press('Escape');
  assert(await trigger.evaluate(el => el === document.activeElement));
}

try {
  const pkg = JSON.parse(await readFile('package.json'));
  assert.equal(pkg.dependencies.gsap,'3.14.2');
  assert.equal(pkg.dependencies.lenis,'1.3.30');
  assert.equal(pkg.dependencies['@oddbird/popover-polyfill'],'0.6.1');
  const general = await open(process.env.TP_TEST_PAGE || '/sample-page/');
  assert((await general.locator('main article h1').innerText()).length > 0);
  assert.equal(await general.locator('script[src*="/vendor/home.js"]').count(), 0);
  await skip(general);
  await keyboardDialog(general);
  await general.close();
  console.log('Standard page, keyboard skip and trial dialog passed');

  const fallback = await open('/', { javaScriptEnabled: false });
  assert(await fallback.locator('.hero__poster img').isVisible());
  assert.equal(await fallback.locator('.memorize-card:visible').count(),4);
  assert.equal(await fallback.locator('.testimonial-card:visible').count(),4);
  const target = await fallback.locator('.nav-actions [data-open-trial]').getAttribute('href');
  if (await fallback.locator('form[data-tp-trial-form]').count()) {
    assert.equal(target, new URL('/book-free-trial/',fallback.url()).href);
  } else {
    assert.match(target, /^https:\/\/wa\.me\//);
  }
  await fallback.close();

  for (const rtl of [false, true]) {
    const p = await open(rtl ? '/?tp_lang=ar' : '/', { blockPlayback: rtl });
    await p.waitForSelector('.pin-spacer');
    await p.waitForSelector('#preloader', { state: 'hidden' });
    if (rtl) await p.waitForSelector('.tp-blocked + .hero__poster img');
    await skip(p);
    const missing = await p.evaluate(() => [...document.links].filter(link => {
      const u = new URL(link.href);
      return u.origin === location.origin && u.hash && !document.getElementById(u.hash.slice(1));
    }).map(link => link.href));
    assert.deepEqual(missing, []);
    assert.equal(await p.locator('.memorize-card__bar').count(), 20);
    assert.equal(await p.locator('.footer-divider .footer-star').count(), 1);
    assert.match(await p.locator('.footer-ayah [lang="ar"]').innerText(), /[\u0600-\u06FF]/);
    assert.equal(await p.locator('[data-track]').count(),4);
    assert.match(await p.locator('#stats-heading').locator('..').locator('.section-eyebrow').innerText(),rtl ? /توضيحية/ : /sample/i);
    assert.match(await p.locator('#stories .section-eyebrow').innerText(),rtl ? /توضيحية/ : /sample/i);
    const start = await scroll(p, '#learn');
    assert.equal(new Set(start.layers).size,3);
    const next = await scroll(p, '#grow');
    assert(next.y > start.y && next.path > start.path, 'Spine and traveler must advance');
    assert(rtl ? next.x > 0 : next.x < 0, 'Incorrect track direction');
    const seconds = await p.locator('#cd-secs').textContent();
    await p.waitForFunction(value => document.querySelector('#cd-secs').textContent !== value, seconds);
    assert(parseFloat(await p.locator('#streak-ring-progress').evaluate(e => e.style.strokeDasharray)) > 0);
    const back = await scroll(p, '#learn');
    assert(Math.abs(back.x) < 1 && back.y < next.y && back.path < next.path, 'Journey must reverse');
    if (!rtl) {
      await scroll(p, '#impact');
      await p.waitForFunction(() => document.querySelector('.stat-value').textContent === '500+');
      assert.deepEqual(await p.locator('.stat-value').allTextContents(),figures);
      await scroll(p, '#stories');
      await p.locator('#marquee-pause-btn').focus();
      for (const state of ['paused','running']) {
        await p.keyboard.press('Space');
        assert.equal(await p.locator('.marquee-track').evaluate(e => getComputedStyle(e).animationPlayState),state);
      }
      await scroll(p, '.final-cta');
      assert(await p.locator('.final-cta__bg').evaluate(el => parseFloat(getComputedStyle(el).opacity) > 0.6));
      assert(await p.locator('.nav.is-scrolled').isVisible());
      await p.locator('.final-cta [data-open-trial]').click();
      await p.waitForSelector('#trial-dialog[open]');
      await p.keyboard.press('Escape');
      await scroll(p, '.hero');
      assert(await p.locator('.utility-bar').isVisible());
    }
    await p.emulateMedia({reducedMotion:'reduce'});
    await p.waitForSelector('html:not(.tp-animated)');
    assert.deepEqual(await p.locator('.stat-value').allTextContents(),figures);
    assert.equal(await p.locator('.pin-spacer').count(),0);
    assert(await p.locator('.hero__content').evaluate(e=>getComputedStyle(e).visibility==='visible'));
    await p.evaluate(() => Promise.all([...document.images].map(el => { el.loading='eager'; return el.decode(); })));
    const fonts = await p.evaluate(() => [...document.fonts].filter(f=>f.status==='loaded').map(f=>f.family));
    assert(fonts.includes('Amiri'));
    if (!rtl) assert(fonts.includes('Fraunces') && fonts.includes('Manrope'));
    console.log(rtl?'RTL':'LTR', 'scroll, motion, labels, links, fonts and images passed');
    await p.close();
  }
} finally {
  await browser.close();
  console.log('Console and network problems', problems);
}
assert.deepEqual(problems, []);
