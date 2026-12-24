# SVLTI website: handover

For Rohan (server and setup) and SVLTI staff (content). Plain English, short sections, tick the boxes as you go.

**Status date:** 29 Nov 2026. The PRD is still marked "Drafting", so any field the PRD lists as TBC is built as an *optional* field. Leave it blank and that part of the page is hidden or shows a neutral "coming soon". Nothing on the site should ever show `[TBC]` or placeholder text.

---

## 1. What's done

All 21 PRD pages exist in the theme and are created by one button (section 3, step 1). "Needs content" means the page works but SVLTI must supply the real text, links or photos (section 2).

| ID | Page | URL | Status |
|---|---|---|---|
| 1.0 | About Us | `/about` | Done: hub with cards for its child pages |
| 1.1 | Our Story | `/about/our-story` | Built. **Needs content** (starter text is created, replace it) |
| 1.2 | Mission, Vision & Values | `/about/mission-vision-values` | Built. **Needs content** |
| 1.3 | Milestones | `/about/milestones` | Built (timeline, side panel, "What's Next"). **Needs content** |
| 1.4 | Our People | `/about/our-people` | Built (grouped team grid, profile pop-up). **Needs content** |
| 2.0 | Get Involved | `/get-involved` | Done: hub with Donate and Volunteer buttons |
| 2.1 | Donate | `/get-involved/donate` | Built. **Needs payment link** |
| 2.2 | Volunteer | `/get-involved/volunteer` | Built (form and project list). **Needs form link** |
| 3.0 | Student Curriculum | `/curriculum` | Done: hub |
| 3.1 | Course Catalogue | `/curriculum/courses` | Built (search, filters, Enroll pop-up). **Needs courses** |
| 3.2 | Policies | `/curriculum/policies` | Built (accordion). **Needs content** |
| 3.3 | Student Conduct | `/curriculum/student-conduct` | Built. **Needs content** |
| 3.4 | Assessments | `/curriculum/assessments` | Built. **Needs content** |
| 3.5 | Fees | `/curriculum/fees` | Built. **Needs fee figures** |
| 4.0 | Resources | `/resources` | Done: hub |
| 4.1 | Internship Opportunities | `/resources/internships` | Built (job listing, empty state). **Needs jobs** |
| 4.2 | Events | `/resources/events` | Built (upcoming list, type filter, empty state). **Needs events** |
| 4.3 | News | `/resources/news` | Built (blog feed, empty state). **Needs posts** |
| 5.0 | Contact Us | `/contact` | Done: hub with address and phone |
| 5.1 | General Inquiries | `/contact/general-inquiries` | Built. **Needs form** (section 4) |
| 5.2 | Our Location | `/contact/location` | Built. **Needs address and map** |

Also done: language switcher (Google Translate, same page), canonical tags on `/curriculum/*` and `/resources/*`, old URLs redirect to the new ones, accessibility and colour-contrast fixes.

**Not code, so not done:** everything in section 3 (server, security, backups, analytics).

> If a page looks like an old version after deploy, it was created earlier with an old template. Edit the page and under **Page → Template** pick the right one (Donate → `donate`, Volunteer → `volunteer`, Fees → `fees`, Policies → `how-we-work`). Site Setup never overwrites a template that is already set.

---

## Staff accounts

| Who | Role to choose | Can do | Cannot do |
| --- | --- | --- | --- |
| Normal visitor | No account | Read the website and fill in forms | Anything in WP Admin |
| Staff who handle inquiries | **SVLTI Form Viewer** | See who filled in each form, read the details, download them as a spreadsheet | Edit the website, delete entries |
| Staff who update the website | **SVLTI Content Editor** | Edit pages, courses, events, news, team, milestones and Pages → Home Page Text | See form entries, change SVLTI Settings (payment link, forms), plugins or accounts |
| Head of tech | Administrator | Everything, including deleting form entries | |

Create an account in Users → Add New and choose the role. Use one account per person, never a shared login, and turn on 2FA for all of them.

**Form entries are personal data.** They are in WP Admin → Form Submissions. Agree with SVLTI how long to keep them, and delete old ones. Tools → Export Personal Data and Erase Personal Data include them.

## 2. What SVLTI must provide

Anything left empty is hidden or shows "coming soon". Nothing breaks.

