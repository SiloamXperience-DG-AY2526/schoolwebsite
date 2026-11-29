# Deploying the SVLTI theme

The theme lives on the live server at `/opt/bitnami/wordpress/wp-content/themes/svlti-theme/`.

You can deploy in two ways:

- **A. Theme zip upload.** It needs no GitHub setup. Start with this.
- **B. The GitHub Actions workflow.** It rsyncs over SSH. **GitHub Actions is turned off for this repo on purpose**, and turning it on is the head of tech's decision.

Merging to `master` never deploys anything by itself.

## Before any deploy

1. **Back up.** Take a full backup (database plus `wp-content`) and confirm it finished. See HANDOVER.md, go-live step 7.
2. **Check `master` locally.** Run `npm ci && npm run build`, boot the harness and run `node dev/check-pages.mjs`. Every row must show 200, one H1, no overflow, and 0 serious or critical axe issues. See the README.
3. **Required plugins on the server:** Advanced Custom Fields (required); Rank Math SEO and Site Kit by Google (recommended). If ACF is missing, WP Admin shows a notice.

## A. Theme zip (manual)

```bash
npm ci
npm run package        # builds the CSS, then writes dist/svlti-theme-<version>.zip
```

The zip contains only runtime files, inside one `svlti-theme/` folder. In WP Admin, go to **Appearance → Themes → Add New → Upload Theme**, choose the zip, and confirm **Replace current with uploaded**.

## B. GitHub Actions (`.github/workflows/deploy.yml`)

The workflow is **manual only**: it has no `push` trigger.

- A guard step refuses any destination outside the theme folder.
- Only runtime files are uploaded; `dev/`, docs, Tailwind sources, package files and dotfiles are excluded.
- The workflow uses `--delete-after`, so files deleted from the repo are also deleted from the server's theme folder. Paths that are excluded are never deleted.

First-time setup:

1. In repo Settings → Secrets and variables → Actions, check that `SSH_KEY` exists and matches a key authorised for user `bitnami` on the server.
2. Turn Actions on. Run **Deploy SVLTI Website** with **dry_run ticked** (the default). Read the rsync output: it lists what would be uploaded and deleted, and changes nothing.
3. If the list looks right, run it again with dry_run unticked.

## After deploying: first time on a new site

Follow HANDOVER.md section 3 in order:

1. Tools → SVLTI Site Setup.
2. Permalinks set to Post name.
3. Staff get Editor accounts.
4. Security plugin with 2FA, then HTTPS, then backups, then uptime monitoring.
5. Site Kit and Rank Math.
6. Lighthouse on the live site.

## Smoke test after every deploy

Open these and check that each loads, shows the right header and footer, and has no console errors:

- `/`
- `/curriculum/courses/` and one course (open the Enroll dialog)
- `/about/our-people/` (open a profile)
- `/about/milestones/`
- `/get-involved/donate/` and `/get-involved/volunteer/`
- `/resources/news/`
- `/contact/`
- a made-up URL, which should show the 404 page

Also confirm that an old URL such as `/courses` redirects.

## Rollback

- **Zip method:** upload the previous `dist/` zip. Keep the last good one, or rebuild it from its git tag or commit with `git checkout <commit> && npm run package`.
- **Actions method:** run the workflow from the last good commit (Run workflow → pick the branch or tag), or revert the bad PR on `master` and deploy again.
- **If the site is down:** restore the theme folder from the backup taken in step 1. Content lives in the database, so a theme rollback never loses pages or posts.
