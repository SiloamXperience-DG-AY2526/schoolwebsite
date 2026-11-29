// Usage: node dev/scroll-check.mjs <url> [width]  -> scrolls the page, reports lazy images that never loaded
import { chromium } from 'playwright';
const [url, w = '375'] = process.argv.slice(2);
const b = await chromium.launch();
const p = await b.newPage({ viewport: { width: +w, height: 800 } });
await p.goto(url, { waitUntil: 'load' });
await p.evaluate(async () => { for (let y = 0; y < document.body.scrollHeight; y += 400) { scrollTo(0, y); await new Promise((r) => setTimeout(r, 120)); } });
await p.waitForTimeout(1000);
const bad = await p.evaluate(() => [...document.images].filter((i) => i.offsetParent && !(i.complete && i.naturalWidth)).map((i) => i.src));
console.log(url, 'images:', await p.evaluate(() => document.images.length), 'unloaded:', bad.length, bad.slice(0, 5));
await b.close();
