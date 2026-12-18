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
function difference(a, b, skipTop = 0, excludeBox = null) {
  const leftPng = PNG.sync.read(a), rightPng = PNG.sync.read(b);
  const left = leftPng.data, right = rightPng.data;
  const width = leftPng.width;
  const height = leftPng.height;
  const startY = Math.max(0, skipTop);
  const ex = excludeBox ? {
    left: Math.max(0, Math.floor(excludeBox.x)),
    top: Math.max(0, Math.floor(excludeBox.y)),
    right: Math.min(width, Math.ceil(excludeBox.x + excludeBox.width)),
    bottom: Math.min(height, Math.ceil(excludeBox.y + excludeBox.height)),
  } : null;
  let n = 0;
  let pixels = 0;
  for (let y = startY; y < height; y++) {
    for (let x = 0; x < width; x++) {
      if (ex && x >= ex.left && x < ex.right && y >= ex.top && y < ex.bottom) continue;
      const i = (y * width + x) * 4;
      pixels++;
      if (Math.abs(left[i] - right[i]) + Math.abs(left[i + 1] - right[i + 1]) + Math.abs(left[i + 2] - right[i + 2]) > 45) n++;
    }
  }
  return pixels > 0 ? (100 * n / pixels).toFixed(2) : '0.00';
}
async function headerGeometry(page, label) {
  const info = await page.evaluate(() => {
    const shell = document.querySelector('.nav-shell').getBoundingClientRect();
    const utility = document.querySelector('.utility-bar').getBoundingClientRect();
    const nav = document.querySelector('.nav').getBoundingClientRect();
    const content = document.querySelector('.hero__content').getBoundingClientRect();
    const children = [...document.querySelectorAll('.nav-inner > *')]
      .map(el => el.getBoundingClientRect())
      .filter(r => r.width > 0)
      .sort((a, b) => a.left - b.left);
    const navOverlap = children.some((r, i) => i > 0 && r.left < children[i - 1].right - 1);
    return {
      height: shell.height,
      utilityNavGap: nav.top - utility.bottom,
      heroGap: content.top - shell.bottom,
      navOverlap,
    };
  });
  check(info.height > 0 && info.height <= 130, label + ' header height ' + info.height);
  check(info.utilityNavGap >= -1 && info.heroGap >= 0 && !info.navOverlap, label + ' header overlap ' + JSON.stringify(info));
}
async function heroLayout(page, width, rtl, label) {
  const info = await page.evaluate(() => {
    const shell = document.querySelector('.nav-shell').getBoundingClientRect();
    const main = document.querySelector('.hero__main').getBoundingClientRect();
    const cta = document.querySelector('.hero__cta').getBoundingClientRect();
    const panelEl = document.querySelector('.hero__panel');
    const panel = panelEl ? panelEl.getBoundingClientRect() : null;
    const hint = document.querySelector('.hero__scroll-hint').getBoundingClientRect();
    const panelForms = panelEl ? panelEl.querySelectorAll('form').length : 0;
    const panelCta = panelEl ? panelEl.querySelector('[data-open-trial]')?.getAttribute('href') || '' : '';
    return { shell, main, cta, panel, hint, panelForms, panelCta };
  });
  check(info.cta.bottom <= info.hint.top, label + ' scroll hint overlaps CTA');
  check(Boolean(info.panel && info.panel.width > 180 && info.panel.height > 120), label + ' missing hero panel');
  check(info.panelForms === 0, label + ' duplicate form in hero panel');
  check(Boolean(info.panelCta), label + ' missing hero panel booking link');
  if (!info.panel) return;
  check(info.panel.left >= -1 && info.panel.right <= width + 1, label + ' hero panel overflow');
  check(info.panel.top >= info.shell.bottom - 1, label + ' hero panel overlaps header');
  if (width >= 1024) {
    const sideOk = rtl
      ? info.panel.right <= info.main.left + 1
      : info.panel.left >= info.main.right - 1;
    check(sideOk, label + ' desktop hero panel not side-by-side: ' + JSON.stringify({ main: info.main, panel: info.panel }));
    const hintDisjoint = info.panel.bottom <= info.hint.top + 1 || info.panel.left >= info.hint.right - 1 || info.panel.right <= info.hint.left + 1;
    check(hintDisjoint, label + ' desktop hero panel overlaps scroll hint');
  } else {
    check(info.panel.top >= info.main.bottom - 1, label + ' mobile hero panel does not stack cleanly');
    check(info.panel.bottom <= info.hint.top + 1, label + ' mobile hero panel overlaps scroll hint');
  }
}
async function heroSubCheck(page, rtl, label) {
  const visible = await page.locator('.hero__sub').isVisible();
  const info = await page.evaluate(() => {
    const shell = document.querySelector('.nav-shell')?.getBoundingClientRect();
    const title = document.querySelector('.hero__title')?.getBoundingClientRect();
    const subEl = document.querySelector('.hero__sub');
    const sub = subEl ? subEl.getBoundingClientRect() : null;
    const chips = (document.querySelector('.hero__chips-wrap') || document.querySelector('.hero__chips'))?.getBoundingClientRect();
    const style = subEl ? getComputedStyle(subEl) : null;
    return {
      shell,
      title,
      sub,
      chips,
      viewportWidth: innerWidth,
      text: (subEl?.textContent || '').trim(),
      visibility: style?.visibility || '',
      opacity: style ? parseFloat(style.opacity) : 0,
    };
  });
  check(visible && info.visibility === 'visible' && info.opacity > 0 && Boolean(info.sub && info.sub.width > 0 && info.sub.height > 0), label + ' hero sub not visible');
  check(Boolean(info.sub && info.sub.left >= -1 && info.sub.right <= info.viewportWidth + 1), label + ' hero sub overflow');
  check(info.text.length >= 20, label + ' hero sub text too short: ' + info.text);
  if (rtl) {
    check(/[\u0600-\u06FF]{3,}/.test(info.text), label + ' hero sub missing Arabic text: ' + info.text);
    check(!/(مجازين|مجازون|مجاز|الأزهر|موثوق|معتمد|إجازة|سند)/.test(info.text), label + ' hero sub contains vetting claim: ' + info.text);
  } else {
    check(/[A-Za-z]{4,}/.test(info.text) && !/[\u0600-\u06FF]/.test(info.text), label + ' hero sub not English text: ' + info.text);
    check(!/\b(vetted|scholar|scholars|certified|azhar|ijazah|sanad|verified|accredited)\b/i.test(info.text), label + ' hero sub contains vetting claim: ' + info.text);
  }
  if (info.sub && info.shell && info.title && info.chips) {
    check(info.sub.top >= info.shell.bottom - 1, label + ' hero sub overlaps header');
    check(info.sub.top >= info.title.bottom - 1, label + ' hero sub overlaps heading');
    check(info.sub.bottom <= info.chips.top + 1, label + ' hero sub overlaps chips');
  } else {
    check(false, label + ' missing hero sub layout elements');
  }
}
async function sectionCadence(page, label) {
  const info = await page.evaluate(() => {
    const sections = [];
    const main = document.getElementById('main-content');
    if (!main) return { keys: [], rects: [], overflow: [], hasAbout: false, placementForms: 0 };
    for (const child of main.children) {
      if (child.classList.contains('journey')) {
        for (const inner of child.children) {
          if (inner.classList.contains('journey-spine')) continue;
          sections.push(inner);
        }
      } else if (!child.classList.contains('tp-editor-content')) {
        sections.push(child);
      }
    }
    const keys = sections.map(el => el.id || (el.classList.contains('hero') ? 'hero' : (el.classList.contains('final-cta') ? 'final-cta' : el.className)));
    const rects = sections.map(el => {
      const r = el.getBoundingClientRect();
      return { top: r.top, bottom: r.bottom, width: r.width, height: r.height };
    });
    const overflow = sections.filter(el => el.scrollWidth > el.clientWidth + 1).map(el => el.id || el.className);
    const hasAbout = Boolean(document.querySelector('#learn .tp-about-link')?.getAttribute('href'));
    const placementForms = document.querySelectorAll('#placement form').length;
    return { keys, rects, overflow, hasAbout, placementForms };
  });
  const hasArticles = info.keys.includes('articles');
  const expected = ['hero', 'quick-access', 'learn', 'programs', 'memorize', 'onboarding', 'teachers', 'grow', 'impact', 'stories', ...(hasArticles ? ['articles'] : []), 'pricing', 'placement', 'faq', 'final-cta'];
  assert.deepEqual(info.keys, expected, label + ' section cadence mismatch');
  check(info.hasAbout, label + ' Learn missing About link');
  check(info.placementForms === 0, label + ' duplicate form in placement section');
  check(info.overflow.length === 0, label + ' section overflow ' + JSON.stringify(info.overflow));
  for (let i = 0; i < info.rects.length; i++) {
    check(info.rects[i].height > 0 && info.rects[i].width > 0, label + ' invisible section ' + info.keys[i]);
    if (i > 0) {
      check(info.rects[i].top > info.rects[i - 1].top, label + ' non-monotonic section order at ' + info.keys[i]);
    }
  }
}
async function dimensions(page, label) {
  const result = await page.evaluate(() => {
    const bad = [...document.querySelectorAll('.nav-inner > *, .hero__main, .hero__panel, .quick-card, .tp-home-card, .tp-home-step, .tp-home-benefit, .memorize-card, .widget-card, .stats-grid > *, .marquee-group:first-child .testimonial-card, .tp-home-plan, .tp-home-guarantee, .tp-home-placement__card, .tp-home-faq')].filter(el => {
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
    const hideHeroSubStyle = '.hero__sub { visibility: hidden !important; }';
    await p.goto('https://reference.test/');
    await capture(p, 'ref-'+w);
    const ref = w >= 1024 ? await p.screenshot({ animations: 'disabled', style: hideHeroSubStyle }) : null;
    await p.goto(base);
    await p.waitForSelector('html.tp-enhanced');
    await capture(p, 'wp-'+w);
    if (w >= 1024) {
      const img = await p.screenshot({ animations: 'disabled', style: hideHeroSubStyle });
      const box = await p.locator('.hero__panel').boundingBox();
      const mask = box ? { x: box.x - 12, y: box.y - 12, width: box.width + 24, height: box.height + 24 } : null;
      const delta = difference(ref, img, 130, mask);
      console.log(w, 'hero difference % (excluding placement panel)', delta);
      check(Number(delta)<1, 'Unexpected hero difference at '+w);
    }
    await headerGeometry(p, 'en '+w);
    await heroLayout(p, w, false, 'en '+w);
    await heroSubCheck(p, false, 'en '+w);
    await sectionCadence(p, 'en '+w);
    await dimensions(p, 'en '+w);
    for (const [selector, count] of [['.quick-card',8],['.memorize-card',4],['.widget-card',4],['.stat-value',4],['#journey-svg',1],['#traveler',1]]) assert.equal(await p.locator(selector).count(), count);
    if (w===390) {
      await p.click('.menu-button');
      await p.waitForSelector('#site-menu:popover-open');
      await p.locator('.menu-button[aria-expanded="true"]').waitFor();
      assert.equal(await p.getAttribute('.menu-button', 'aria-expanded'), 'true');
      await p.locator('#site-menu summary', { hasText: 'Programs' }).click();
      await p.locator('#site-menu details[open] summary', { hasText: 'Programs' }).waitFor();
      assert.equal(await p.locator('#site-menu details[open] summary').textContent().then(s => s.trim()), 'Programs');
      await p.locator('#site-menu summary', { hasText: 'Resources' }).click();
      await p.locator('#site-menu details[open] summary', { hasText: 'Resources' }).waitFor();
      assert.equal(await p.locator('#site-menu details[open] summary').textContent().then(s => s.trim()), 'Resources');
      await p.keyboard.press('Escape');
      await p.locator('#site-menu').waitFor({state:'hidden'});
      assert.equal(await p.locator('#site-menu:popover-open').count(),0);
      await p.locator('.menu-button[aria-expanded="false"]').waitFor();
      assert.equal(await p.getAttribute('.menu-button', 'aria-expanded'), 'false');
      await p.click('[data-track="Tajweed"]');
      assert.equal(await p.textContent('#hero-selected-track'), 'Tajweed');
      await p.click('.hero__panel [data-open-trial]');
      await p.waitForSelector('#trial-dialog[open]');
      assert.equal(await p.inputValue('#trial-track'), 'Tajweed');
      await p.keyboard.press('Escape');
      check(await p.locator('.hero__panel [data-open-trial]').evaluate(e => e === document.activeElement), 'hero panel dialog focus');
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
    if (w === 1366) {
      const resourcesSummary = p.locator('#site-menu summary', { hasText: 'Resources' });
      await resourcesSummary.focus();
      await p.keyboard.press('Enter');
      assert.equal(await p.locator('#site-menu details[open] summary').textContent().then(s => s.trim()), 'Resources');
      await p.keyboard.press('Escape');
      assert.equal(await p.locator('#site-menu details[open]').count(), 0);
      assert(await resourcesSummary.evaluate(el => el === document.activeElement));
    }
    assert.equal(await p.textContent('#lang-toggle'), 'AR');
    assert.deepEqual(
      await p.locator('#site-menu .site-menu__list > li > a, #site-menu .site-menu__list > li > details > summary').evaluateAll(els => els.map(el => el.textContent.trim())),
      ['Home', 'About', 'Programs', 'Teachers', 'Pricing', 'Resources', 'Contact']
    );
    assert.equal(
      await p.locator('#site-menu .site-menu__list > li').nth(2).locator('.nav-submenu a').first().textContent().then(s => s.trim()),
      'All Programs'
    );
    assert.deepEqual(
      await p.locator('#site-menu .site-menu__list > li').nth(5).locator('.nav-submenu a').evaluateAll(els => els.map(el => el.textContent.trim())),
      ['Educational Library', 'Digital Mushaf', 'FAQ', 'Blog', 'Reviews']
    );
    await p.click('#lang-toggle');
    await p.waitForSelector('html[dir=rtl].tp-enhanced');
    assert.equal(await p.textContent('#lang-toggle'), 'EN');
    assert.deepEqual(
      await p.locator('#site-menu .site-menu__list > li > a, #site-menu .site-menu__list > li > details > summary').evaluateAll(els => els.map(el => el.textContent.trim())),
      ['الرئيسية', 'عن الأكاديمية', 'البرامج', 'المعلمون', 'الأسعار', 'المصادر', 'تواصل معنا']
    );
    assert.equal(
      await p.locator('#site-menu .site-menu__list > li').nth(2).locator('.nav-submenu a').first().textContent().then(s => s.trim()),
      'جميع البرامج'
    );
    assert.deepEqual(
      await p.locator('#site-menu .site-menu__list > li').nth(5).locator('.nav-submenu a').evaluateAll(els => els.map(el => el.textContent.trim())),
      ['المكتبة التعليمية', 'المصحف الرقمي', 'الأسئلة الشائعة', 'المدونة', 'آراء الطلاب']
    );
    assert.match(await p.textContent('h1'),/القرآن/);
    await capture(p,'ar-'+w);
    await headerGeometry(p, 'ar ' + w);
    await heroLayout(p, w, true, 'ar ' + w);
    await heroSubCheck(p, true, 'ar ' + w);
    await sectionCadence(p, 'ar ' + w);
    await dimensions(p, 'ar '+w);
    await p.close();
  }
  const fallback = await pageFor(1366,768,'no-preference',false);
  await fallback.goto(base);
  check(!(await fallback.isVisible('#preloader')) && await fallback.isVisible('h1'),'no JS fallback');
  check(await fallback.isVisible('.hero__panel'), 'no JS hero panel visible');
  const panelHref = await fallback.locator('.hero__panel [data-open-trial]').getAttribute('href');
  if (await fallback.locator('form[data-tp-trial-form]').count()) {
    assert.equal(panelHref, new URL('/en/book-free-trial/', fallback.url()).href);
  } else {
    assert.match(panelHref, /^https:\/\/wa\.me\//);
  }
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
  for (const [id,cls] of [['learn','is-cream-scrolled'],['impact','is-scrolled'],['stories','is-cream-scrolled'],['pricing','is-cream-scrolled'],['placement','is-scrolled'],['faq','is-cream-scrolled']]) {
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
