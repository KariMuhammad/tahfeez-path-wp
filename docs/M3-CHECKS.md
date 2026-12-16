# M3 · Educational library and Digital Mushaf

Local verification on 16 December 2026. See [editor steps](EDITING.md#library-and-digital-mushaf). No deployment or real enrollment was used.

## Production Content Sync follow-up

After the initial keyless checks below, the local WordPress admin successfully ran a production bootstrap and a subsequent token sync. Snapshot 550879 covered the latest Quran Core event even though the feed checkpoint was 550887. The importer checks the latest applicable mutation and previous snapshot version. The unmarked 20:1 record is accepted by exact source digest. An independent comparison against the authenticated snapshot found zero differences across 6,236 stored and shortcode-rendered verses in 114 chapters. Chromium confirmed both languages, 114 options and navigation from 20 to 21. Religious and editorial approval remain outstanding.

The initial browser suite expects sample mode. To run the isolated PHP fixtures with the production file installed, override the extra configuration only for the temporary CLI process.

```powershell
$OutputEncoding = [Text.UTF8Encoding]::new($false)
Get-Content tests/m3-core.php -Raw -Encoding UTF8 | docker compose run --rm --no-deps -T -e "WORDPRESS_CONFIG_EXTRA=define('WP_ENVIRONMENT_TYPE','local');" cli eval-file -
```

## Reproduce locally

Run the following from the project root on the local Docker installation with pretty permalinks, academy pages, demo terms and Mailpit. The private named volume initially belonged to root. For a fresh stack, create a dedicated directory in that volume once.

```powershell
docker compose exec -T wordpress sh -c 'mkdir -p /var/www/private/books && chown www-data:www-data /var/www/private/books && chmod 700 /var/www/private/books'
docker compose exec -T -u www-data wordpress sh -c 'test -r /var/www/private/books && test -w /var/www/private/books'
npm.cmd run build
npm.cmd test
npm.cmd run test:academy
npm.cmd run test:visual
npm.cmd run test:m3
$OutputEncoding = [Text.UTF8Encoding]::new($false)
Get-Content tests/academy-core.php -Raw -Encoding UTF8 | docker compose run --rm --no-deps -T cli eval-file -
Get-Content tests/visual-core.php -Raw -Encoding UTF8 | docker compose run --rm --no-deps -T cli eval-file -
Get-Content tests/m3-core.php -Raw -Encoding UTF8 | docker compose run --rm --no-deps -T cli eval-file -
node tests/performance.mjs en/library en/mushaf
```

The browser suite needs Playwright Chromium including its full browser for PDF viewing. Run suites sequentially. They create synthetic records, draft books, private test files, local screenshots, covers and local mail. Keep them out of releases. Test the two routes under both /en/ and /ar/. Use the home card links and the footer, then switch languages. Check the canonical link, alternate links and page sitemap. TranslatePress was absent locally. Keep the existing early language MU plugin where TranslatePress is installed and repeat the checks there.

## Verification evidence

- **#19**. Created and edited a bilingual book in the native editor, assigned a category and level, set a Media cover, published and returned it to draft. Filtered a catalog without JavaScript, checked the Arabic description and the empty state. Verified six dynamic blocks in the page editor, category and selected-record attributes, inert previews without document links, and campaign save and reopen.
- **#20**. Tested two distinct browser-generated PDFs against the PHP controller. Guest preview was inline and full download was an attachment. Both matched their original bytes. Preview-only denied the original. Enrolled-only denied anonymous and logged-in requests. Isolated PHP processes exercised the same streaming handler with approved, expired and revoked enrollment and an unsafe public directory. Verified private no-store and nosniff headers, invalid uploads, identical files and draft denial. No page load requested a PDF.
- **#22**. Compared the seven numbered UTF-8 records and included notice against the downloaded source. The PHP hash guard and Playwright check cover the exact sample. Each rendered verse matched the source including combining marks. The opening occurs once. The dedicated route, shortcode and block share one renderer.
- **#21, #23 and #24**. Local schema upgrade, competing database lock, explicit template override, hourly scheduling, mocked OAuth and Content Sync, pagination, invalid-token recovery, withdrawal, stale rollback, truncation, failed refresh, retained last good copy and cron retry passed. A synthetic 114-chapter, 6,236-row fixture with non-scriptural markers exercised counts, navigation at the ends and in the middle, and opening placement for chapters 1, 2, 9 and 114. No fixture became live content. An unauthenticated production sync probe returned HTTP 400. It established reachability only. Full source verification remains outstanding.
- Build, homepage, academy, visual and M3 suites and the three PHP checks passed. Plugin and theme PHP lint passed. Screenshots in ignored test-results/m3-*.png cover both languages and both routes at 360, 390, 768, 1024, 1440 and 1920 pixels. Inspected desktop and mobile renders. Checked keyboard focus, reduced motion, no horizontal overflow, RTL, Amiri, no-script selection and an unavailable chapter.
- One local Chromium run at 390px with 40 ms emulated latency and 1.25 MB/s download produced the following observations. Transfer bytes include resource timing overhead. Separate warm navigations use the browser cache and local data. Measurements vary with local load.

| Page | LCP ms | CLS | JS transfer bytes | Media transfer bytes |
| --- | ---: | ---: | ---: | ---: |
| Home | 1168 | 0 | 86714 | 896039 |
| English library | 904 | 0 | 19007 | 19968 |
| English sample reader | 968 | 0 | 18902 | 2502 |

The M3 browser run recorded warm load events of 232/244 ms for the English/Arabic library and 162/196 ms for the reader. No video, homepage bundle or provider calls occurred on those routes. These are development measurements, not production guarantees.

## Shared hosting and access control

Use a PHP 8.1+ host with Fileinfo, HTTPS, pretty permalinks, MySQL or MariaDB named locks, secure backups and an outbound HTTPS connection. Ask the host for an owner-only directory outside **all** public roots and aliases, mode 0700, accessible by PHP including any open_basedir rules. Set TP_PRIVATE_DIR to its absolute Linux path in wp-config.php before WordPress loads. TP_PUBLIC_ROOT may supply the actual document root where the server variable is unavailable. Never put this directory under WordPress, public_html, a CDN origin, uploads or a web-accessible symlink. Check actual host permissions and direct HTTP denial on authorized staging.

The plugin stores both documents privately with random names and mode 0600. The Media Library receives covers only. Check upload_max_filesize and post_max_size for the combined request. The format checks do not replace malware scanning or rights review. Verify that previews contain only material intended for public access. Replaced files remain private. Review backup and retention requirements with the owner before removing obsolete files. An authorized recipient can copy a delivered document.

Exclude wp-admin/admin-post.php, authenticated traffic and reader pages from shared page caches. Respect private/no-store responses. Invalidate public catalog caches when access or publication changes. The controller checks the current object, publication, password, document kind, policy, private location and entitlement on every request. The M4 integration point is the tp_current_enrollment filter receiving the default false, user ID and book ID. Return literal true only for an approved active account with a current applicable enrollment. Check dates, revocation, suspension and object scope at request time. Never install a test override on a website.

## Quran sources and configuration

- [Tanzil download](https://tanzil.net/download/) and [text license](https://tanzil.net/docs/Text_License). The sample contains only the first seven numbered lines of [Uthmani 1.1 text](https://tanzil.net/pub/download/index.php?quranType=uthmani&outType=txt-2&agree=true) and the original 27-line notice. Copyright 2007–2026 Tanzil Project, CC BY 3.0, verbatim use only. Keep the notice and link to Tanzil. [Tanzil metadata](https://tanzil.net/res/text/metadata/quran-data.xml), CC BY, supplies the independent count vector. The sample file SHA-256 is 50f0c136d74c586981a7abaaad2192f6e51ae22d4d5d7ade67e717ec130cadfc. Only local/development environments without either credential enable it. A missing or damaged source never triggers a fallback to demonstration verses.
- [Quran Foundation FAQ](https://api-docs.quran.foundation/docs/tutorials/faq/), [authentication](https://api-docs.quran.foundation/docs/quickstart/manual-authentication/) and [Content Sync](https://api-docs.quran.foundation/docs/tutorials/content-sync/getting-started/). The owner needs a production Backend/server app with Client Credentials and content.sync.read. New apps have default production Content read access under the current documentation. Confirm the grant in the Developer Console. Prelive contains Surahs 1–2 and cannot provide the canonical singleton.
- Have the host inject the production ID and secret from private server settings into TP_QF_CLIENT_ID and TP_QF_CLIENT_SECRET in wp-config.php, outside the repository. Use the following only with matching server environment variables. Never paste keys into chat, issues, a browser, command lines or logs. Do not log outbound headers or sync URLs. For a legacy client holding only the documented content scope, set TP_QF_LEGACY to true.

```php
define( 'TP_QF_CLIENT_ID', getenv( 'TP_QF_CLIENT_ID' ) );
define( 'TP_QF_CLIENT_SECRET', getenv( 'TP_QF_CLIENT_SECRET' ) );
```

- Open **Tahfeez Path → Digital Mushaf → Synchronize now** as administrator. Check the timestamp and version. Tokens are held in memory for the run. The plugin follows the production [sync feed](https://api-docs.quran.foundation/docs/content_apis_versioned/resources-sync/) for quran_core:1 and re-reads the [current snapshot](https://api-docs.quran.foundation/docs/content_apis_versioned/resources-snapshot/) on changes. It projects only chapters and canonical text_uthmani verses. No raw data endpoint or downloadable dataset is provided.
- A database connection lock excludes overlapping jobs. A single non-autoloaded option commits validated text, version, timestamp, digest and final checkpoint atomically. Interrupted jobs leave the previous row intact. Withdrawal hides the copy. Allow enough PHP memory and request time for the full response and enough database packet capacity for the serialized projection. Verify real sizes before release.
- [Developer Terms](https://api-docs.quran.foundation/legal/developer-terms/) require Content Sync for this maintained copy. Refresh at least every seven days when connected. An outage allows continued use of the last synchronized copy until connectivity returns. Resume promptly. The plugin targets five days, checks hourly, retries after failures and withholds an overdue copy without a recorded outage. Configure hosting cron to request the site's wp-cron.php every 15 minutes over HTTPS. Check Site Health for missed events. If interrupted, check PHP limits, named locks, DNS, TLS, database capacity and scope, then retry. Ordinary response caching is insufficient.
- Preserve source credit. Do not sell or redistribute the text or raw data, bundle a snapshot, export it into source control or modify verses. On termination stop use immediately and arrange removal of provider data including stored copies under the terms. Obtain separate rights for all educational books.
- Before release, compare all 114 Surahs, 6,236 identifiers and exact rendered UTF-8 strings against the authorized snapshot. Verify the [opening convention](https://api-docs.quran.foundation/docs/tutorials/fonts/font-rendering/) using bismillah_pre. It is false for 1 and 9. Elsewhere the renderer uses the same source's 1:1 as an unnumbered opening. If a required flag is missing, validation stops. Confirm a real next sync, outages, recovery, navigation and typography. Obtain independent religious and editorial approval. No production Quran verification is claimed.
