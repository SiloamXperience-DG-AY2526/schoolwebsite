// Builds a clean theme zip for manual upload (WP Admin > Appearance > Themes > Add New > Upload).
//
//   npm run package              build the CSS, then write dist/svlti-theme-<version>.zip
//   npm run package -- --no-build  skip the CSS build (use the committed assets/css files)
//
// Only runtime files go in the zip (see RUNTIME below), inside one top-level folder
// `svlti-theme/`, so WordPress installs it as the same theme the server already has.
// Files come from `git ls-files`, so local probes and untracked scratch files are never
// shipped. No dependencies: the zip is written with Node's built-in zlib.
import { execSync } from 'node:child_process';
import { mkdirSync, readFileSync, statSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import zlib from 'node:zlib';

const ROOT = join(dirname(fileURLToPath(import.meta.url)), '..');
const THEME_DIR = 'svlti-theme';

// Top-level files and folders WordPress needs at runtime. Everything else (dev/, docs/,
// node_modules/, Tailwind sources, package files, Markdown, dotfiles) stays out.
const RUNTIME_FILES = ['style.css', 'theme.json', 'functions.php', 'index.php', 'screenshot.png'];
const RUNTIME_DIRS = ['assets/', 'inc/', 'parts/', 'patterns/', 'templates/', 'acf-json/'];
const isRuntime = (f) => RUNTIME_FILES.includes(f) || RUNTIME_DIRS.some((d) => f.startsWith(d));

const run = (cmd) => execSync(cmd, { cwd: ROOT, encoding: 'utf8', stdio: ['ignore', 'pipe', 'inherit'] });

// 1. Build the CSS.
if (!process.argv.includes('--no-build')) {
  console.log('Building CSS (npm run build)...');
  execSync('npm run build', { cwd: ROOT, stdio: 'inherit' });
}

// 2. Version from the style.css header.
const style = readFileSync(join(ROOT, 'style.css'), 'utf8');
const version = (style.match(/^\s*Version:\s*([0-9A-Za-z.\-+]+)/m) || [])[1];
if (!version) {
  console.error('No "Version:" line found in style.css.');
  process.exit(1);
}

// 3. File list: tracked files that are runtime files and exist on disk.
const files = run('git ls-files -z')
  .split('\0')
  .filter(Boolean)
  .filter(isRuntime)
  .filter((f) => {
    try {
      return statSync(join(ROOT, f)).isFile();
    } catch {
      return false;
    }
  })
  .sort();

for (const required of ['style.css', 'theme.json', 'functions.php', 'assets/css/main.css']) {
  if (!files.includes(required)) {
    console.error(`Missing required file: ${required}`);
    process.exit(1);
  }
}

const paths = [...RUNTIME_FILES, ...RUNTIME_DIRS].join(' ');
const changed = run(`git diff --name-only HEAD -- ${paths}`).trim();
if (changed) {
  console.warn('Warning: uncommitted changes in theme files. The zip contains the working copy:\n' + changed);
}
const untracked = run(`git ls-files -o --exclude-standard -- ${paths}`).trim();
if (untracked) {
  console.warn('Warning: untracked files are NOT in the zip (git add them first):\n' + untracked);
}

// 4. Write the zip (PKZIP format, deflate or store per file, UTF-8 names).
// zlib.crc32 needs Node 20.15+; older Node falls back to a table implementation.
const CRC_TABLE = Array.from({ length: 256 }, (_, n) => {
  let c = n;
  for (let k = 0; k < 8; k++) c = c & 1 ? 0xedb88320 ^ (c >>> 1) : c >>> 1;
  return c >>> 0;
});
const crc32 = zlib.crc32
  ? (buf) => zlib.crc32(buf) >>> 0
  : (buf) => {
      let c = 0xffffffff;
      for (const b of buf) c = CRC_TABLE[(c ^ b) & 0xff] ^ (c >>> 8);
      return (c ^ 0xffffffff) >>> 0;
    };

function dosDateTime(d) {
  const time = (d.getHours() << 11) | (d.getMinutes() << 5) | Math.floor(d.getSeconds() / 2);
  const date = ((d.getFullYear() - 1980) << 9) | ((d.getMonth() + 1) << 5) | d.getDate();
  return { time, date };
}

const entries = [];
const chunks = [];
let offset = 0;
const push = (buf) => {
  chunks.push(buf);
  offset += buf.length;
};

for (const f of files) {
  const data = readFileSync(join(ROOT, f));
  const name = Buffer.from(`${THEME_DIR}/${f}`, 'utf8');
  const deflated = zlib.deflateRawSync(data, { level: 9 });
  const useDeflate = deflated.length < data.length;
  const body = useDeflate ? deflated : data;
  const crc = crc32(data);
  const { time, date } = dosDateTime(statSync(join(ROOT, f)).mtime);

  const local = Buffer.alloc(30);
  local.writeUInt32LE(0x04034b50, 0);
  local.writeUInt16LE(20, 4); // version needed
  local.writeUInt16LE(0x0800, 6); // UTF-8 names
  local.writeUInt16LE(useDeflate ? 8 : 0, 8);
  local.writeUInt16LE(time, 10);
  local.writeUInt16LE(date, 12);
  local.writeUInt32LE(crc, 14);
  local.writeUInt32LE(body.length, 18);
  local.writeUInt32LE(data.length, 22);
  local.writeUInt16LE(name.length, 26);
  local.writeUInt16LE(0, 28);

  entries.push({ name, crc, size: data.length, csize: body.length, method: useDeflate ? 8 : 0, time, date, offset });
  push(local);
  push(name);
  push(body);
}

const cdStart = offset;
for (const e of entries) {
  const cd = Buffer.alloc(46);
  cd.writeUInt32LE(0x02014b50, 0);
  cd.writeUInt16LE(20, 4); // version made by
  cd.writeUInt16LE(20, 6); // version needed
  cd.writeUInt16LE(0x0800, 8);
  cd.writeUInt16LE(e.method, 10);
  cd.writeUInt16LE(e.time, 12);
  cd.writeUInt16LE(e.date, 14);
  cd.writeUInt32LE(e.crc, 16);
  cd.writeUInt32LE(e.csize, 20);
  cd.writeUInt32LE(e.size, 24);
  cd.writeUInt16LE(e.name.length, 28);
  // extra, comment, disk, internal attrs, external attrs = 0
  cd.writeUInt32LE(e.offset, 42);
  push(cd);
  push(e.name);
}
const cdSize = offset - cdStart;

const end = Buffer.alloc(22);
end.writeUInt32LE(0x06054b50, 0);
end.writeUInt16LE(entries.length, 8);
end.writeUInt16LE(entries.length, 10);
end.writeUInt32LE(cdSize, 12);
end.writeUInt32LE(cdStart, 16);
push(end);

mkdirSync(join(ROOT, 'dist'), { recursive: true });
const out = join('dist', `${THEME_DIR}-${version}.zip`);
writeFileSync(join(ROOT, out), Buffer.concat(chunks));
console.log(`Wrote ${out}: ${entries.length} files, ${(offset / 1024).toFixed(0)} KB.`);
