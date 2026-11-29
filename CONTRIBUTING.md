# Contributing

Thanks for helping SVLTI. These rules keep the site safe and easy to maintain for the people who come after you.

## Workflow

1. Branch from the latest `master`: `git fetch origin && git checkout -b <area>/<short-name> origin/master`. Never push to `master`.
2. Make the change, then run `npm run build` if you touched any Tailwind classes, and commit the rebuilt `assets/css/main.css` and `custom.min.css`.
3. Run the harness on the pages you changed, or on everything if you changed shared parts (header, footer, `functions.php`, CSS, JS). See the README.
4. Open a PR using the template and fill in the **Harness** section with real results. Someone else reviews and merges it.
5. **Never enable GitHub Actions**, and never edit the deploy secrets. Deploying is the head of tech's call (see `docs/DEPLOY.md`).

## Code rules

- **Escape every output** for its context: `esc_html`, `esc_attr`, `esc_url`, or `wp_kses_post` for trusted HTML. Build HTML strings from escaped parts.
- **Sanitise every input:** `wp_unslash` and then `sanitize_text_field`, `sanitize_title`, `absint` and so on. Never loop over raw `$_GET` or `$_POST`.
- Admin actions need a **nonce** and a **capability check**.
- Every PHP file starts with `defined('ABSPATH') || exit;`.
- Read custom fields with **`svlti_field()`**, not `get_field()`, so the site survives ACF being off.
- Read SVLTI-supplied values with `svlti_setting()`. **If a value is empty, hide its UI.** Never ship placeholder text (`[TBC]`, lorem ipsum, example.com) or invented facts, figures or quotes.
- JavaScript goes in `assets/js/<feature>.js`, enqueued with `defer`. No inline `<script>` or `onclick=` handlers, and no `innerHTML` with dynamic data.
- Add no third-party scripts, fonts or CDNs without agreement; they also need adding to the CSP in `inc/security.php`.
- Accessibility: one H1 per page, visible focus rings, labels on every control, 4.5:1 contrast, and `prefers-reduced-motion` respected.
- Prefix PHP functions with `svlti_`.

## Line endings

Some files use CRLF and others use LF. **Keep each file's existing endings.** Before committing, run `git diff --stat`: if a small edit shows the whole file as changed, the endings were rewritten. In Git Bash, plain `sed -i` strips CRs; use `sed -b -i`, or `git -c core.autocrlf=false add <file>`.

## Where things go

See the Architecture section of the README. In short: page layouts go in `templates/`, dynamic sections in `patterns/`, PHP logic in a focused `inc/` file, and fields and post types in `acf-json/` (edit them in WP Admin with ACF, which writes the JSON).
