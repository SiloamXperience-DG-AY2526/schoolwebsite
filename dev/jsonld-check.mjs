// Fetch every sitemap URL (plus extras) and check each <script type="application/ld+json"> parses.
// Usage: node dev/jsonld-check.mjs http://127.0.0.1:9400 [extra paths...]
const base = (process.argv[2] || 'http://127.0.0.1:9400').replace(/\/$/, '');
const extras = process.argv.slice(3);

async function text(url) {
  const res = await fetch(url, { redirect: 'follow' });
  return { status: res.status, body: await res.text() };
}

async function sitemapUrls() {
  const index = (await text(`${base}/wp-sitemap.xml`)).body;
  const maps = [...index.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1]);
  const urls = [];
  for (const map of maps) {
    const body = (await text(map)).body;
    urls.push(...[...body.matchAll(/<loc>([^<]+)<\/loc>/g)].map((m) => m[1]));
  }
  return urls;
}

const urls = [...(await sitemapUrls()), ...extras.map((p) => `${base}/${p.replace(/^\//, '')}`)];
let failures = 0;
for (const url of urls) {
  const { status, body } = await text(url);
  const blocks = [...body.matchAll(/<script type="application\/ld\+json"[^>]*>([\s\S]*?)<\/script>/g)].map((m) => m[1]);
  const types = [];
  let ok = true;
  for (const raw of blocks) {
    try {
      const data = JSON.parse(raw);
      for (const node of data['@graph'] || [data]) types.push(node['@type']);
    } catch (e) {
      ok = false;
    }
  }
  const counts = types.reduce((acc, t) => ((acc[t] = (acc[t] || 0) + 1), acc), {});
  const dup = Object.values(counts).some((n) => n > 1);
  if (!ok || dup) failures++;
  console.log(`${status} ${ok ? 'ok ' : 'BAD'}${dup ? ' DUP' : ''} ${url.replace(base, '')} [${types.join(', ')}]`);
}
console.log(
  failures ? `${failures} page(s) with invalid or duplicated JSON-LD` : 'All JSON-LD parses, no duplicate types',
);
process.exit(failures ? 1 : 0);
