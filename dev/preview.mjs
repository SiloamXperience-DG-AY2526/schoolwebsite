// Run the site on your own computer: npm run preview
// Needs only Node.js (LTS). Downloads WordPress Playground, starts the site with SVLTI's real
// content and opens it in the browser. Nothing is saved: every start begins fresh. Ctrl+C stops it.
import { spawn } from 'node:child_process';

const PORT = process.env.PORT || '9400';
const URL = `http://127.0.0.1:${PORT}/`;
const windows = process.platform === 'win32';

console.log('Starting the SVLTI website. The first time takes a few minutes. Please wait...\n');
const server = spawn(
  'npx',
  [
    '--yes',
    '@wp-playground/cli@3.1.68',
    'server',
    `--port=${PORT}`,
    '--blueprint=dev/blueprint-content.json',
    '--mount=.:/wordpress/wp-content/themes/svlti-theme',
  ],
  { shell: windows, stdio: ['inherit', 'pipe', 'inherit'] },
);

let ready = false;
server.stdout.on('data', (chunk) => {
  process.stdout.write(chunk);
  if (ready || !String(chunk).includes('Ready!')) {
    return;
  }
  ready = true;
  console.log(`\nThe website is running at ${URL}`);
  console.log(`Log in at ${URL}wp-login.php (user names: admin, editor, viewer. Password: password)`);
  console.log('Keep this window open. To stop the website, press Ctrl+C.\n');
  if (!process.env.NO_OPEN) {
    const [cmd, args] = windows
      ? ['cmd', ['/c', 'start', '', URL]]
      : process.platform === 'darwin'
        ? ['open', [URL]]
        : ['xdg-open', [URL]];
    spawn(cmd, args, { stdio: 'ignore', detached: true }).on('error', () => {});
  }
});
server.on('exit', (code) => process.exit(code ?? 0));