**Received in December 2026 and already in the theme:** home page (Who we are, Programs), About Us, Our Story, Donate, Volunteer, Events and Internships text, Student Conduct, Assessments, the English, Computer Literacy and Hospitality and Tourism courses, and 7 milestones with photos. Tools → SVLTI Site Setup adds the pages, courses and milestones once; after that, edit them in WP Admin. Running it again never overwrites edits or brings back deleted items.

**Still missing from that document:**

- [ ] Course length, level, start date, mode, fees, quota and student quotes for every course.
- [ ] Details for Character Development and Foundational Skills, Food and Beverage Preparation, Beauty and Personal Wellness, and Business and Retail. These four courses are saved as **drafts**: complete and publish each one. The home page then links to it automatically.
- [ ] Assessments: scores or grades, pass mark, awarding body, recognition status, re-assessment, appeals, and how employers check a certificate.
- [ ] Fees: amounts, what they cover, how to pay, help with fees, refunds.
- [ ] Student Conduct: safeguarding policy link, a phone number for concerns, and how often parents are updated.
- [ ] Policies, and Mission, Vision and Values: marked "tbc" by SVLTI. **The text on those pages is still the team's starter text, not approved wording.**
- [ ] Donate: links to the Brick by Brick and Sponsoring A Room campaigns.
- [ ] Milestones: the status of the 2025 building permits (shown as "In Progress") and full-size photos (the current ones are small crops from a slide).
- [ ] Our People, FAQs, events, news and the newsletter link.

**Site-wide values live in WP Admin → SVLTI Settings** (left menu). Click **Save changes** after editing.

### About
- [x] **Our Story copy**: received December 2026. Edit it in Pages → *Our Story*.
- [ ] **Mission, Vision & Values copy**: Pages → *Mission, Vision & Values* → edit. Replace the starter text.
- [ ] **Team list and photos**: Team Members → Add New (or edit). Fill in Name, Role, One short sentence, **Level** (decides the group they appear in, e.g. Head, Deputies), Bio, Year joined. Work contact only shows if **Show work contact publicly** is ticked. *SVLTI must confirm the Levels and their order.*
- [ ] **Milestones**: Milestones → Add New. Fill in Title, Period label, Start year, End year, Status (Completed / In Progress / Period of Disruption), Short summary, Highlights, Featured Image.
- [ ] **Building-permit status**: add it as a Milestone (set its Status) and explain it in the milestone description. There is no separate permit field.
- [ ] **"What's Next" block**: SVLTI Settings → Milestones → heading, text and button label. The "See Upcoming Events" button only shows once the Events page is published.

### Courses and fees
- [ ] **Courses**: Courses → Add New. Fill in Title, Excerpt, Duration, Learning Mode, Pillars (subject area), Prerequisites, Schedule, Location, Availability, Fees, Learning Outcomes, Skills Gained, Course Topics, Assessment Details, Learning Resources, Next intake, Places left.
- [ ] **Registration status per course**: Courses → edit course → **Registration status**. Closed or full courses show a status instead of the Enroll button.
- [ ] **One Google Form link per course**: Courses → edit course → **Registration form link**. Optional: **Form course prefill parameter** (for example `entry.123456`) fills the course name into the form.
- [ ] **Fallback registration form**: SVLTI Settings → Forms → Default course registration form link (used by any course with no link of its own). With no link at all, the website shows its own registration form on courses whose status is Open.
- [ ] **Fees**: Courses → edit course → Fee (US$), Fee (riel), What the fee includes, and Duration. The table on the Fees page builds itself from these. Text under the table: Pages → *Fees*.
- [ ] **Quotes from past students, level and class size**: Courses → edit course. Use real quotes only, with permission.

### Policies, conduct and assessments
- [ ] **Policies**: Pages → *Policies* → edit. Each "Details" block is one policy.
- [ ] **Student Conduct** and **Assessments**: first version received December 2026. Pages → *Student Conduct* or *Assessments* → edit. Each "Details" block is one item that opens and closes; add, remove or reorder them.

