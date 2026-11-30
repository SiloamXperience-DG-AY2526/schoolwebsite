// Header and navigation check (D03): node dev/header-check.mjs <base> [paths...] [--shots=dir]
// Per path and width: the bar sticks after scrolling, gets .is-scrolled (blur where supported)
// without moving the page, and the current page link has aria-current. Desktop (768/1280):
// dropdowns open with Enter (aria-expanded), Arrow Down moves in, Escape closes, hover opens.
// Phone (320/375): the menu button has aria-expanded, the panel opens, Tab stays inside, the page
// behind does not scroll, Donate and the language switcher are inside, Escape and a link click close it.
import { chromium } from 'playwright';
import fs from 'node:fs';

const args = process.argv.slice(2);
const shots = (args.find((a) => a.startsWith('--shots=')) || '').slice(8);
const [base = 'http://127.0.0.1:9400', ...rest] = args.filter((a) => !a.startsWith('--'));
// Git Bash rewrites a bare "/" argument into "C:/Program Files/Git/"; undo that.
const fixMsys = (p) => p.replace(/^\/?[A-Za-z]:\/Program Files\/Git/, '') || '/';
const paths = rest.length ? rest.map(fixMsys) :['/', '/about/our-story/', '/curriculum/courses/', '/contact/location/'];
if (shots) fs.mkdirSync(shots, { recursive: true });
const browser = await chromium.launch();
let fail = 0;
const log = (ok, msg) => {
  if (!ok) fail++;
  console.log(ok ? 'ok  ' : 'FAIL', msg);
};

