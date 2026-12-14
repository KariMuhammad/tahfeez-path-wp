import { readFileSync } from 'node:fs';
import assert from 'node:assert/strict';

export const base = 'http://localhost:8080';
export const mail = async () => (await fetch('http://127.0.0.1:8025/api/v1/messages?limit=100')).json();

export async function admin(browser) {
  const page = await browser.newPage({ reducedMotion: 'reduce' });
  page.setDefaultTimeout(15000);
  await page.goto(base + '/wp-login.php');
  assert.equal(new URL(page.url()).origin, base);
  await page.fill('#user_login', 'tpadmin');
  await page.fill('#user_pass', readFileSync('.env', 'utf8').match(/^ADMIN_PASSWORD=(\w+)/m)[1]);
  await page.click('#wp-submit');
  await page.waitForSelector('#wpadminbar');
  return page;
}