### Get Involved
- [ ] **Donation payment link**: SVLTI Settings → Donations → **Payment link** (button label and introduction are there too). With no link the Donate button is hidden.
- [ ] **Donation receipt request**: SVLTI Settings → Donations → **Receipt request form link**.
- [ ] **Donation process wording**: SVLTI Settings → Donations → **Donation introduction**.
- [ ] **Campaign links and what a gift pays for**: SVLTI Settings → Donations.
- [x] **Volunteer sign-up form**: SVLTI's existing Google Form (supplied 23 Dec 2026) is set in SVLTI Settings → Forms → **Volunteer form link**. Its answers stay in that Google Form. Empty the box to use the website's own form instead, whose entries appear in Form Submissions.
- [ ] **Donation Google Form**: SVLTI asked to link Donate to their existing Google Form. Paste its link in SVLTI Settings → Donations → **Payment link**, and set **Payment button label** to something like "Tell us about your gift".
- [ ] **Volunteer projects**: Volunteer Projects → Add New. Fill in Tasks, Slots, Location.
- [ ] **Volunteer process wording**: Pages → *Volunteer* → edit.

### Resources
- [ ] **Internships**: Jobs → Add New (dashboard guide, 2.5).
- [ ] **Events**: Upcoming Events → Add New. Event Start is required or the event is not listed. Set the event type for the filter. Optional: Cost, Registration link (Register button), and after the event a Result line and a Featured Image.
- [ ] **News**: Blogs → Add New (dashboard guide, 2.4). Tick **Featured story** to show it large at the top. Newsletter box: SVLTI Settings → News.

### Contact
- [ ] **Email, phone, address**: SVLTI Settings → Contact. These also feed the footer and the Contact hub.
- [ ] **Map**: SVLTI Settings → Contact → **Google Maps link** (in Google Maps: Share → Embed a map → paste it; a normal link shows a "View on Google Maps" link instead).
- [ ] **Social links** (optional): SVLTI Settings → Social media.
- [ ] **Response-time wording**: Pages → *General Inquiries* → edit (starter text "We usually reply within 2–3 business days.").
- [x] **General Inquiries form**: the website has its own. A notice without personal details goes to the contact email for each entry. To use WPForms instead, follow section 4.
- [ ] **Spam check (optional, recommended)**: create a free Cloudflare Turnstile widget and paste both keys into SVLTI Settings → Forms. Without keys, the forms still have the hidden trap field and the hourly limit.
- [ ] **FAQs**: Pages → *General Inquiries* → add a "Details" block for each question.

### Languages
- [ ] **Approved languages**: SVLTI Settings → Languages, one per line as `code Name`, for example `km Khmer` or `zh-CN Chinese`. English is always first. Leave empty to hide the switcher. These are Google machine translations, so SVLTI should accept that. Until Settings is first saved the site offers Khmer only.

---

## 3. Go-live checklist for Rohan

Do these in order on the live server. **Take a backup first** (see step 7).

