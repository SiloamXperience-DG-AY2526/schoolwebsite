# Changelog

## 2.0.0 (2026-11-30): hardening and deployment readiness

- **Security (#82, #84):**
  - All template output is escaped and all input sanitised.
  - Every PHP file has a direct-access guard.
  - Theme security headers, including a report-only CSP.
  - WP version hidden, XML-RPC off, anonymous REST user listing and `?author=` enumeration blocked.
- **Resilience (#84):** `svlti_field()` replaces `get_field()`, so the site survives ACF being deactivated, and a missing-plugin notice appears in WP Admin.
- **Maintainability (#85, #86):**
  - Inline scripts moved into deferred modules in `assets/js/`.
  - Dead templates, patterns and assets removed (about 4,900 lines).
  - `.editorconfig` and a Prettier config added; dev dependencies updated (`npm audit` is clean).
  - Theme header now at version 2.0.0.
- **Accessibility (#87):** WCAG 2.2 AA pass covering focus rings, modal focus handling, ARIA on accordions and filters, target sizes and reduced motion.
- **Performance (#88):** `srcset` and dimensions on images, LCP preload and `fetchpriority`, minified custom CSS, lazy-loaded embeds, emoji script removed.
- **SEO and states (#89):**
  - JSON-LD for EducationalOrganization, Course, Event and BreadcrumbList.
  - Open Graph/Twitter fallback.
  - 404 and search templates.
  - Empty states on listings.
  - Privacy link and embed privacy notes.
- **Deployment (#90):**
  - `npm run package` builds a theme zip.
  - `deploy.yml` is manual-only, dry-runs by default and has a path guard.
  - Docs: README architecture overview, `docs/DEPLOY.md`, CONTRIBUTING, PR template and the engineering checklist.

## 1.x (to 2026-11-29): the PRD build

- **Student work (#1–#56):** page templates, courses, blog, filters, team, milestones, accordions, header and footer.
- **Completion build (#62–#81):**
  - local test harness (#64)
  - site setup tool and redirects (#65)
  - SVLTI Settings (#66)
  - hub pages (#67)
  - Get Involved (#68)
  - Resources (#70)
  - Contact (#71)
  - canonicals (#72)
  - course registration (#73)
  - language switcher (#75)
  - accessibility (#76)
  - handover docs (#77)
  - performance and SEO (#78)
  - final regression (#79)
  - contrast fixes (#80, #81)
