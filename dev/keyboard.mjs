// Usage: node dev/keyboard.mjs [baseUrl]  -- keyboard-only checks (skip link, header dropdowns, mobile menu, focus ring on every tab stop).
import { chromium } from 'playwright';
const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');
const out = [];
const log = (ok, msg) => { out.push(`${ok ? 'PASS' : 'FAIL'} ${msg}`); console.log(out.at(-1)); };
const browser = await chromium.launch();
const desc = (page) => page.evaluate(() => { const e = document.activeElement; return e ? `${e.tagName.toLowerCase()}${e.id ? '#' + e.id : ''}.${(e.className && e.className.toString().split(' ')[0]) || ''} "${(e.getAttribute('aria-label') || e.textContent || '').trim().slice(0, 30)}"` : 'none'; });
const ring = (page) => page.evaluate(() => { const e = document.activeElement; if (!e || e === document.body) return true; const s = getComputedStyle(e); const o = parseFloat(s.outlineWidth) > 0 && s.outlineStyle !== 'none'; const b = s.boxShadow && s.boxShadow !== 'none'; return o || b; });

for (const [w, paths] of [[1280, ['/', '/curriculum/courses/', '/curriculum/policies/', '/about/our-people/', '/resources/events/', '/contact/general-inquiries/']], [375, ['/', '/curriculum/courses/']]]) {
  for (const p of paths) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 900 } });
    const page = await ctx.newPage();
    await page.goto(base + p, { waitUntil: 'load' });
    const tag = `${w}${p}`;
    // skip link
    await page.keyboard.press('Tab');
    const first = await page.evaluate(() => document.activeElement.getAttribute('href'));
    log(first === '#wp--skip-link--target', `${tag} first Tab = skip link (${first})`);
    if (first === '#wp--skip-link--target') {
      await page.keyboard.press('Enter');
      await page.keyboard.press('Tab');
      const inMain = await page.evaluate(() => !!document.activeElement.closest('main') || !document.querySelector('main a[href], main button, main summary, main input, main select, main textarea'));
      log(inMain, `${tag} after skip, next Tab lands inside <main>`);
    }
    // focus ring on every tab stop (up to 60)
    await page.goto(base + p, { waitUntil: 'load' });
    let bad = [];
    for (let i = 0; i < 60; i++) {
      await page.keyboard.press('Tab');
      if (!(await ring(page))) bad.push(await desc(page));
      const atBody = await page.evaluate(() => document.activeElement === document.body);
      if (atBody) break;
    }
    log(bad.length === 0, `${tag} visible focus on all tab stops${bad.length ? ': ' + [...new Set(bad)].slice(0, 6).join(' ; ') : ''}`);
    await ctx.close();
  }
}

// Desktop dropdowns
{
  const ctx = await browser.newContext({ viewport: { width: 1280, height: 900 } });
  const page = await ctx.newPage();
  await page.goto(base + '/', { waitUntil: 'load' });
  const toggles = page.locator('.site-header .wp-block-navigation__container button[aria-expanded]');
  const n = await toggles.count();
  log(n > 0, `1280 header has ${n} dropdown toggles`);
  for (let i = 0; i < n; i++) {
    const t = toggles.nth(i);
    if (!(await t.isVisible())) continue;
    for (const key of ['Enter', 'Space']) {
      await t.focus();
      const label = await desc(page);
      await page.keyboard.press(key);
      const exp = await t.getAttribute('aria-expanded');
      const sub = await t.evaluate((el) => { const li = el.closest('li'); const s = li && li.querySelector('.wp-block-navigation__submenu-container'); return !!s && s.checkVisibility({ checkVisibilityCSS: true }); });
      await page.keyboard.press('Escape');
      const exp2 = await t.getAttribute('aria-expanded');
      const sameFocus = await page.evaluate((el) => document.activeElement === el || el.contains(document.activeElement) || document.activeElement.closest('li') === el.closest('li'), await t.elementHandle());
      log(exp === 'true' && sub && exp2 !== 'true' && sameFocus, `1280 dropdown ${label} ${key}: open=${exp}/visible=${sub}; Escape -> ${exp2}; focus kept=${sameFocus}`);
    }
  }
  await ctx.close();
}
// Mobile menu
{
  const ctx = await browser.newContext({ viewport: { width: 375, height: 800 } });
  const page = await ctx.newPage();
  await page.goto(base + '/', { waitUntil: 'load' });
  const open = page.locator('.site-header .wp-block-navigation__responsive-container-open');
  await open.focus();
  await page.keyboard.press('Enter');
  await page.waitForTimeout(400);
  const isOpen = await page.evaluate(() => document.querySelector('.site-header .wp-block-navigation__responsive-container').classList.contains('is-menu-open'));
  const inside = await page.evaluate(() => !!document.activeElement.closest('.wp-block-navigation__responsive-container'));
  log(isOpen && inside, `375 mobile menu opens with Enter, focus inside panel (open=${isOpen})`);
  const tog = page.locator('.site-header .wp-block-navigation__responsive-container .wp-block-navigation-submenu__toggle').first();
  if (await tog.count()) {
    await tog.focus(); await page.keyboard.press('Space');
    log((await tog.getAttribute('aria-expanded')) === 'true', '375 mobile group expands with Space');
    await page.keyboard.press('Enter');
    log((await tog.getAttribute('aria-expanded')) === 'false', '375 mobile group collapses with Enter');
  }
  // focus trap
  let escaped = false;
  for (let i = 0; i < 40; i++) { await page.keyboard.press('Tab'); if (!(await page.evaluate(() => !!document.activeElement.closest('.wp-block-navigation__responsive-container')))) escaped = true; }
  log(!escaped, '375 Tab stays trapped inside open menu');
  await page.keyboard.press('Escape');
  await page.waitForTimeout(400);
  const closed = await page.evaluate(() => !document.querySelector('.site-header .wp-block-navigation__responsive-container').classList.contains('is-menu-open'));
  const back = await page.evaluate(() => document.activeElement.classList.contains('wp-block-navigation__responsive-container-open'));
  log(closed && back, `375 Escape closes menu (closed=${closed}) and focus returns to menu button (${back})`);
  await ctx.close();
}
await browser.close();
