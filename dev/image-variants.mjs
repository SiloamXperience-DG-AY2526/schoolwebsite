// Usage: node dev/image-variants.mjs
// Writes smaller WebP copies (name-480w.webp, name-800w.webp) next to every theme image that is
// wider than the variant. inc/performance.php turns them into srcset automatically. Re-run after
// adding or replacing an image in assets/images/.
import sharp from 'sharp';
import fs from 'node:fs';
import path from 'node:path';
const WIDTHS = [480, 800];
const walk = (d) =>
  fs
    .readdirSync(d, { withFileTypes: true })
    .flatMap((e) => (e.isDirectory() ? walk(path.join(d, e.name)) : [path.join(d, e.name)]));
for (const f of walk('assets/images')) {
  if (!/\.(webp|png|jpe?g)$/i.test(f) || /-\d+w\.webp$/.test(f)) continue;
  const { width } = await sharp(f).metadata();
  const srcTime = fs.statSync(f).mtimeMs;
  for (const w of WIDTHS) {
    if (width <= w * 1.2) continue; // not worth a variant
    const out = f.replace(/\.(webp|png|jpe?g)$/i, `-${w}w.webp`);
    if (fs.existsSync(out) && fs.statSync(out).mtimeMs >= srcTime) continue;
    await sharp(f).resize({ width: w }).webp({ quality: 75 }).toFile(out);
    console.log(out, Math.round(fs.statSync(out).size / 1024) + 'K');
  }
}
