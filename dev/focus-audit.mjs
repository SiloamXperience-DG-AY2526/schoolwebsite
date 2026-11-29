// Usage: node dev/focus-audit.mjs [baseUrl] [width...]  -- tabs through every sitemap page and reports
// tab stops with no visible focus indicator, a ring under 3:1 against the background behind it,
// or a target smaller than 24x24 CSS px (WCAG 2.4.7, 2.4.11/1.4.11, 2.5.8). Default widths: 375 1280.
import { chromium } from 'playwright';
const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');
const widths = process.argv.slice(3).map(Number).filter(Boolean);
const found = new Set(['/']);
const q = [base + '/wp-sitemap.xml'];
while (q.length) {
  const xml = await (await fetch(q.shift())).text();
  for (const m of xml.matchAll(/<loc>([^<]+)<\/loc>/g)) {
    const u = new URL(m[1].trim());
    if (u.pathname.endsWith('.xml')) q.push(m[1].trim());
    else found.add(u.pathname + u.search);
  }
}
const probe = () => {
  const e = document.activeElement;
  if (!e || e === document.body) return null;
  const parse = (c) => {
    const m = c && c.match(/rgba?\(([^)]+)\)/);
    if (!m) return null;
    const p = m[1]
      .split(/[ ,/]+/)
      .filter(Boolean)
      .map(Number);
    return { r: p[0], g: p[1], b: p[2], a: p.length > 3 ? p[3] : 1 };
  };
  const lum = (c) => {
    const f = (v) => {
      v /= 255;
      return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4;
    };
    return 0.2126 * f(c.r) + 0.7152 * f(c.g) + 0.0722 * f(c.b);
  };
  const ratio = (a, b) => {
    const x = lum(a),
      y = lum(b);
    return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
  };
  // Background behind the element: first ancestor (starting at the parent) with an opaque background colour.
  let bg = { r: 255, g: 255, b: 255, a: 1 },
    img = false;
  for (let n = e.parentElement; n; n = n.parentElement) {
    const s = getComputedStyle(n);
    if (s.backgroundImage !== 'none') img = true;
    const c = parse(s.backgroundColor);
    if (c && c.a > 0.9) {
      bg = c;
      break;
    }
  }
  const s = getComputedStyle(e);
  const r = e.getBoundingClientRect();
  const label = `${e.tagName.toLowerCase()}${e.id ? '#' + e.id : ''}.${(e.className && e.className.toString().split(' ')[0]) || ''} "${(e.getAttribute('aria-label') || e.textContent || e.value || '').trim().replace(/\s+/g, ' ').slice(0, 28)}"`;
  const hasOutline = parseFloat(s.outlineWidth) > 0 && s.outlineStyle !== 'none';
  const shadow = s.boxShadow && s.boxShadow !== 'none';
  let best = 0;
  if (hasOutline) {
    const c = parse(s.outlineColor);
    if (c) best = ratio(c, bg);
  }
  if (shadow)
    for (const m of s.boxShadow.matchAll(/rgba?\([^)]+\)/g)) {
      const c = parse(m[0]);
      if (c && c.a > 0.9) best = Math.max(best, ratio(c, bg));
    }
  const inline = s.display === 'inline' && r.height < 24; // inline text links are exempt from 2.5.8
  return {
    label,
    ring: hasOutline || shadow,
    contrast: Math.round(best * 100) / 100,
    img,
    small: !inline && r.width > 0 && (r.width < 24 || r.height < 24),
    size: `${Math.round(r.width)}x${Math.round(r.height)}`,
  };
};
const browser = await chromium.launch();
let issues = 0;
for (const w of widths.length ? widths : [375, 1280]) {
  for (const p of found) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 900 } });
    const page = await ctx.newPage();
    await page.goto(base + p, { waitUntil: 'load', timeout: 60000 });
    const bad = new Map();
    const seen = new Set();
    for (let i = 0; i < 150; i++) {
      await page.keyboard.press('Tab');
      const r = await page.evaluate(probe);
      if (!r) break;
      if (seen.has(r.label + r.size)) {
        if (seen.size > 5 && [...seen][0] === r.label + r.size) break;
        continue;
      }
      seen.add(r.label + r.size);
      const why = !r.ring
        ? 'no ring'
        : r.contrast < 3
          ? `ring ${r.contrast}:1${r.img ? ' (bg image, check)' : ''}`
          : r.small
            ? `target ${r.size}`
            : '';
      if (why) bad.set(r.label, why);
    }
    if (bad.size) {
      issues += bad.size;
      console.log(`${w} ${p}`);
      for (const [k, v] of bad) console.log(`   ${v}  ${k}`);
    }
    await ctx.close();
  }
}
console.log(`done: ${issues} issue(s)`);
await browser.close();
