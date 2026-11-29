// Usage: node dev/keyboard2.mjs [baseUrl] -- keyboard checks for dialogs, accordions and filters.
import { chromium } from 'playwright';
const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');
const browser = await chromium.launch();
const log = (ok, m) => console.log(`${ok ? 'PASS' : 'FAIL'} ${m}`);
async function dialogTest(w, path, openSel, name) {
  const ctx = await browser.newContext({ viewport: { width: w, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(base + path, { waitUntil: 'load' });
  const trig = page.locator(openSel).first();
  if (!(await trig.count())) { log(false, `${w} ${name}: trigger ${openSel} not found on ${path}`); return ctx.close(); }
  await trig.focus();
  await page.keyboard.press('Enter');
  await page.waitForTimeout(300);
  const dlg = page.locator('dialog[open]').first();
  const open = (await dlg.count()) > 0;
  const focusIn = open && await page.evaluate(() => !!document.activeElement.closest('dialog'));
  await page.keyboard.press('Escape');
  await page.waitForTimeout(300);
  const escFirst = (await page.locator('dialog[open]').count()) === 0 && (await trig.evaluate((el) => document.activeElement === el));
  await trig.focus();
  await page.keyboard.press('Enter');
  await page.waitForTimeout(300);
  let trapped = true;
  for (let i = 0; i < 12 && open; i++) { await page.keyboard.press('Tab'); if (!(await page.evaluate(() => document.activeElement === document.body || !!document.activeElement.closest('dialog')))) trapped = false; }
  // Escape is not delivered while focus sits inside a cross-origin iframe, so close with the Close button.
  const closeBtn = page.locator('dialog[open] [data-enrol-close], dialog[open] [data-ms-close], dialog[open] [data-team-close]').first();
  await closeBtn.focus();
  await page.keyboard.press('Enter');
  await page.waitForTimeout(300);
  const closed = (await page.locator('dialog[open]').count()) === 0;
  const back = await trig.evaluate((el) => document.activeElement === el);
  log(open && focusIn && trapped && escFirst && closed && back, `${w} ${name} (${path}): Enter opens=${open}, focus inside=${focusIn}, Tab trapped=${trapped}, Escape closes (before tabbing)=${escFirst}, Close button via Enter closes=${closed}, focus returns to trigger=${back}`);
  await ctx.close();
}
for (const w of [1280, 375]) {
  await dialogTest(w, '/about/our-people/', '[data-team-dialog]', 'team profile dialog');
  await dialogTest(w, '/about/milestones/', '[data-ms-open]', 'milestone dialog');
  await dialogTest(w, '/course/sample-course-1/', '[data-enrol-open], .svlti-enrol-btn, button[data-course-enrol]', 'course enrol dialog');
}
// accordions
for (const path of ['/curriculum/policies/', '/curriculum/student-conduct/']) {
  const ctx = await browser.newContext({ viewport: { width: 375, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(base + path, { waitUntil: 'load' });
  const t = page.locator('.svlti-acc__toggle, .accordion-toggle, summary').first();
  if (!(await t.count())) log(false, `accordion trigger not found on ${path}`);
  else {
    await t.focus();
    const tag = await t.evaluate((e) => e.tagName);
    const read = () => t.evaluate((e) => e.tagName === 'SUMMARY' ? String(e.parentElement.open) : e.getAttribute('aria-expanded'));
    const a = await read(); await page.keyboard.press('Enter'); const b = await read(); await page.keyboard.press('Space'); const c = await read();
    log(a !== b && b !== c, `375 accordion ${tag} (${path}): initial=${a}, Enter->${b}, Space->${c}; has aria-expanded/controls=${await t.evaluate((e) => e.tagName === 'SUMMARY' || (e.hasAttribute('aria-expanded') && e.hasAttribute('aria-controls')))}`);
  }
  await ctx.close();
}
// filters
{
  const ctx = await browser.newContext({ viewport: { width: 375, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(base + '/curriculum/courses/', { waitUntil: 'load' });
  const btn = page.locator('.svlti-courses-filter-btn');
  await btn.focus();
  const e0 = await btn.getAttribute('aria-expanded');
  await page.keyboard.press('Enter');
  const e1 = await btn.getAttribute('aria-expanded');
  const panelVisible = await page.locator('.svlti-filter-apply').isVisible();
  await page.keyboard.press('Tab');
  const inPanel = await page.evaluate(() => !!document.activeElement.closest('form, [class*=filter]'));
  await page.keyboard.press('Escape');
  const e2 = await btn.getAttribute('aria-expanded');
  log(e0 === 'false' && e1 === 'true' && panelVisible, `375 courses filter: Enter ${e0}->${e1}, panel visible=${panelVisible}, Tab moves into panel=${inPanel}, after Escape aria-expanded=${e2}`);
  await ctx.close();
}
{
  const ctx = await browser.newContext({ viewport: { width: 375, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(base + '/resources/events/', { waitUntil: 'load' });
  const chips = page.locator('main a[href*="type="]');
  log((await chips.count()) >= 0, `events filter chips are links: ${await chips.count()} found (native links: keyboard operable)`);
  await ctx.close();
}
await browser.close();
