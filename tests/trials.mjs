import assert from 'node:assert/strict';
import { chromium } from 'playwright';
import { execFileSync } from 'node:child_process';
import { base, admin, mail } from './local.mjs';

const tag = 'tp-test-' + Date.now();
const email = tag + '@example.test';
const second = tag + '-ar@example.test';
const failed = tag + '-failure@example.test';
const endpoint = base + '/wp-admin/admin-post.php';
const queue = base + '/wp-admin/admin.php?page=tp-trials';
const cli = code => execFileSync('docker', ['compose','run','--rm','--no-deps','-T','cli','eval-file','-'],{
  input: '<?php global $wpdb; $table = $wpdb->prefix . "tp_trials"; if (!defined("WP_CLI") || home_url() !== "'+base+'" || !file_exists(WPMU_PLUGIN_DIR."/local-mail.php")) {throw new Exception("Local mail fixture required");} ' + code,
  encoding:'utf8'
}).trim();
// Only clear the Docker test client's rate-limit window on this isolated local stack.
const service = execFileSync('docker',['compose','ps','-q','wordpress'],{encoding:'utf8'}).trim();
const gateway = execFileSync('docker',['inspect','--format','{{range .NetworkSettings.Networks}}{{.Gateway}}{{end}}',service],{encoding:'utf8'}).trim();
assert.match(gateway,/^[0-9.]+$/);
const reset = 'foreach (["'+gateway+'","192.0.2.29"] as $ip) delete_transient("tp_trial_rl_".substr(hash_hmac("sha256",$ip,wp_salt("nonce")),0,32));';
const browser = await chromium.launch();
const post = async (p,data) => {
  const res = await p.request.post(endpoint,{form:data,maxRedirects:0});
  assert.equal(res.status(),302);
  return new URL(res.headers().location);
};
const values = loc => loc.evaluate(el=>Object.fromEntries(new FormData(el)));
const rowFor = (a,addr) => a.locator('tbody tr').filter({hasText:addr});
try {
  cli(reset + 'if (!get_option("tp_schema_version")) throw new Exception("Plugin not active");');
  const before = (await mail()).total;
  const p = await browser.newPage({reducedMotion:'reduce',timezoneId:'America/New_York'});
  p.setDefaultTimeout(12000);
  const errors = [];
  p.on('pageerror',e=>errors.push(e.message));
  await p.goto(base+'/');
  await p.click('[data-track="Juz Amma"]');
  await p.click('.nav-actions [data-open-trial]');
  const form = p.locator('#trial-dialog form.trial-form');
  assert.equal(await form.locator('[name=track]').inputValue(),'Juz Amma');
  assert.equal(await form.locator('[name=timezone]').inputValue(),'America/New_York');
  await form.locator('[name=preference]').selectOption('female');
  await form.locator('[name=minutes][value="45"]').check();
  await form.locator('[name=name]').fill('Trial Fixture');
  await form.locator('[name=email]').fill(email);
  await form.locator('[name=phone]').fill('+1 202 555 0136');
  await form.locator('[name=preferred_local]').fill('2030-01-04T12:30');
  await form.locator('[name=privacy]').check();
  const link = new URL(await form.locator('#tp-trial-contact').getAttribute('href'));
  assert.equal(link.hostname,'wa.me');
  assert.match(link.searchParams.get('text'),/Juz Amma/);
  assert.match(link.searchParams.get('text'),/Female/);
  assert.doesNotMatch(link.searchParams.get('text'),/example\.test|Fixture|555/);
  const data = await values(form);
  for (const [change,expected] of [[{tp_trial_nonce:''},'nonce_failed'],[{tp_website:'trap'},'invalid'],[{minutes:'45abc',timezone:'invalid'},'invalid']]) {
    const url = await post(p,{...data,...change});
    assert.equal(url.searchParams.get('tp_result'),expected);
    assert(!url.href.includes('example'));
    if (change.minutes) {
      await p.goto(url.href);
      assert.equal(await p.inputValue('main [name=email]'),email);
      assert(await p.locator('main [aria-invalid=true]').count() >= 2);
      await p.goto(base+'/');
      await p.click('.nav-actions [data-open-trial]');
      for(const key of ['name','email','phone','preferred_local']) await form.locator('[name='+key+']').fill(data[key]);
      await form.locator('[name=track]').selectOption(data.track);
      await form.locator('[name=preference]').selectOption(data.preference);
      await form.locator('[name=minutes][value="45"]').check();
      await form.locator('[name=privacy]').check();
    }
  }
  assert.equal((await mail()).total,before);
  await form.locator('[type=submit]').click();
  if (!p.url().includes('tp_result=saved')) {
    console.log('Booking response',p.url(),errors,await p.locator('.tp-trial-notice:visible,.tp-field-error:visible').allInnerTexts(),
      await p.locator('#trial-dialog input:invalid').evaluateAll(es=>es.map(e=>[e.name,e.validationMessage])));
  }
  await p.waitForSelector('main .tp-trial-notice--saved',{timeout:4000});
  assert(!p.url().includes('example'));
  const dup = await post(p,data);
  assert.equal(dup.searchParams.get('tp_result'),'duplicate');
  assert.equal((await mail()).total,before+2);
  await p.goto(base+'/book-free-trial/?tp_result=saved');
  assert.equal(await p.locator('main .tp-trial-notice--saved').count(),0);
  console.log('Modal, WhatsApp, validation, duplicate prevention and two messages passed');

  const a = await admin(browser);
  await a.goto(queue);
  const row = rowFor(a,email);
  assert.match(await row.innerText(),/America\/New_York/);
  assert.match(await row.innerText(),/45/);
  const update = await values(row.locator('form').filter({has:a.locator('[name=next_status]')}));
  const illegal = await post(a,{...update,next_status:'completed'});
  assert.equal(illegal.searchParams.get('tp_notice'),'invalid_transition');
  await row.locator('[name=appointment_local]').fill('2030-01-05T14:15');
  await row.locator('[name=next_status][value=confirmed]').click();
  await a.waitForURL(/tp_notice=confirmed_sent/);
  assert.equal((await mail()).total,before+3);
  await row.locator('[name=next_status][value=completed]').click();
  await a.waitForURL(/tp_notice=status_updated/);
  assert.match(await row.innerText(),/Completed/);
  assert.equal((await mail()).total,before+3);
  console.log('Staff confirmation, invalid transitions, follow-up and confirmation mail passed');

  const noJS = await browser.newPage({ javaScriptEnabled:false });
  await noJS.goto(base+'/ar/book-free-trial/');
  const f = noJS.locator('main form.trial-form');
  await f.locator('[name=track]').selectOption('Full Hifz');
  await f.locator('[name=name]').fill('طلب تجريبي');
  await f.locator('[name=email]').fill(second);
  await f.locator('[name=timezone]').selectOption('Africa/Cairo');
  await f.locator('[name=privacy]').check();
  await f.locator('[type=submit]').click();
  await noJS.waitForSelector('main .tp-trial-notice--saved',{timeout:10000});
  assert.match(noJS.url(),/\/ar\/book-free-trial\//);
  const received = await mail();
  assert.equal(received.total,before+5);
  assert(received.messages.some(m=>m.To[0].Address===second && /استلمنا/.test(m.Subject)));
  assert(received.messages.some(m=>m.To[0].Address===email && /confirmed/.test(m.Subject)));
  console.log('Arabic booking without JavaScript and localized mail passed');

  const result = cli('$_SERVER["REQUEST_METHOD"]="POST"; $_SERVER["REMOTE_ADDR"]="192.0.2.29"; $_POST = ["tp_trial_nonce"=>wp_create_nonce("tp_trial_submit"),"name"=>"Trial Retry","email"=>"'+failed+'","timezone"=>"UTC","privacy"=>"1","minutes"=>"30","track"=>"Beginner","preference"=>"any"]; add_filter("pre_wp_mail","__return_false"); add_filter("wp_redirect",function($url){echo $url;exit;},PHP_INT_MIN); TahfeezPath\\Core\\handle_trial_submission();');
  assert.match(result,/tp_result=saved_mail_failed/);
  await p.goto(result);
  await p.waitForSelector('.tp-trial-notice--saved_mail_failed');
  await a.goto(queue);
  const retry = rowFor(a,failed);
  for(const key of ['applicant','admin']) {
    const button = retry.locator('[name=mail_type][value='+key+']');
    await button.click();
    await a.waitForSelector('.notice-success');
    assert.equal(await button.count(),0);
  }
  assert.equal((await mail()).total,before+7);
  const stored = JSON.parse(cli('echo wp_json_encode($wpdb->get_row($wpdb->prepare("SELECT preferred_utc,appointment_utc,status,confirmation_mail FROM $table WHERE email=%s","'+email+'")));'));
  assert.deepEqual(stored,{preferred_utc:'2030-01-04 17:30:00',appointment_utc:'2030-01-05 19:15:00',status:'completed',confirmation_mail:'sent'});
  assert.deepEqual(errors,[]);
  console.log('Failure notice, both retries, UTC persistence and browser checks passed');
} finally {
  await browser.close();
  cli(reset + 'foreach(["'+email+'","'+second+'","'+failed+'"] as $addr) $wpdb->delete($table,["email"=>$addr],["%s"]);');
}
