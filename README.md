# SVLTI Theme

The WordPress block theme for the Siloam Vocational & Life Skills Training Institute (SVLTI) website. It covers the pages, courses, events, news, team, internships and volunteer projects.

- **Staff guide, content checklist and go-live list:** [HANDOVER.md](HANDOVER.md)
- **How to deploy and roll back:** [docs/DEPLOY.md](docs/DEPLOY.md)
- **Engineering checklist (what's done, what's open):** [docs/ENGINEERING-CHECKLIST.md](docs/ENGINEERING-CHECKLIST.md)
- **Contributing (future volunteers, start here):** [CONTRIBUTING.md](CONTRIBUTING.md)
- **Changes:** [CHANGELOG.md](CHANGELOG.md)

## See the site

- **In the browser, nothing to install:** [open the site](https://playground.wordpress.net/?login=no&blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2FSiloamXperience-DG-AY2526%2Fschoolwebsite%2Fmaster%2Fdev%2Fblueprint-browser.json), or [open it at the staff login](https://playground.wordpress.net/?login=no&url=%2Fwp-login.php&blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2FSiloamXperience-DG-AY2526%2Fschoolwebsite%2Fmaster%2Fdev%2Fblueprint-browser.json). It takes about 30 seconds and runs only in your browser.
- **On your computer:** install [Node.js](https://nodejs.org) (LTS), download this repository, open a terminal in its folder and run `npm run preview`. Ctrl+C stops it.

Both use SVLTI's real content and test accounts: `admin`, `editor` (Content Editor) and `viewer` (Form Viewer), password `password`. They are throwaway copies: nothing reaches the live website.

## Requirements

- WordPress 6.3+ and PHP 7.4+.
- **Advanced Custom Fields** (free) is required. It provides the custom post types and fields, which live as JSON in `acf-json/`. If ACF is missing, the site degrades instead of crashing, and WP Admin shows a notice.
- **Rank Math SEO** and **Site Kit by Google** are recommended. The theme has its own fallbacks for canonicals, Open Graph tags and JSON-LD, and it steps aside when Rank Math outputs the same thing.

## Architecture

```
style.css, theme.json     theme header; design tokens (palette, fonts, spacing)
functions.php             setup, asset enqueueing, and loads the inc/ modules
inc/                      one file per concern (below)
templates/                block templates: one per page type, plus 404 and search
parts/                    header and footer template parts
patterns/                 PHP block patterns, the dynamic sections; grouped by area:
                          home, about, courses, blog, people, contact, page, how-we-work
acf-json/                 ACF field groups and post types (ACF syncs them automatically)
assets/css/               main.css (built by Tailwind, committed), custom.css plus custom.min.css, editor.css
assets/js/                small vanilla modules, enqueued with defer, only where needed
assets/fonts/, images/    self-hosted DM Sans; theme images
dev/                      local test harness and build scripts (never deployed)
```

**Post types** (from `acf-json/`): course, milestone, upcoming-events, team-member, volunteer-project, job, blogs.

**`inc/` modules**

| File                 | What it does                                                                                                                                                                                                                                                           |
| -------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `svlti-settings.php` | The **SVLTI Settings** admin page. It holds every value SVLTI supplies (contact details, form links, payment link, languages, social links). Read values with `svlti_setting('key')` and test them with `svlti_has_setting('key')`. Rule: an empty value hides its UI. |
| `site-setup.php`     | **Tools → SVLTI Site Setup.** Creates the 21 PRD pages with their parents and templates, plus the 301 redirects from old URLs. It is safe to run twice. Call it in code with `svlti_site_setup_run()`.                                                                 |
| `roles.php`          | The two staff roles: SVLTI Form Viewer and SVLTI Content Editor.                                                                                                                                                                                                       |
| `forms.php`          | The website's own forms (inquiry, volunteer, course registration), used when no external form is set.                                                                                                                                                                  |
| `submissions.php`    | Stores form entries and shows them in WP Admin → Form Submissions, with CSV download and privacy export/erase.                                                                                                                                                         |
| `page-text.php`      | Staff-editable text: accordions made from a page's Details blocks, and Pages → Home Page Text.                                                                                                                                                                         |
| `site-content.php`   | SVLTI's courses and milestones (December 2026). Site Setup adds each one once and never overwrites edits. Page text is in `patterns/content/`.                                                                                                                         |
| `courses.php`        | Course registration: status, the form source (course field, then the Settings default, then the contact link) and the Enrol dialog.                                                                                                                                    |
| `hub.php`            | Shortcodes for hub pages: `[svlti_hub_cards]` and `[svlti_hub_extras]`.                                                                                                                                                                                                |
| `plugins.php`        | `svlti_field()`, a safe stand-in for ACF's `get_field()`, plus the missing-plugin admin notice. **Always use `svlti_field()`, never `get_field()`.**                                                                                                                   |
| `security.php`       | Security headers (nosniff, Referrer-Policy, Permissions-Policy, X-Frame-Options, report-only CSP). Also hides the WP version, turns off XML-RPC, blocks anonymous REST user listing, and blocks `?author=` enumeration.                                                |
| `seo.php`            | Canonical URLs (filter query args never appear in the canonical) and an Open Graph/Twitter fallback when Rank Math is off.                                                                                                                                             |
| `schema.php`         | JSON-LD: EducationalOrganization, Course, Event and BreadcrumbList. A type is skipped when Rank Math already outputs it.                                                                                                                                               |
| `privacy.php`        | `[svlti_privacy_link]` (shown only once a privacy page is chosen) and the editable privacy notes under embeds.                                                                                                                                                         |
| `performance.php`    | Self-hosted font preload, image dimensions, `srcset` and lazy-loading, LCP `fetchpriority`, emoji script removal.                                                                                                                                                      |
| `language.php`       | The language switcher, which uses Google Translate and loads only when languages are set in Settings.                                                                                                                                                                  |

## Develop locally

You need Node 20+ and Git. PHP and Docker are **not** needed: the harness runs WordPress in [WordPress Playground](https://wordpress.github.io/wordpress-playground/).

```bash
npm ci
npx playwright install chromium
npm run build        # Tailwind -> assets/css/main.css, and custom.css -> custom.min.css (commit both)

# Boot a fresh local site with the theme mounted (about 1-3 min, wait for "Ready!"). Admin is admin / password.
# In Git Bash, MSYS_NO_PATHCONV=1 is required.
MSYS_NO_PATHCONV=1 npx @wp-playground/cli server --port=9400 --blueprint=dev/blueprint-perf.json --mount=.:/wordpress/wp-content/themes/svlti-theme

# Check every sitemap URL at 320/375/768/1280px: HTTP status, one H1, no sideways scroll, axe serious/critical.
node dev/check-pages.mjs                         # report: dev/report/report.md
node dev/check-pages.mjs http://127.0.0.1:9400 about/ curriculum/courses/ --lighthouse
```

The Playground site resets on every boot, and its sample content is marked SAMPLE. Rank Math, Site Kit and Google Translate don't run there, and its performance scores are pessimistic. More harness notes are in `dev/README.md`.

Other scripts: `npm run lint` (Prettier check) and `npm run package` (writes the theme zip to `dist/`, see [docs/DEPLOY.md](docs/DEPLOY.md)).
