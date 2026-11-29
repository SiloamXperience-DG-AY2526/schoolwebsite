// Usage: node dev/js-behaviour.mjs [baseUrl]
// Clicks through the theme's JavaScript features (filters, accordions, tabs, dialogs)
// and records console errors on every sitemap page. Pages that 404 are skipped, so
// optional checks (templates not used by a live page) only run when a page exists:
//   /e03-join/ (template join-us), /e03-ann/ (announcements-to-parents),
//   /e03-hl/ (expanded-blog-project), /guiding/ (page-guiding).
// The course dialog check needs a course with registration open (see dev/blueprint-a11y.json).
import { chromium } from 'playwright';

const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');
const results = [];
const consoleErrors = [];

function check(name, ok, detail = '') {
  results.push({ name, ok: !!ok, detail });
  console.log(`${ok ? 'PASS' : 'FAIL'} ${name}${detail ? ' (' + detail + ')' : ''}`);
}

async function sitemapPaths() {
  const found = new Set(['/']);
  const queue = [base + '/wp-sitemap.xml'];
  while (queue.length) {
    const r = await fetch(queue.shift());
    if (!r.ok) continue;
    for (const m of (await r.text()).matchAll(/<loc>([^<]+)<\/loc>/g)) {
      const u = m[1].trim();
      if (/\.xml(\?.*)?$/.test(u)) queue.push(u);
      else found.add(new URL(u).pathname);
    }
  }
  return [...found];
}

const browser = await chromium.launch();

async function open(path, width = 1280) {
  const page = await browser.newPage({ viewport: { width, height: 900 } });
  // Errors are buffered until the page is known to exist, so skipped (404) optional
  // pages don't count as console errors.
  const pending = [];
  let live = false;
  const log = (msg) => (live ? consoleErrors : pending).push(`${path} @${width}: ${msg}`);
  page.on('console', (m) => { if (m.type() === 'error') log(m.text()); });
  page.on('pageerror', (e) => log(e.message));
  const res = await page.goto(base + path, { waitUntil: 'load' });
  if (!res || res.status() !== 200) { await page.close(); return null; }
  live = true;
  consoleErrors.push(...pending);
  return page;
}

const visible = (page, sel) => page.locator(sel).first().isVisible();
const attr = (page, sel, a) => page.locator(sel).first().getAttribute(a);