1. - [ ] **Run SVLTI Site Setup.** WP Admin → Tools → SVLTI Site Setup → run. It creates the 21 pages, sets parents and templates, and adds the old-URL redirects. Safe to run twice and never overwrites existing content. Also set Settings → Permalinks to **Post name** and Settings → Reading → homepage. *Verify:* every URL in the section 1 table opens (no 404), and `/how-we-work`, `/courses`, `/blog`, `/find-us`, `/meet-the-team`, `/join-us` redirect to the new pages.
2. - [ ] **Staff logins.** Users → Add New, role **Editor** (not Administrator), one login per person. *Verify:* log in as an Editor. They can edit pages and content but can't see Plugins or Settings.
3. - [ ] **Security plugin, 2FA, login lockout (NFR-11).** Install one security plugin (for example Wordfence or Solid Security). Turn on 2FA for Administrators and Editors and lock out after repeated failed logins. *Verify:* 5 wrong passwords lock the login, and an account without a 2FA code can't get in.
4. - [ ] **HTTPS and redirect (NFR-9).** Valid certificate, and `http://` redirects to `https://`. Settings → General: both URLs start with `https://`. *Verify:* `http://<site>` lands on `https://<site>` with a padlock and no mixed-content warnings in the browser console. Once HTTPS works, the theme sends HSTS by itself (browsers then refuse plain HTTP for a year); turn it off with the `svlti_send_hsts` filter if the site must ever go back to HTTP.
5. - [ ] **Form CAPTCHA and PDPA consent (NFR-10).** Turn on CAPTCHA (reCAPTCHA v3, hCaptcha or Turnstile) and the honeypot on the General Inquiries form. Every form (inquiry, volunteer, registration) needs the PDPA notice and a consent checkbox. Submissions must be visible to admins only. *Verify:* submit a test with the checkbox empty (refused), then ticked (goes through). Log in as an Editor and confirm they can't open the entries.
6. - [ ] **Plugin updates and clean-up (NFR-12).** Dashboard → Updates: update core and all plugins, delete unused plugins and themes, turn on auto-updates for security releases. *Verify:* the Updates screen says "up to date" and Plugins has no inactive items.
7. - [ ] **Backups and one test restore (NFR-15).** Daily database and weekly full backups, stored off the server. Do one **test restore** to a staging copy. *Verify:* the restored copy loads with recent content. Note the date of the test.
8. - [ ] **UptimeRobot (NFR-14).** Add an HTTPS monitor for the home page (5-minute interval) with email alerts to SVLTI and Rohan. *Verify:* the monitor shows "Up" and a test alert arrives. The target is 99.5% uptime.
9. - [ ] **Site Kit and Rank Math (Improvement 4).** Install Site Kit by Google, connect Google Analytics 4 and Search Console. In Rank Math finish the setup wizard, enable the post types (courses, jobs, blogs, events, volunteer projects) and submit `/sitemap_index.xml` in Search Console. *Verify:* the Site Kit dashboard shows data within a day, the sitemap loads and lists every page, and each page has its own title and description (NFR-4).
10. - [ ] **Deploy: `SSH_KEY`, Actions, test deploy.** GitHub Actions is **off** on purpose. In the repo, Settings → Secrets and variables → Actions, check `SSH_KEY` exists and matches a key authorised for user `bitnami` on the server. Then enable Actions and run **Deploy SVLTI Website** from the Actions tab (Run workflow). Leave **dry_run** ticked the first time: it lists what rsync would upload and delete without changing anything. Then run it again unticked. Or skip Actions completely and upload the zip from `npm run package` (see `docs/DEPLOY.md`). *Verify:* the run is green, the theme folder on the server has the new `assets/css/main.css`, and the site still loads. If it fails, turn Actions off again.
11. - [ ] **Lighthouse on the live server (NFR-1, 2, 4, 5, 7).** In Chrome run Lighthouse (mobile) on home, `/curriculum/courses`, `/about/milestones`, `/about/our-people` and `/contact/general-inquiries`. *Verify:* Performance, Accessibility and SEO each ≥ 90; LCP ≤ 2.5 s, CLS ≤ 0.1, TBT ≤ 200 ms; no sideways scroll at 320 px. Playground scores aren't the live server's, so the live result is the one that counts. If performance is low, check caching and image compression first.
12. - [ ] **Browsers (NFR-6).** Open the main pages in the latest 2 versions of Chrome, Safari (including iPhone), Firefox and Edge.

---

## 4. Forms setup

### HANDOVER: forms. General Inquiries form with WPForms (Lite is enough), no code

1. Install and activate WPForms Lite. WPForms > Add New > "Simple Contact Form", name it "General Inquiries".
2. Fields (in order): Name (required); Email (required); Inquiry Type (Dropdown, required: Parent, Student, Partner, Volunteer, Donor, Other); "If Others, please specify" (Single Line Text, Conditional Logic: show only when Inquiry Type is Other); Message (Paragraph Text, required).
3. Add an HTML field under Message: "Please do not include passwords or sensitive personal information."
4. PDPA consent: add a Checkboxes field (required), single choice: "I consent to SVLTI collecting and using my personal data to respond to this inquiry, in line with the PDPA." Link the privacy notice in the label.
5. Settings > General: Submit button text "Send message". Enable "Enable anti-spam honeypot". Under WPForms > Settings > CAPTCHA choose reCAPTCHA v3 or hCaptcha/Turnstile, enter the site and secret keys, then Settings > Spam Protection and Security > enable CAPTCHA on this form.
6. Settings > Confirmations: type Message, text "Thank you, we will get back to you."
7. Settings > Notifications: Notification 1 to the school inbox ({admin_email} or the contact email), reply-to = the user Email field. Add Notification 2 (acknowledgment): Send To = the Email field, From name = school name, subject "We received your message", message "Thank you for contacting SVLTI. We usually reply within 2-3 business days." plus {all_fields}.
8. Submissions are stored in WPForms > Entries (admins only). Keep it that way for PDPA.
9. Optional Google Sheets: WPForms Pro "Google Sheets" addon, or free alternative: Make/Zapier/Uncanny "Webhooks" to a sheet. Not required.
10. Embed: WPForms > All Forms, copy the shortcode (e.g. [wpforms id="123"]) and paste it into SVLTI Settings > "General Inquiries form". Backup: create a Google Form with the same fields, paste its link there instead (it then embeds with an "Open in new tab" link). Test a real submission and check the acknowledgment email lands (use an SMTP plugin such as WP Mail SMTP so it is not marked as spam).

