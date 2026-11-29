// Usage: node dev/lh-compare.mjs <baseUrl> <path ...> [--runs=3] [--out=file.json]
// Mobile Lighthouse, N runs per page, prints the median of score and key metrics plus page weight.
import { chromium } from 'playwright';
import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
const { default: lh } = await import('lighthouse');
const args = process.argv.slice(2);
const opt = (k, d) => (args.find((a) => a.startsWith(`--${k}=`)) || '').split('=')[1] || d;
const runs = Number(opt('runs', 3));
const out = opt('out', '');
const [base, ...paths] = args.filter((a) => !a.startsWith('--'));
const median = (xs) => {
  const s = [...xs].sort((a, b) => a - b);
  return s[Math.floor(s.length / 2)];
};
const results = {};
for (const p0 of paths) {
  const p = p0.replace(/^[A-Za-z]:.*?\/Git\//, '/'); // undo Git Bash path rewriting of '/'
  const samples = [];
  for (let i = 0; i < runs; i++) {
    const port = 9500 + Math.floor(Math.random() * 400);
    const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'svlti-lh-'));
    const proc = spawn(
      chromium.executablePath(),
      [`--remote-debugging-port=${port}`, `--user-data-dir=${dir}`, '--headless=new', '--no-sandbox', 'about:blank'],
      { stdio: 'ignore' },
    );
    await new Promise((r) => setTimeout(r, 2000));
    try {
      const { lhr } = await lh(base.replace(/\/$/, '') + '/' + p.replace(/^\//, ''), {
        port,
        output: 'json',
        logLevel: 'error',
        onlyCategories: ['performance'],
      });
      const a = lhr.audits;
      const reqs = a['network-requests']?.details?.items || [];
      samples.push({
        perf: Math.round(lhr.categories.performance.score * 100),
        fcp: Math.round(a['first-contentful-paint'].numericValue),
        lcp: Math.round(a['largest-contentful-paint'].numericValue),
        tbt: Math.round(a['total-blocking-time'].numericValue),
        cls: Number(a['cumulative-layout-shift'].numericValue.toFixed(3)),
        si: Math.round(a['speed-index'].numericValue),
        kb: Math.round((a['total-byte-weight'].numericValue || 0) / 1024),
        requests: reqs.length,
      });
    } finally {
      proc.kill();
      await new Promise((r) => setTimeout(r, 1500));
      try {
        fs.rmSync(dir, { recursive: true, force: true });
      } catch {}
    }
  }
  const m = Object.fromEntries(Object.keys(samples[0]).map((k) => [k, median(samples.map((s) => s[k]))]));
  results[p] = m;
  console.log(p, JSON.stringify(m), 'perf runs:', samples.map((s) => s.perf).join('/'));
}
if (out) fs.writeFileSync(out, JSON.stringify(results, null, 2));
