import assert from 'node:assert/strict';
import { chromium } from 'playwright';
import { base } from './local.mjs';

const browser = await chromium.launch();
try {
  const page = await browser.newPage({ reducedMotion: 'reduce' });
  const errors = [];
  page.on('pageerror', error => errors.push(error.message));
  for (const lang of ['en', 'ar']) {
    for (const slug of ['teachers', 'programs']) {
      const prefix = base + '/' + lang + '/';
      const response = await page.goto(prefix + slug + '/');
      assert.equal(response.status(), 200);
      assert.equal(await page.locator('main h1').count(), 1);
      await page.evaluate(() => document.fonts.ready);
      for (const width of [1280, 768, 360]) {
        await page.setViewportSize({ width, height: 850 });
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - innerWidth);
        assert(overflow <= 1, [lang, slug, width, overflow].join(' '));
      }
      if (slug === 'teachers') {
        const ids = await page.locator('main > section').evaluateAll(nodes => nodes.map(node => node.id));
        assert.equal(ids[0], 'teachers-highlights');
        assert.equal(ids[ids.indexOf('teachers-directory') + 1], 'teachers-plans');
        const links = await page.locator('#teachers-plans a').evaluateAll(nodes => nodes.map(node => node.href));
        assert(links.length > 0);
        for (const href of links) assert.equal(href, prefix + 'book-free-trial/');
      } else {
        const cards = page.locator('#programs-catalog .tp-card');
        const links = await cards.evaluateAll(nodes => nodes.map(node => [...node.querySelectorAll('a')].map(a => a.href)));
        assert(links.length > 0);
        assert.equal(new Set(links.map(group => group[0])).size, links.length);
        for (const group of links) {
          assert(group.length >= 2);
          assert(group[0].startsWith(prefix + 'programs/'));
          assert.equal(new Set(group).size, 1);
        }
        await page.setViewportSize({ width: 1280, height: 850 });
        if (links.length > 1) {
          const widths = await cards.evaluateAll(nodes => nodes.map(node => node.offsetWidth));
          assert(widths.slice(1).every(width => width * 2 < widths[0]));
        }
      }
    }
  }
  assert.deepEqual(errors, []);
  console.log('English and Arabic directory layouts and links passed.');
} finally {
  await browser.close();
}
