# Engineering checklist

These are the principles a volunteer-run school website needs. A tick means the item was **checked against the code on `master`** on 2026-11-30, by grep or in the local harness, not just assumed. Unticked items say who or what owns them. Items marked **(go-live)** happen on the live server; see HANDOVER.md section 3.

## 1. Security

- [x] Every value printed into HTML is escaped for its context. A grep finds no unescaped dynamic output in `patterns/`, `inc/` or `functions.php` (#82).
- [x] Every input (`$_GET`, `$_POST`, query vars) is unslashed and sanitised before use (#82).
- [x] Admin actions check a nonce and a capability: Site Setup and Settings.
- [x] Every PHP file blocks direct access with `ABSPATH` (#82).
- [x] The only public forms that write to the database are the three in `inc/forms.php`. Every value is validated and cleaned, with a trap field, a same-site check and an hourly limit per visitor. The leftover listing-submission UI was removed (#82, #86).
- [x] Form entries can be read only by Administrators and SVLTI Form Viewers, and deleted only by Administrators (tested per account). They are not in the REST API, search, sitemap or exports.
- [x] Staff roles follow least privilege: Form Viewer and Content Editor (`inc/roles.php`).
- [ ] SVLTI decides how long form entries are kept, and who deletes them. **Owner:** SVLTI.
- [x] Hardening headers: nosniff, Referrer-Policy, Permissions-Policy, X-Frame-Options, and a report-only CSP. Checked on a live response in the harness (#84).
- [ ] The CSP moves from report-only to enforced, **after** a week on live with no violations in the browser console. **Owner:** head of tech.
- [x] Leaks reduced: no generator tag, XML-RPC off, REST `/wp/v2/users` returns 401 to anonymous visitors (checked), `?author=` redirects (#84).
- [x] External links that open in a new tab carry `rel="noopener noreferrer"`.
- [x] No secrets in the repo. `.gitignore` covers env files, keys and logs.
- [x] Dependencies: `npm audit` reports 0 vulnerabilities (#86).
- [ ] **(go-live)** A security plugin with 2FA and login lockout, HTTPS everywhere, and Editor (not Admin) accounts for staff.
- [ ] **(go-live)** Rotate any API keys and SSH keys shared during the build.

## 2. Resilience and correctness

- [x] The site degrades gracefully without plugins: `svlti_field()` is used everywhere (no direct `get_field()` calls left) and an admin notice names missing plugins (#84).
- [x] Every listing has an empty state (#89).
- [x] 404 and search templates. A made-up URL returns 404 with one H1 (checked in the harness) (#89).
- [x] The "Uncategorized" tag is hidden on volunteer projects (`svlti_visible_terms()`, #89).
- [x] JavaScript guards against missing elements, and the browser console was clean on 6 key pages (checked after #85).

## 3. Maintainability

- [x] No inline `<script>` code left in patterns, templates or parts. Behaviour lives in `assets/js/` modules loaded with `defer` (#85).
- [x] Dead code removed (#86).
- [x] `.editorconfig`, `.prettierrc.json` and `.prettierignore` added (#86).
- [x] Functions use the `svlti_` prefix, and every `inc/` file opens with a docblock.
- [x] Theme metadata: version 2.0.0, Requires at least/PHP, text domain, licence (#86).
- [x] Docs: README architecture, CONTRIBUTING, PR template, CHANGELOG, `docs/DEPLOY.md` and this checklist.

## 4. Accessibility (WCAG 2.2 AA)

- [x] 0 serious or critical axe issues on all 43 sitemap URLs at 320, 375, 768 and 1280px (full harness run after #86, spot checks after #87–#90).
- [x] Focus rings, the skip link, landmarks, modal focus trap and return, accordion and filter ARIA, and reduced motion (#76, #87).
- [ ] A manual screen-reader pass (NVDA or VoiceOver) on the home page, the course Enroll dialog and Contact. **Owner:** a volunteer, before launch.

## 5. Performance

- [x] Responsive images with dimensions, lazy-loading below the fold, LCP `fetchpriority`, a self-hosted preloaded font, deferred JS, lazy embeds, no emoji script (#78, #88).
- [ ] **(go-live)** Lighthouse mobile performance ≥ 90 on live hosting (PRD NFR-1). Playground scores (63–82) are pessimistic, so this has to be measured on live. If it falls short, check page caching and image compression first.

## 6. SEO and sharing

- [x] One H1 per page, canonicals, and the core sitemap. Old-URL 301 redirects are in Site Setup (#65, #72).
- [x] JSON-LD (EducationalOrganization, Course, Event, BreadcrumbList) and an OG/Twitter fallback (#89).
- [ ] **(go-live)** Rank Math title and description templates for each post type; submit the sitemap in Search Console.

## 7. Privacy and trust

- [x] A footer privacy link, shown once a privacy page is chosen, plus editable privacy notes under embeds and `youtube-nocookie` (#89).
- [ ] **(go-live)** PDPA consent checkbox and CAPTCHA on every form (HANDOVER.md section 4).

## 8. Deployment readiness

- [x] `deploy.yml` is manual-only, dry-runs by default, has a path guard, and excludes dev files (#90). **GitHub Actions stays disabled.**
- [x] `npm run package` builds a clean theme zip (#90).
- [x] `docs/DEPLOY.md` covers backup, both deploy methods, the smoke test and rollback.
- [ ] **(go-live)** Backups with a test restore, an uptime monitor, and Site Setup run once on live.

## 9. Design system and UX polish (within the SVLTI brand)

Design principles: `finish-plan/v2/DESIGN.md`. This section is updated as the design PRs land.

- [x] Design tokens and one button system (#92)
- [x] Motion layer: hero entrance, subtle scroll reveals, view transitions, progress bar, all respecting reduced motion (#93; checked that nothing stays hidden with JS off or under reduced motion)
- [x] Header and navigation polish (#94; header-check passes at 4 widths)
- [x] One card family across listings, with a whole-card click target and hover lift (#96)
- [x] Dialog motion, Enrol form loading placeholder, accordion animation and field focus states (#98)
- [x] Footer sitemap columns and the Donate page panel layout (#99); home page "Get started" cards (#97)
- [x] Consistent page titles, sized curriculum intro panels, calmer accordions and long-form reading styles (D08)