for (const width of [375, 1280]) {
  const w = `@${width}`;

  // Course catalogue filter dropdown.
  let page = await open('/curriculum/courses/', width);
  if (page) {
    const btn = '#svlti-courses-filter-btn', panel = '#svlti-courses-filter-panel';
    await page.click(btn);
    check(`courses filter opens ${w}`, (await visible(page, panel)) && (await attr(page, btn, 'aria-expanded')) === 'true');
    const all = page.locator('#svlti-pillar-all');
    const first = page.locator('#svlti-courses-filter-form input[name="pillar[]"]').first();
    await first.check();
    check(`courses: ticking a subject unticks All ${w}`, !(await all.isChecked()));
    await first.uncheck();
    check(`courses: unticking the last subject re-ticks All ${w}`, await all.isChecked());
    await page.keyboard.press('Escape');
    const focused = await page.evaluate(() => document.activeElement && document.activeElement.id);
    check(`courses: Esc closes and returns focus ${w}`, !(await visible(page, panel)) && focused === 'svlti-courses-filter-btn');
    await page.click(btn);
    await page.mouse.click(5, 880);
    check(`courses: outside click closes ${w}`, !(await visible(page, panel)));
    await page.click(btn);
    const slug = await first.getAttribute('value');
    await first.check();
    await Promise.all([page.waitForNavigation(), page.click('.svlti-filter-apply')]);
    check(`courses: Apply submits the subject ${w}`, decodeURIComponent(page.url()).includes(`pillar[]=${slug}`), page.url());
    await page.close();
  } else check(`courses page loads ${w}`, false);

  // Single course: tabs and enrol dialog.
  page = await open('/course/sample-course-1/', width);
  if (page) {
    const tabs = page.locator('#svlti-course-tabs [role="tab"]');
    const n = await tabs.count();
    check(`course tabs built ${w}`, n > 1 && (await visible(page, '#svlti-course-tabs [data-tab-list]')), `${n} tabs`);
    if (n > 1) {
      await tabs.nth(1).click();
      const p0 = await tabs.nth(0).getAttribute('aria-controls');
      const p1 = await tabs.nth(1).getAttribute('aria-controls');
      check(`course tab click switches panel ${w}`, (await page.locator('#' + p1).isVisible()) && !(await page.locator('#' + p0).isVisible()));
      await page.keyboard.press('ArrowRight');
      check(`course tab ArrowRight moves ${w}`, (await tabs.nth(n > 2 ? 2 : 0).getAttribute('aria-selected')) === 'true');
    }
    const trigger = page.locator('[data-enrol-open]').first();
    if (await trigger.count()) {
      await trigger.click();
      const dialog = page.locator('dialog.svlti-enrol-dialog, dialog[id^="svlti-enrol-"]').first();
      check(`course enrol dialog opens ${w}`, await dialog.evaluate((d) => d.open));
      await page.keyboard.press('Escape');
      const back = await page.evaluate(() => document.activeElement && document.activeElement.hasAttribute('data-enrol-open'));
      check(`course enrol dialog Esc closes, focus returns ${w}`, !(await dialog.evaluate((d) => d.open)) && back);
    } else check(`course enrol dialog (no open course, skipped) ${w}`, true);
    await page.close();
  }

  // Shared accordion (Policies).
  for (const path of ['/curriculum/policies/', '/e03-ann/']) {
    page = await open(path, width);
    if (!page) continue;
    const toggles = page.locator('.svlti-acc__toggle');
    if ((await toggles.count()) < 2) { check(`accordion on ${path} ${w}`, false, 'fewer than 2 items'); await page.close(); continue; }
    await toggles.nth(0).click();
    const panel0 = '#' + (await toggles.nth(0).getAttribute('aria-controls'));
    check(`accordion ${path} opens ${w}`, (await toggles.nth(0).getAttribute('aria-expanded')) === 'true' && (await page.locator(panel0).isVisible()));
    await toggles.nth(1).click();
    check(`accordion ${path} one open at a time ${w}`, (await toggles.nth(0).getAttribute('aria-expanded')) === 'false' && !(await page.locator(panel0).isVisible()));
    await page.close();
  }

  // Blog highlights filter.
  page = await open('/e03-hl/?highlight[]=reflections', width);
  if (page) {
    await page.click('#svlti-hl-filter-btn');
    check(`highlights filter opens ${w}`, await visible(page, '#svlti-hl-filter-form'));
    const all = page.locator('#svlti-hl-all');
    check(`highlights: All unticked when a filter is active ${w}`, !(await all.isChecked()));
    await all.check();
    check(`highlights: All clears options ${w}`, (await page.locator('#svlti-hl-filter-form input[name="highlight[]"]:checked').count()) === 0);
    await Promise.all([page.waitForNavigation(), page.click('[data-svlti-filter-clear]')]);
    check(`highlights: Clear drops the query ${w}`, !page.url().includes('highlight'), page.url());
    await page.close();
  }

  // Join Us category pills.
  page = await open('/e03-join/', width);
  if (page) {
    const allPill = page.locator('[data-svlti-pill-filter="all"]');
    const teach = page.locator('[data-svlti-pill-filter="teaching"]');
    await teach.click();
    check(`join pills: category on, All off ${w}`, (await teach.getAttribute('aria-pressed')) === 'true' && (await allPill.getAttribute('aria-pressed')) === 'false');
    await teach.click();
    check(`join pills: none left reverts to All ${w}`, (await allPill.getAttribute('aria-pressed')) === 'true');
    await page.close();
  }

  // Guiding template tabs and resource accordion.
  page = await open('/guiding/', width);
  if (page) {
    await page.click('.course-tab-btn[data-tab="resources"]');
    check(`guiding tab switch ${w}`, (await visible(page, '[data-content="resources"]')) && !(await visible(page, '[data-content="about"]')));
    const header = page.locator('.resource-accordion-header').first();
    const content = page.locator('.resource-accordion-item').first().locator('.resource-accordion-content');
    const before = await content.isVisible();
    await header.click();
    check(`guiding resource accordion toggles ${w}`, (await content.isVisible()) !== before);
    await page.close();
  }
}

// Console errors on every page.
const paths = [...(await sitemapPaths()), '/e03-join/', '/e03-ann/', '/e03-hl/', '/guiding/'];
for (const path of paths) {
  const page = await open(path, 1280);
  if (page) await page.close();
}
check(`console clean on ${paths.length} pages`, consoleErrors.length === 0, consoleErrors.slice(0, 10).join(' | '));

await browser.close();
const failed = results.filter((r) => !r.ok).length;
console.log(`\n${results.length - failed}/${results.length} passed`);
process.exit(failed ? 1 : 0);
