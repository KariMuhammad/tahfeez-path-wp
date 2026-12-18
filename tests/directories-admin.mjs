import { chromium } from 'playwright';
import assert from 'node:assert/strict';
import { admin, base } from './local.mjs';

const browser = await chromium.launch();
try {
  const page = await admin(browser);
  const errors = [];
  page.on('pageerror', error => errors.push(error.message));
  page.on('dialog', dialog => dialog.accept());
  for (const [url, groups] of [
    ['admin.php?page=tp-plans', ['plans']],
    ['post-new.php?post_type=tp_teacher', ['pros']],
    ['post-new.php?post_type=tp_program', ['highlights', 'badges']],
  ]) {
    await page.goto(base + '/wp-admin/' + url);
    for (const key of groups) {
      const group = page.locator('[data-tp-repeater="' + key + '"]');
      const rows = group.locator('[data-tp-row]');
      const count = await rows.count();
      await group.locator('[data-tp-add]').click();
      await group.locator('[data-tp-add]').click();
      assert.equal(await rows.count(), count + 2);
      await rows.last().locator('input[type=text]').first().fill('Test item');
      await rows.last().locator('[data-tp-move="-1"]').click();
      const moved = rows.nth(count);
      assert.equal(await moved.locator('input[type=text]').first().inputValue(), 'Test item');
      await moved.locator('[data-tp-remove]').click();
      await rows.last().locator('[data-tp-remove]').click();
      assert.equal(await rows.count(), count);
      if (key === 'plans') {
        await group.locator('[data-tp-reset-plans]').click();
        assert.deepEqual(await group.locator('[data-tp-field=price]').evaluateAll(ns => ns.map(n => Number(n.value))), [45,60,75,88,100,110]);
        assert.equal(await group.locator('[data-tp-field=featured]:checked').count(), 2);
      }
    }
  }
  assert.deepEqual(errors, []);
  console.log('Plan and profile editors passed without publishing changes.');
} finally {
  await browser.close();
}
