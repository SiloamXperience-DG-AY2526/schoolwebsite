// Usage: node dev/axe-detail.mjs [baseUrl] [out.json]  -- axe violations (all impacts) per sitemap URL at 375 and 1280, plus H1 count.
import { chromium } from 'playwright';
import AxeBuilder from '@axe-core/playwright';
import fs from 'node:fs';
const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');
const out = process.argv[3] || 'dev/report/axe-detail.json';
const found = new Set(['/']);
const q = [base + '/wp-sitemap.xml'];
while (q.length) {
  const xml = await (await fetch(q.shift())).text();
  for (const m of xml.matchAll(/<loc>([^<]+)<\/loc>/g)) {
    const u = new URL(m[1].trim());
    if (u.pathname.endsWith('.xml')) q.push(m[1].trim()); else found.add(u.pathname + u.search);
  }
}
const browser = await chromium.launch();
const res = {};
for (const p of found) {
  res[p] = {};
  for (const w of [375, 1280]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 900 } });
    const page = await ctx.newPage();
    try {
      await page.goto(base + p, { waitUntil: 'load', timeout: 60000 });
      const r = await new AxeBuilder({ page }).withTags(['wcag2a', 'wcag2aa', 'wcag21aa', 'wcag22aa', 'best-practice']).analyze();
      const h1 = await page.locator('h1').count();
      const skip = await page.locator('a.skip-link, a[href="#wp--skip-link--target"]').count();
      res[p][w] = { h1, skip, v: r.violations.map((v) => ({ id: v.id, impact: v.impact, n: v.nodes.length, t: v.nodes.slice(0, 3).map((n) => n.target.join(' ') + ' | ' + (n.any[0]?.message || n.failureSummary || '').slice(0, 120)) })) };
    } catch (e) { res[p][w] = { err: String(e.message).split('\n')[0] }; }
    await ctx.close();
  }
  const s = (w) => (res[p][w].v || []).map((v) => `${v.id}(${v.impact[0]})`).join(',');
  console.log(p, 'h1=' + res[p][375].h1, 'skip=' + res[p][375].skip, '|', s(375), '|', s(1280));
}
await browser.close();
fs.writeFileSync(out, JSON.stringify(res, null, 1));
