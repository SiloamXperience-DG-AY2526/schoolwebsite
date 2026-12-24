# Changelog

## 2.4.0 (2026-12-24): design and security pass

- **Headings:** page and section headings use Bricolage Grotesque (self-hosted, SIL Open Font License; body text stays DM Sans).
- **Backgrounds:** one flat light ground on every page instead of the white-to-blue fade, running down to the footer. The home photos sit on a solid light green, and the Core Values panel is white.
- **Cards with no photo yet** (courses, news, volunteer projects) show the first letter of their title on the brand green instead of an empty box. Add a featured image and the photo shows instead.
- **Home:** the key numbers are larger; on phones the mission photos take less space.
- **Security:** the theme and plugin code editors are removed from WP Admin, and the site sends three more protective headers (HSTS on HTTPS only, cross-origin opener policy, no cross-domain policy files).

## 2.3.2 (2026-12-24): PRD check

- **General Inquiries:** an "If other, please specify" field (shown and required only for Other), the note not to include passwords or sensitive details, PDPA consent wording, and an acknowledgment email to the person (fixed wording, nothing they typed).
- **Course registration:** a "Check your details" step before sending, a help line beside the form and in every thank-you message.
- **Course cards:** show the level. **Student Conduct:** a search box, like Policies.
- **Spam check:** optional Cloudflare Turnstile on the website's own forms (SVLTI Settings → Forms).

## 2.3.1 (2026-12-24): SVLTI feedback

- **Our People:** profiles are text only (name, role, one sentence, and a pop-up with the bio), so no photos need choosing. The Profile Image field is gone.
- **Volunteer:** the sign-up uses SVLTI's existing Google Form (SVLTI Settings → Forms → Volunteer form link). Its answers stay in that Google Form, not in Form Submissions.

## 2.3.0 (2026-12-14): staff accounts, own forms and SVLTI's requests

- **Accounts:** two new roles. SVLTI Form Viewer sees form entries only; SVLTI Content Editor edits content only.
- **Forms:** the website now has its own inquiry, volunteer and course registration forms. Entries are stored in WP Admin → Form Submissions, with a spreadsheet download. A Google Form or plugin form set in SVLTI Settings still takes over.
- **Fees:** the table (length, US$, riel, what is included) builds itself from the courses. The old fee fields needed the paid version of ACF, so they could not be filled in.
- **Events:** cost, who it is for and a Register button; past events show a photo and a result line.
- **News:** a featured story and a newsletter box. **Courses:** student quotes, level and class size. **Our People:** one short sentence. **General Inquiries:** FAQs. **Donate:** campaign buttons and what a gift pays for. Each part is hidden until it is filled in.
- **Previews:** `npm run preview` runs the site locally with one command, and `dev/blueprint-browser.json` opens it in a browser from a link (see README).
- **Editable text:** Policies, Student Conduct, Assessments and Fees are edited in the page editor, and the home page in Pages → Home Page Text. Their text used to be fixed in the code.

## 2.2.0 (2026-12-14): SVLTI content

- **Home page:** "Who we are" with SVLTI's reach in numbers, and the seven Programs.
- **Pages:** About Us, Our Story, Donate, Volunteer, Events and Internships text from SVLTI. Starter text that said the school is already open is gone.
- **Student Conduct and Assessments:** SVLTI's wording. The "Year 1/2/3 Schedule Link" placeholders are removed.
- **Courses and milestones:** Tools → SVLTI Site Setup now adds SVLTI's courses (three published, four drafts) and seven milestones with photos, once. It never overwrites edits.
- **Course pages:** empty tabs, empty card details and "Details to be confirmed" are hidden. A course without a photo shows a brand gradient instead of another company's logo.
- **News categories:** Student Stories, Building Progress, Events, Graduations, Reports.
- `dev/blueprint-content.json` boots the local site with only the real content, no samples.

## 2.1.0 (2026-11-30): design polish

- **Cards (#96):** one card family across courses, news, projects, jobs, events, hub and team cards. The whole card is clickable, it lifts on hover, and cards without a photo show a brand-tint panel. Also fixes cards pushed out of line by WordPress's 24px flow-layout margin.
- **Home page (#97):**
  - a larger hero headline and a second button, "Explore courses"
  - a light section intro in place of the dark band
  - no more full-screen-height gaps
  - core values as a chip grid
  - a new "Get started" section (Courses, Volunteer, Donate)
  - a mission photo collage that fits on phones
- **Dialogs and forms (#98):**
  - the Enrol and team dialogs fade and rise in
  - a loading placeholder for the Enrol form
  - accordions animate open
  - form fields get a brand focus glow and accent colour
- **Footer and giving (#99):** a footer with four labelled link columns, and the Donate page as a brand panel plus a receipt card.
- **Inner pages (D08):**
  - one page-title style
  - curriculum intro panels sized to their content and stacked on phones
  - calmer accordion colours
  - long-form reading styles for news posts and plain pages
- Earlier in 2.x: design tokens and buttons (#92), the motion layer (#93) and header polish (#94).
- Theme version 2.1.0, so WordPress refreshes its cached pattern list on update.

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
