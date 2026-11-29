// Usage: node dev/check-pages.mjs [baseUrl] [path ...] [--lighthouse]
// Default base http://127.0.0.1:9400, default paths: "/" plus every sitemap URL.
import { chromium } from 'playwright';
import AxeBuilder from '@axe-core/playwright';
import fs from 'node:fs';
import path from 'node:path';

const args = process.argv.slice(2);
const useLH = args.includes('--lighthouse');
const pos = args.filter((a) => !a.startsWith('--'));
const base = (pos[0] && /^https?:/.test(pos[0]) ? pos.shift() : 'http://127.0.0.1:9400').replace(/\/$/, '');
// --widths=390,1280 overrides the default widths (axe runs at 1280, or the widest width given).
const wArg = args.find((a) => a.startsWith('--widths='));
const WIDTHS = wArg ? wArg.slice(9).split(',').map(Number).filter(Boolean) : [320, 375, 768, 1280];
// --out=dev/report-before keeps a second report (and its screenshots) apart from the default one.
const oArg = args.find((a) => a.startsWith('--out='));
const outDir = path.resolve(oArg ? oArg.slice(6) : 'dev/report');
const shotDir = path.join(outDir, 'screenshots');
fs.mkdirSync(shotDir, { recursive: true });

async function sitemapPaths() {
  const found = new Set(['/']);
  for (const sm of ['/wp-sitemap.xml', '/sitemap_index.xml', '/sitemap.xml']) {
    try {
      const queue = [base + sm];
      let seen = 0;
      while (queue.length && seen++ < 40) {
        const r = await fetch(queue.shift());
        if (!r.ok) continue;
        const xml = await r.text();
        for (const m of xml.matchAll(/<loc>([^<]+)<\/loc>/g)) {
          const u = m[1].trim();
          if (/\.xml(\?.*)?$/.test(u)) queue.push(u);
          else found.add(new URL(u).pathname + new URL(u).search);
        }
      }
      if (found.size > 1) break;
    } catch {}
  }
  return [...found];
}

// Git Bash rewrites a bare "/" argument into "C:/Program Files/Git/"; undo that.
const fixMsys = (p) => p.replace(/^\/?[A-Za-z]:\/Program Files\/Git/, '') || '/';
const paths = (pos.length ? pos.map(fixMsys) : await sitemapPaths()).map((p) => (p.startsWith('/') ? p : '/' + p));
const slug = (p) => (p === '/' ? 'home' : p.replace(/[^a-z0-9]+/gi, '-').replace(/^-|-$/g, ''));

const browser = await chromium.launch();
const rows = [];
for (const p of paths) {
  const row = { path: p, status: '-', h1: '-', canonical: '-', overflow: [], serious: '-', critical: '-', lh: null, err: '' };
  try {
    for (const w of WIDTHS) {
      const ctx = await browser.newContext({ viewport: { width: w, height: 900 } });
      const page = await ctx.newPage();
      const resp = await page.goto(base + p, { waitUntil: 'load', timeout: 60000 });
      await page.waitForTimeout(300);
      // Scroll once through the page, as a visitor would, so scroll reveals (assets/js/motion.js) and
      // lazy images run, then wait for entrance animations to finish before measuring.
      await page.evaluate(async () => {
        const pause = (ms) => new Promise((r) => setTimeout(r, ms));
        const step = Math.max(200, window.innerHeight * 0.8);
        for (let y = 0; y < document.documentElement.scrollHeight; y += step) {
          window.scrollTo({ top: y, behavior: 'instant' });
          await pause(30);
        }
        window.scrollTo({ top: 0, behavior: 'instant' });
        await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
        const running = document
          .getAnimations()
          .filter((a) => a.effect && a.effect.getComputedTiming().endTime !== Infinity)
          .map((a) => a.finished.catch(() => {}));
        await Promise.race([Promise.all(running), pause(2500)]);
      });
      if (w === WIDTHS[0]) {
        row.status = resp ? resp.status() : 'none';
        row.h1 = await page.locator('h1').count();
        const cl = await page.locator('link[rel="canonical"]').evaluateAll((els) => els.map((e) => e.href));
        row.canonical = `${cl.length}${cl.length ? ' ' + cl.join(' , ') : ''}`;
      }
      const over = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
      if (over > 1) row.overflow.push(`${w}px (+${over})`);
      if (w === Math.max(...WIDTHS)) {
        const res = await new AxeBuilder({ page }).analyze();
        row.serious = res.violations.filter((v) => v.impact === 'serious').length;
        row.critical = res.violations.filter((v) => v.impact === 'critical').length;
      }
      await page.screenshot({ path: path.join(shotDir, `${slug(p)}-${w}.png`), fullPage: true });
      await ctx.close();
    }
    if (useLH) row.lh = await lighthouse(base + p);
  } catch (e) {
    row.err = String(e.message || e).split('\n')[0];
  }
  console.log(p, row.status, `h1=${row.h1}`, `overflow=${row.overflow.join(',') || 'none'}`, `axe s/c=${row.serious}/${row.critical}`, row.err);
  rows.push(row);
}
await browser.close();

async function lighthouse(url) {
  const { default: lh } = await import('lighthouse');
  const chromeLauncher = await import('chrome-launcher').catch(() => null);
  const { chromium: cr } = await import('playwright');
  const { spawn } = await import('node:child_process');
  const port = 9500 + Math.floor(Math.random() * 400);
  const dir = fs.mkdtempSync(path.join((await import('node:os')).tmpdir(), 'svlti-lh-'));
  const proc = spawn(cr.executablePath(), [`--remote-debugging-port=${port}`, `--user-data-dir=${dir}`, '--headless=new', '--no-sandbox', 'about:blank'], { stdio: 'ignore' });
  await new Promise((r) => setTimeout(r, 2000));
  try {
    const r = await lh(url, { port, output: 'json', logLevel: 'error', onlyCategories: ['performance', 'accessibility', 'seo', 'best-practices'] });
    const c = r.lhr.categories;
    return Object.fromEntries(Object.entries(c).map(([k, v]) => [k, Math.round(v.score * 100)]));
  } finally {
    await new Promise((r) => { proc.once('exit', r); proc.kill(); setTimeout(r, 3000); });
    try { fs.rmSync(dir, { recursive: true, force: true, maxRetries: 5, retryDelay: 500 }); } catch {}
  }
}

const cols = ['Path', 'HTTP', 'H1', 'Canonical', 'Overflow', 'axe serious', 'axe critical'];
if (useLH) cols.push('LH perf', 'LH a11y', 'LH SEO', 'LH BP');
let md = `# Page check report\n\nBase: ${base}  \nRun: ${new Date().toISOString()}  \nWidths: ${WIDTHS.join(', ')}px. Screenshots in \`screenshots/\`.\n\n`;
md += `| ${cols.join(' | ')} |\n|${cols.map(() => '---').join('|')}|\n`;
for (const r of rows) {
  const cells = [r.path, r.err ? `ERR ${r.err}` : r.status, r.h1, r.canonical, r.overflow.join(', ') || 'none', r.serious, r.critical];
  if (useLH) cells.push(r.lh?.performance ?? '-', r.lh?.accessibility ?? '-', r.lh?.seo ?? '-', r.lh?.['best-practices'] ?? '-');
  md += `| ${cells.join(' | ')} |\n`;
}
fs.writeFileSync(path.join(outDir, 'report.md'), md);
console.log(`\nWrote ${path.join(outDir, 'report.md')}`);