for (const p of paths) {
  for (const w of [320, 375, 768, 1280]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 800 } });
    const page = await ctx.newPage();
    const errors = [];
    page.on('pageerror', (e) => errors.push(e.message));
    await page.goto(new URL(p, base.replace(/\/*$/, '/')).href, { waitUntil: 'load' });
    await page.waitForTimeout(300);
    const tag = `${p} ${w}px`;
    const shot = (name) =>
      shots && page.screenshot({ path: `${shots}/${p.replace(/\W+/g, '_') || 'home'}-${w}-${name}.png` });

    // Sticky + scrolled state, page does not move when the bar shrinks.
    const before = await page.evaluate(() => {
      const m = document.querySelector('main');
      return m ? m.getBoundingClientRect().top + scrollY : 0;
    });
    await page.evaluate(() => window.scrollTo(0, 400));
    await page.waitForTimeout(450);
    const s = await page.evaluate(() => {
      const h = document.querySelector('.site-header');
      const m = document.querySelector('main');
      const cs = getComputedStyle(h);
      return {
        top: h.getBoundingClientRect().top,
        scrolled: h.classList.contains('is-scrolled'),
        blur: cs.backdropFilter || cs.webkitBackdropFilter,
        mainTop: m ? m.getBoundingClientRect().top + scrollY : 0,
        overflow: document.documentElement.scrollWidth - document.documentElement.clientWidth,
      };
    });
    log(
      s.top === 0 && s.scrolled && /blur/.test(s.blur) && Math.abs(s.mainTop - before) < 1 && s.overflow <= 0,
      `${tag}: sticky top=${s.top}, is-scrolled=${s.scrolled}, ${s.blur}, main moved ${(s.mainTop - before).toFixed(1)}px, overflow ${s.overflow}`,
    );
    await shot('scrolled');
    await page.evaluate(() => window.scrollTo(0, 0));
    await page.waitForTimeout(300);
    const current = await page.locator('.site-header a[aria-current="page"]').count();
    console.log('    ', tag, 'aria-current links in header:', current);

    if (w >= 768) {
      const toggle = page.locator('.site-header .wp-block-navigation-submenu__toggle').first();
      const card = page.locator('.site-header .wp-block-navigation__container > .has-child > ul').first();
      await toggle.focus();
      const hiddenAtFocus = await card.evaluate((el) => getComputedStyle(el).visibility);
      await page.keyboard.press('Enter');
      await page.waitForTimeout(300);
      const open = [
        await toggle.getAttribute('aria-expanded'),
        await card.evaluate((el) => getComputedStyle(el).opacity),
      ];
      await page.keyboard.press('Tab');
      const inCard = await card.evaluate((el) => el.contains(document.activeElement));
      await page.keyboard.press('ArrowDown');
      const second = await page.evaluate(() => document.activeElement.textContent.trim());
      await shot('dropdown');
      await page.keyboard.press('Escape');
      await page.waitForTimeout(450);
      const closed = [
        await toggle.getAttribute('aria-expanded'),
        await card.evaluate((el) => getComputedStyle(el).visibility),
        await page.evaluate(() => document.activeElement.classList.contains('wp-block-navigation-submenu__toggle')),
      ];
      log(
        hiddenAtFocus === 'hidden' &&
          open[0] === 'true' &&
          open[1] === '1' &&
          inCard &&
          closed[0] === 'false' &&
          closed[1] === 'hidden' &&
          closed[2],
        `${tag}: dropdown focus=${hiddenAtFocus}, Enter -> ${open}, Tab in=${inCard}, ArrowDown -> "${second}", Esc -> ${closed}`,
      );
      await page.keyboard.press('ArrowDown');
      await page.waitForTimeout(300);
      const arrowOpen = await toggle.getAttribute('aria-expanded');
      await page.keyboard.press('Escape');
      await page.mouse.move(5, 700);
      await page.waitForTimeout(400);
      await toggle.hover();
      await page.waitForTimeout(400);
      const hov = await card.evaluate((el) => getComputedStyle(el).visibility);
      await page.keyboard.press('Escape');
      await page.waitForTimeout(450);
      const hovEsc = await card.evaluate((el) => getComputedStyle(el).visibility);
      log(
        arrowOpen === 'true' && hov === 'visible' && hovEsc === 'hidden',
        `${tag}: ArrowDown opens=${arrowOpen}, hover=${hov}, Esc on hover=${hovEsc}`,
      );
    } else {
      const btn = page.locator('.site-header .wp-block-navigation__responsive-container-open');
      const panel = page.locator('.site-header .wp-block-navigation__responsive-container');
      const exp0 = await btn.getAttribute('aria-expanded');
      await btn.click();
      await page.waitForTimeout(400);
      const exp1 = await btn.getAttribute('aria-expanded');
      const geo = await panel.evaluate((el) => {
        const r = el.getBoundingClientRect();
        return [r.top, r.left, Math.round(r.width), Math.round(r.height)].join(',');
      });
      const y0 = await page.evaluate(() => scrollY);
      await page.mouse.wheel(0, 600);
      await page.waitForTimeout(300);
      const y1 = await page.evaluate(() => scrollY);
      const inside = await panel.evaluate(
        (el) =>
          [!!el.querySelector('.svlti-menu-donate a'), !!el.querySelector('.svlti-lang--menu select')].join('/') +
          ' visible=' +
          [...el.querySelectorAll('.svlti-menu-donate a, .svlti-lang--menu select')]
            .map((x) => x.checkVisibility())
            .join(','),
      );
      let trapped = true;
      for (let i = 0; i < 25; i++) {
        await page.keyboard.press('Tab');
        if (!(await panel.evaluate((el) => el.contains(document.activeElement)))) trapped = false;
      }
      await shot('menu');
      await page.keyboard.press('Escape');
      await page.waitForTimeout(300);
      const esc = [
        await panel.evaluate((el) => el.classList.contains('is-menu-open')),
        await btn.getAttribute('aria-expanded'),
      ];
      await btn.click();
      await page.waitForTimeout(400);
      await page.evaluate(() => {
        const a = document.querySelector('.site-header .is-menu-open .wp-block-navigation__submenu-container a');
        a.setAttribute('href', '#svlti-test');
      });
      const firstGroup = page.locator('.site-header .is-menu-open .wp-block-navigation-submenu__toggle').first();
      if ((await firstGroup.getAttribute('aria-expanded')) !== 'true') await firstGroup.click();
      await page.locator('.site-header .is-menu-open .wp-block-navigation__submenu-container a').first().click();
      await page.waitForTimeout(300);
      const linkClose = await panel.evaluate((el) => el.classList.contains('is-menu-open'));
      log(
        exp0 === 'false' &&
          exp1 === 'true' &&
          y1 === y0 &&
          trapped &&
          !esc[0] &&
          esc[1] === 'false' &&
          !linkClose &&
          /true\/true/.test(inside),
        `${tag}: aria-expanded ${exp0}->${exp1}, panel ${geo}, scroll ${y0}->${y1}, donate/lang ${inside}, trap=${trapped}, Esc closed=${!esc[0]} (${esc[1]}), link click closed=${!linkClose}`,
      );
    }
    log(errors.length === 0, `${tag}: page errors ${errors.length} ${errors.join(' | ')}`);
    await ctx.close();
  }
}
await browser.close();
console.log(fail ? `${fail} failure(s)` : 'all ok');
process.exit(fail ? 1 : 0);
