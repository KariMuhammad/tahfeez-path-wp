# M2 · Local acceptance record

14 December 2026. The code is in the local working repository. GitHub issues [9 through 18](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/2) track this milestone. No public deployment or source push was performed.

## Results

| Issue | Verified locally |
| --- | --- |
| 9 | Activated the plugin on WordPress 7.2 and PHP 8.3 with MariaDB 10.11. Ran the migration twice against a temporary older table. Its request survived and gained the expected status. Reviewed the deactivation hook, which only clears rewrite rules. Verified the settings screen. |
| 10 | Edited a temporary program using the metadata save hook. A 45-minute selection appeared in the form data and an invalid length was discarded. Checked objectives, English and Arabic details, IDs and preselected booking links. |
| 11 | Checked the mixed-gender directory in both languages, individual profiles and the admin Media Library picker. Real teacher credentials and permission to publish introductions still require human review. |
| 12 | Opened the Customizer from the logged-in toolbar, used a section shortcut and previewed English and Arabic titles, a gateway link, a statistic, a palette change and a hidden section. The public page did not change. Checked the FAQ listings and home testimonials. |
| 13 | Checked 22 English and Arabic pages, including the pricing, contact, onboarding and legal pages. Verified the shared guarantee on pricing, trial and legal pages and the privacy draft collision. |
| 14 | Checked direction, headings, canonical links, descriptions and language alternates, and rendered public pages at 360 and 1280 pixels. Exercised sitemap providers in the test process with temporary records. Private pages and demonstration programs were excluded. The local site still discourages search indexing. |
| 15 | Verified the English modal with a level chip, teacher preference and browser time zone, program preselection, and Arabic booking with JavaScript disabled. Tested winter New York time conversion and both clock-change edge cases. |
| 16 | Rejected a bad nonce, honeypot, malformed duration, invalid zone and premature status transition. Checked throttling, duplicate suppression, pending → confirmed → completed, and stored UTC timestamps. A result parameter alone produced no success banner. |
| 17 | Mailpit captured the inbox alert, the applicant acknowledgment and a separate confirmation after staff action. Arabic acknowledgment passed. An isolated wp_mail failure produced a saved-request warning. Retrying each failed recipient succeeded once. The WhatsApp link omitted name, phone and email. |
| 18 | Pages-only setup produced 22 pages without example records. Full setup created 28 examples and six menus. Rerunning preserved IDs and sent no mail. Verified a revised sample survived reseeding and selective cleanup moved only the chosen fixture to Trash. |

The production frontend build passed. All 46 theme and plugin PHP files passed syntax checks. Node checked the plugin scripts and Customizer scripts. The [M1 suite](M1-CHECKS.md) passed with the plugin active. The five hero comparisons from 768–1920 px measured 0.00% at the test threshold. Phone differences were 12.82% at 390 px and 16.94% at 360 px, consistent with the documented mobile adaptations. No console or network problems appeared in that suite.

## Reproduce on an isolated development installation

Use the supplied Compose environment at localhost port 8080, default local account, Mailpit and private reference files. The browser tests assume the initial theme settings and sample records. Use a development database only. The seed option publishes fictional examples, the tests create temporary records and mail, and the submission tests reset the local Docker client's throttle window.

```powershell
npm.cmd run build
node tests/academy.mjs --seed
npm.cmd test
$OutputEncoding = [System.Text.UTF8Encoding]::new($false)
Get-Content tests/academy-core.php -Encoding utf8 -Raw | docker compose run --rm --no-deps -T cli eval-file -
npm.cmd run test:academy
```

The PHP check uses an isolated temporary table. The browser suite targets its own unique test addresses and removes its requests. Test emails remain in local Mailpit. Avoid concurrent mail tests because the suite checks message counts.

## Before launch

- Replace example teachers, books, testimonials, numbers, sample widgets and legal drafts. Approve both language versions and prices. Confirm consent, family contact, storage and retention practices.
- Verify the host supports the target WordPress and PHP versions, pretty permalinks, HTTPS, upload sizes, database upgrades, backups and SMTP. Exclude booking forms and result pages from shared caching. Verify inbox delivery with authorized test accounts on staging.
- Complete cross-browser, accessibility, mobile-device and hosting checks. The local suite used Chromium. Verify actual production crawling after removing staging indexing restrictions.
- M3 and M4 still cover protected library delivery, Mushaf integration and the private LMS. No real learner access should be inferred from demo profiles or the trial status.