### Other handover notes

- **Course registration:** one Google Form per course category, linked from each course (section 2). Enroll opens it in a pop-up with "Open in new tab" and "Close". Per the PRD: required fields marked, no unnecessary personal data, and a confirmation saying what happens next and who to contact. Add the PDPA consent tick box.
- **Volunteer and donation receipt:** Google Form links in SVLTI Settings → Forms and → Donations.
- **Short links:** `forms.gle` links cannot be embedded, so they show as a button that opens the form. Use the long `docs.google.com/forms/...` link to get the embed.
- **Fallbacks:** with no General Inquiries form the page shows the contact email, then "coming soon". With no course link, Enroll uses the default form, then the General Inquiries page.
- **Languages:** machine translation by Google, list set in SVLTI Settings → Languages. Google may be blocked on some networks.
- **Roles:** use Editor for staff. SVLTI Settings and Site Setup need Administrator.
- **Canonical tags:** if Rank Math or Yoast is active it supplies them (the theme matches its output). Without them the theme prints its own.

---

## 5. Developer notes

- **Test harness:** see `dev/README.md`. Run `npm install && npx playwright install chromium`, then `npm run dev:wp` (WordPress Playground on `http://127.0.0.1:9400`, admin / password, resets on every start). `npm run check:pages` writes screenshots at 320/375/768/1280, axe results and optional Lighthouse to `dev/report/report.md`. In Git Bash prefix Playground commands that use `--mount` with `MSYS_NO_PATHCONV=1`.
- **Theme layout:** block templates in `templates/`, PHP patterns in `patterns/`, parts in `parts/`, ACF JSON (post types, fields) in `acf-json/`. Styles: edit `tailwind.css`, then `npm run build` creates `assets/css/main.css`. The deploy workflow also builds it.
- **Settings:** `inc/svlti-settings.php`. One option `svlti_settings`. Helpers: `svlti_setting($key)`, `svlti_has_setting($key)`, `svlti_render_form($key, $label)` (shortcode, Google Form iframe or link; false when empty), `svlti_render_map()`, `svlti_google_form_embed_url($url)`. Shortcodes: `[svlti_setting key=""]`, `[svlti_contact]`, `[svlti_social]`. Block binding source `svlti/setting`. To add a setting, add it in `svlti_settings_fields()`.
- **Other helpers:** `inc/courses.php` (course status, Enroll dialog, `assets/js/course-enrol.js`), `inc/hub.php` (`[svlti_hub_cards]`, `[svlti_hub_extras]`), `inc/seo.php` (`svlti_current_canonical()`), `inc/language.php` (switcher, `assets/js/language-switcher.js`).
- **Site Setup:** `inc/site-setup.php`. `svlti_setup_pages()` is the page tree (title, template, starter pattern). `svlti_site_setup_run()` creates or repairs it.
- **Redirect map:** `svlti_redirect_map()` in `inc/site-setup.php` (old path to new path, served as 301 on `template_redirect`). It skips a path that is now a real page and skips a target page that does not exist. Main entries: `how-we-work` to `curriculum/policies`; `how-we-work/{assessments,conduct,fees,internship,feedback}` to their new pages; `courses` to `curriculum/courses`; `internships` and `courses/jobs` to `resources/internships`; `events` and `upcoming-events` to `resources/events`; `news`, `blog`, `blogs` to `resources/news`; `find-us` to `contact/location`; `meet-the-team` and `people` to `about/our-people`; `join-us` and `projects` to `get-involved/volunteer`.
- **Deploy:** `.github/workflows/deploy.yml` (Node 20, `npm ci`, `npm run build`, rsync of theme files only, no `--delete`). Actions stays off until Rohan enables it.
- **Gotchas:** Rank Math prints nothing in Playground (SQLite), so check its path by reading the code. `sed -i` in Git Bash strips CRs from CRLF files. Playground is not the live server.
