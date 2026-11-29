// Usage: node dev/lh-detail.mjs <url>  -> mobile Lighthouse metrics and the audits that cost the most
import { chromium } from 'playwright';
import { spawn } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
const { default: lh } = await import('lighthouse');
const url = process.argv[2];
const port = 9500 + Math.floor(Math.random() * 400);
const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'svlti-lh-'));
const proc = spawn(chromium.executablePath(), [`--remote-debugging-port=${port}`, `--user-data-dir=${dir}`, '--headless=new', '--no-sandbox', 'about:blank'], { stdio: 'ignore' });
await new Promise((r) => setTimeout(r, 2000));
try {
  const { lhr } = await lh(url, { port, output: 'json', logLevel: 'error', onlyCategories: ['performance', 'seo', 'best-practices'] });
  for (const k of ['first-contentful-paint', 'largest-contentful-paint', 'total-blocking-time', 'cumulative-layout-shift', 'speed-index'])
    console.log(k, lhr.audits[k].displayValue);
  console.log('perf', Math.round(lhr.categories.performance.score * 100));
  for (const a of Object.values(lhr.audits)) if (a.score !== null && a.score < 0.9 && a.scoreDisplayMode !== 'informative' && a.scoreDisplayMode !== 'notApplicable') console.log('-', a.id, a.score, a.displayValue || '');
} finally {
  proc.kill();
  await new Promise((r) => setTimeout(r, 1500));
  try { fs.rmSync(dir, { recursive: true, force: true }); } catch {}
}
