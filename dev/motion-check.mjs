// Motion layer check (D02): node dev/motion-check.mjs <base> [paths...]
// For each path: JS off and reduced motion must show every reveal target at full opacity with no
// html.js; with motion on, targets reveal on scroll, the hero animates, CLS stays ~0, and an
// internal link click shows the progress bar.
import { chromium } from 'playwright';

const [base = 'http://127.0.0.1:9400', ...rest] = process.argv.slice(2);
const paths = rest.length ? rest : ['/', '/about/', '/about/our-story/', '/curriculum/courses/', '/resources/events/'];
const SEL = '[data-reveal], .reveal, [data-reveal-stagger] > *, .reveal-stagger > *';
const browser = await chromium.launch();
let fail = 0;
const log = (ok, msg) => {
  if (!ok) fail++;
  console.log(ok ? 'ok  ' : 'FAIL', msg);
};
const hidden = (page) =>
  page.evaluate(
    (sel) => [...document.querySelectorAll(sel)].filter((el) => getComputedStyle(el).opacity !== '1').length,
    SEL,
  );
const clsInit = () => {
  window.__cls = 0;
  new PerformanceObserver((l) => l.getEntries().forEach((e) => !e.hadRecentInput && (window.__cls += e.value))).observe(
    { type: 'layout-shift', buffered: true },
  );
};
const scrollAll = (page) =>
  page.evaluate(async () => {
    for (let y = 0; y < document.documentElement.scrollHeight; y += 300) {
      window.scrollTo({ top: y, behavior: 'instant' });
      await new Promise((r) => setTimeout(r, 60));
    }
    await new Promise((r) => setTimeout(r, 900));
  });

for (const p of paths) {
  for (const w of [375, 1280]) {
    for (const mode of ['nojs', 'reduce', 'motion']) {
      const ctx = await browser.newContext({
        viewport: { width: w, height: 900 },
        javaScriptEnabled: mode !== 'nojs',
        reducedMotion: mode === 'reduce' ? 'reduce' : 'no-preference',
      });
      const page = await ctx.newPage();
      if (mode === 'motion') await page.addInitScript(clsInit);
      await page.goto(base + p, { waitUntil: 'load' });
      const total = await page.locator(SEL).count();
      const hasJs = await page.evaluate(() => document.documentElement.classList.contains('js'));
      const tag = `${p} ${w}px ${mode}`;
      if (mode !== 'motion') {
        log(!hasJs && (await hidden(page)) === 0, `${tag}: html.js=${hasJs}, hidden ${await hidden(page)}/${total}`);
      } else {
        await page.waitForTimeout(150);
        const h1anim = await page.evaluate(() => {
          const h = document.querySelector('.hero-section > h1, .svlti-page--hub > .wp-block-post-title');
          return h ? getComputedStyle(h).animationName : 'n/a';
        });
        const before = await hidden(page);
        await scrollAll(page);
        const after = await hidden(page);
        const cls = await page.evaluate(() => window.__cls);
        log(
          hasJs && after === 0 && cls < 0.01,
          `${tag}: html.js=${hasJs}, hidden at load ${before}/${total}, after scroll ${after}, hero=${h1anim}, CLS=${cls.toFixed(4)}`,
        );
        if (w === 1280 && p === paths[0]) {
          await page.evaluate(() => window.scrollTo(0, 0));
          await page.evaluate(() => {
            const a = [...document.querySelectorAll('a[href]')].find(
              (x) =>
                x.origin === location.origin &&
                x.pathname !== location.pathname &&
                x.checkVisibility({ visibilityProperty: true }) &&
                !x.target,
            );
            if (a) a.setAttribute('data-mc-link', '');
          });
          // Stop the navigation after motion.js has seen the click (window listeners run last).
          await page.evaluate(() => window.addEventListener('click', (e) => e.preventDefault()));
          await page.locator('[data-mc-link]').first().click();
          await page.waitForTimeout(400);
          const bar = await page.evaluate(() => {
            const b = document.querySelector('.svlti-progress.is-loading');
            return b ? getComputedStyle(b).transform : null;
          });
          log(!!bar, `${tag}: progress bar on link click (${bar})`);
        }
      }
      await ctx.close();
    }
  }
}
await browser.close();
console.log(fail ? `${fail} failure(s)` : 'all ok');
process.exit(fail ? 1 : 0);
