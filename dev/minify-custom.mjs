// Usage: node dev/minify-custom.mjs   (part of `npm run build`)
// Writes assets/css/custom.min.css from the hand-edited custom.css. The first line records an MD5 of
// the source (line endings ignored); functions.php serves the .min file only while that hash still
// matches custom.css, so editing custom.css without rebuilding never serves stale CSS.
import { execSync } from 'node:child_process';
import crypto from 'node:crypto';
import fs from 'node:fs';
// components.css (D01 tokens and button system) gets the same treatment.
for (const name of ['custom', 'components']) {
  const src = `assets/css/${name}.css`;
  const out = `assets/css/${name}.min.css`;
  execSync(`npx tailwindcss -i ./${src} -o ./${out} --minify`, { stdio: 'inherit' });
  const hash = crypto.createHash('md5').update(fs.readFileSync(src, 'utf8').replace(/\r/g, '')).digest('hex');
  fs.writeFileSync(out, `/*! source-md5:${hash} */\n` + fs.readFileSync(out, 'utf8').trim() + '\n');
  console.log(`${out}: ${fs.statSync(out).size} bytes (source ${fs.statSync(src).size})`);
}
