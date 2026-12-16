# Tahfeez Path · Phase 1 milestones and issues

The website uses server-rendered WordPress PHP, a presentation theme and an independent academy plugin. Only one-to-one teaching is included. Payments stay off-site. Automated messaging, cohorts, a separate family portal and embedded video classrooms are deferred.

This file records the approved scope. Follow the linked [GitHub issues](https://github.com/KariMuhammad/tahfeez-path-wp/issues?q=is%3Aissue) for live status. Estimates are working days for planning, subject to content and integration readiness. M1 is closed. M2 and M2.5 have been implemented and tested locally. M3 has a locally tested library and keyless reader. Production Content Sync and full-reader verification remain open. M4 and M5 are pending.

## [M1 — WordPress foundation and Variant C](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/1)

Run the theme locally and verify the cinematic homepage in English and Arabic, with and without motion. Estimated effort is 4–6 days.

### [M1-01 · Local WordPress development stack](https://github.com/KariMuhammad/tahfeez-path-wp/issues/1)

Compose isolates Apache/PHP, database, WP-CLI and mail capture on loopback. Repeat setup without losing data. Document start and stop.

### [M1-02 · Classic theme foundation and menus](https://github.com/KariMuhammad/tahfeez-path-wp/issues/2)

Activate the PHP theme, register menu locations and standard templates, and render a usable page and 404 without the plugin.

### [M1-03 · Local assets and module loading](https://github.com/KariMuhammad/tahfeez-path-wp/issues/3)

Keep the five CSS layers, fonts and image paths. Pin GSAP 3.14.2, Lenis 1.3.30 and Popover fallback with notices. Verify no CDN dependency.

### [M1-04 · Port header, preloader and cinematic hero](https://github.com/KariMuhammad/tahfeez-path-wp/issues/4)

Preserve the utility bar, responsive menu, glass states, four level chips, dust, video and door choreography. Verify poster fallback and recovery when scripts fail.

### [M1-05 · Port the journey spine and learning stages](https://github.com/KariMuhammad/tahfeez-path-wp/issues/5)

Preserve SVG, traveler, eight gateways, three parallax layers, four Memorize panels, waveforms and four interactive Grow previews. Verify both scroll directions.

### [M1-06 · Port statistics, stories, final CTA and footer](https://github.com/KariMuhammad/tahfeez-path-wp/issues/6)

Retain count-ups, marquee controls, background bloom, divider and quote. Keep demo claims distinguishable before launch.

### [M1-07 · Language, accessibility and trial dialog integration](https://github.com/KariMuhammad/tahfeez-path-wp/issues/7)

Support EN/AR direction, keyboard operation, pause and reduced motion. Keep the trial dialog honest until M2 and provide a usable contact fallback.

### [M1-08 · Compare the homepage against Variant C](https://github.com/KariMuhammad/tahfeez-path-wp/issues/8)

Check desktop, tablet and phone widths, RTL, normal and reduced motion, missing JS, focus, links, console and local assets. Record results and outstanding differences.

## [M2 · A — Public site and trial funnel](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/2)

Give staff editable public pages and a timezone-aware trial request queue. Verify real submission and mail locally. Estimated effort is 6–8 days.

### [M2-01 · Core lifecycle, migrations and academy settings](https://github.com/KariMuhammad/tahfeez-path-wp/issues/9)

Register the plugin, version tables, preserve data during upgrades and deactivation. Centralize contact, guarantee and trial settings.

### [M2-02 · Program catalog and course detail](https://github.com/KariMuhammad/tahfeez-path-wp/issues/10)

Implement tp_program, track, level, objectives and 30/45/60 minute options. Reuse program IDs for enrollment and link the catalog to booking.

### [M2-03 · Teacher directory and introductions](https://github.com/KariMuhammad/tahfeez-path-wp/issues/11)

Implement tp_teacher, gender, verified credentials, languages, biography and introduction media. Separate public profiles from linked user accounts.

### [M2-04 · Editable homepage, testimonials and FAQs](https://github.com/KariMuhammad/tahfeez-path-wp/issues/12)

Provide editorial fields for homepage copy and statistics plus tp_testimonial and tp_faq management. Preserve layout, fallback behavior and preview changes.

### [M2-05 · About, contact, pricing and legal pages](https://github.com/KariMuhammad/tahfeez-path-wp/issues/13)

Add methodology, onboarding, pricing, WhatsApp, privacy, terms and guarantee templates. Show the same 24-hour rescheduling and first-week refund terms everywhere.

### [M2-06 · Localization and technical SEO](https://github.com/KariMuhammad/tahfeez-path-wp/issues/14)

Support English and Arabic pages, menus, localized form messages and metadata. Check language alternates, titles, canonicals, sitemap visibility and indexing exclusions.

### [M2-07 · Shared trial form and timezone handling](https://github.com/KariMuhammad/tahfeez-path-wp/issues/15)

Use one form for modal and dedicated page. Capture name, email, optional WhatsApp, IANA zone, track, preferred lesson length, teacher preference and optional local time. Preserve chip selection.

### [M2-08 · Persist and manage trial requests](https://github.com/KariMuhammad/tahfeez-path-wp/issues/16)

Validate input and nonce, throttle abuse and avoid duplicate saves. Store requests, expose a staff queue and validate transitions through confirmation and follow-up.

### [M2-09 · Trial emails and WhatsApp fallback](https://github.com/KariMuhammad/tahfeez-path-wp/issues/17)

Use wp_mail for acknowledgement and appointment confirmation. Test local delivery, failure recovery and the opt-in prefilled contact link. Never show success before saving.

### [M2-10 · Repeatable demo seeder](https://github.com/KariMuhammad/tahfeez-path-wp/issues/18)

Populate pages, menus, six or more mixed-gender profiles, programs, sample books, FAQs and stories. Reruns preserve edits. Mark sample content, suppress mail and support selective cleanup.

## [M2.5 — Visual editing and reusable components](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/6)

Give editors a native WordPress block library for bilingual pages and lightweight campaign landing pages. Preserve the Variant C homepage choreography and PHP rendering. Local implementation and verification completed on 14 December 2026. See [M2.5 checks](M2.5-CHECKS.md) for evidence and release limits.

### [M2.5-01 · Integrate the native WordPress block editor](https://github.com/KariMuhammad/tahfeez-path-wp/issues/42)

**Priority** · Critical

Use Gutenberg for ordinary pages and campaign pages in the existing classic theme. Keep public output server-rendered in PHP. Let editors insert, move, duplicate and remove sections without code. Preserve existing page content, Customizer settings and the cinematic homepage sequence.

**Verification** · Edit a copy of an existing page and a new page, save and reopen both, and check their public HTML and homepage regression tests.

### [M2.5-02 · Build the Tahfeez Path block library](https://github.com/KariMuhammad/tahfeez-path-wp/issues/43)

**Priority** · Critical

Add a searchable Tahfeez Path inserter category with previews and bilingual editing controls. Include simple and cinematic hero options, quick-access cards, text with image, learning steps, pricing, statistics, testimonials, FAQ, WhatsApp and booking calls to action, guarantee banner and golden divider. Reuse existing content and styles. Keep the homepage scroll sequence isolated. Library and Mushaf blocks depend on M3.

**Verification** · Insert each section on a test page, edit content and media, save, reload and compare the editor preview with the public page.

### [M2.5-03 · Define global styles in theme.json](https://github.com/KariMuhammad/tahfeez-path-wp/issues/44)

**Priority** · Critical

Expose the Variant C palette, self-hosted fonts, spacing, typography and approved style variants in the editor through theme.json. Keep existing Customizer choices effective and align the editor with frontend CSS. Support emerald, cream and gold treatments, RTL and accessible contrast.

**Verification** · Compare representative blocks in the editor and public page in both languages, including a customized palette.

### [M2.5-04 · Create reusable patterns and page layouts](https://github.com/KariMuhammad/tahfeez-path-wp/issues/45)

**Priority** · Critical

Provide reusable WordPress patterns for common section combinations and full page starting layouts. Support synced content for shared messages and independent copies for campaign-specific edits. Keep prices and guarantees connected to academy settings.

**Verification** · Use a pattern on two pages. Verify that a synced change reaches both pages and that an independent edit remains local.

### [M2.5-05 · Enable drag-and-drop page composition](https://github.com/KariMuhammad/tahfeez-path-wp/issues/46)

**Priority** · Critical

Provide a flexible PHP template for ordinary pages. Allow editors to combine, reorder, duplicate and remove branded sections using drag-and-drop or keyboard controls. Keep the site header, footer and animation-dependent homepage structure protected. Prevent duplicate IDs and broken anchors on repeated sections.

**Verification** · Build two different layouts without code, reorder repeated sections with the keyboard, and verify links, headings and saved order.

### [M2.5-06 · Add a lightweight campaign landing page template](https://github.com/KariMuhammad/tahfeez-path-wp/issues/47)

**Priority** · Critical

Create a selectable template with a compact header, focused calls to action, space for the trial form and essential policy links. Omit the preloader, background video and heavy scroll effects by default. Support English and Arabic campaign variants with editable copy and media.

**Verification** · Create a sample campaign page in both languages, check mobile navigation and booking, and verify unused cinematic assets are absent from the network trace.

### [M2.5-07 · Render program and teacher blocks from academy records](https://github.com/KariMuhammad/tahfeez-path-wp/issues/48)

**Priority** · High

Register PHP-rendered blocks in the core plugin for program grids and teacher directories. Allow editors to select records, order and display options. Use public, published records, localized details and existing program-aware booking links. Provide empty states and protect private account fields.

**Verification** · Update a record once and verify every placement reflects it. Unpublish a record and check that it disappears. Follow a program link through to the preselected trial form.

### [M2.5-08 · Make the existing trial form a reusable block](https://github.com/KariMuhammad/tahfeez-path-wp/issues/49)

**Priority** · High

Render the M2 trial form through the existing plugin handler on any supported page. Allow an optional default program. Preserve localized validation, time-zone detection, consent, nonce checks, duplicate protection and WhatsApp fallback. Ensure unique field IDs alongside the modal and prevent live submission from editor previews.

**Verification** · Test a page with both the block and modal, submit in English and Arabic with and without JavaScript, and verify one saved request and the expected local mail per valid submission.

### [M2.5-09 · Add per-section motion controls](https://github.com/KariMuhammad/tahfeez-path-wp/issues/50)

**Priority** · High

Offer default, reduced and disabled motion settings where relevant. Respect device reduced-motion preferences, load effects only when used and keep content readable without JavaScript. Run repeated sections independently without disturbing the homepage timeline.

**Verification** · Test mixed motion settings on one page, repeated blocks, reduced motion, keyboard use and a no-JavaScript visit. Recheck the homepage in both directions.

### [M2.5-10 · Prepare landing pages for SEO and ad measurement](https://github.com/KariMuhammad/tahfeez-path-wp/issues/51)

**Priority** · High

Support meaningful headings, editable metadata, canonical URLs, EN/AR alternates, sitemap visibility and indexing controls for campaign variants. Define consent-aware measurement hooks for campaign attribution, WhatsApp clicks, saved trial requests and later staff-confirmed conversions. Exclude personal data from events. Keep live tags, pixels, vendor accounts and advertising integrations out of this milestone.

**Verification** · Inspect rendered metadata and sitemap entries. With local test events, verify a failed or duplicate submission cannot count as a new saved lead, and that tracking respects consent.

### [M2.5-11 · Provide responsive editor previews and RTL support](https://github.com/KariMuhammad/tahfeez-path-wp/issues/52)

**Priority** · High

Match the block editor with public output at desktop, tablet and mobile widths. Cover English and Arabic text, long headings, responsive images, card wrapping, forms, keyboard navigation and focus indicators. Document how staff preview both languages before publishing.

**Verification** · Compare editor and frontend screenshots at 360, 768 and 1440 pixels in both languages. Check overflow, focus order and readable text.

### [M2.5-12 · Benchmark page performance and homepage parity](https://github.com/KariMuhammad/tahfeez-path-wp/issues/53)

**Priority** · High

Record a baseline and compare the homepage, an ordinary content page and a campaign landing page. Measure mobile loading, layout shifts, script and media weight, and interaction responsiveness. Target LCP at or below 2.5 seconds, INP at or below 200 ms and CLS at or below 0.1. Separate lab results from field measurements and defer production field verification to release.

**Verification** · Record repeatable test conditions, network traces, results and gaps. Verify landing pages omit unused effects, and rerun Variant C visual, RTL and motion checks.

## [M3 · B — Educational library and Digital Mushaf](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/3)

Deliver permission-controlled materials and a verified, synchronized Uthmani reader. Estimated effort is 5–7 days.

See [M3 checks](M3-CHECKS.md) for local evidence, source terms and the remaining production gates.

### [M3-01 · Book editor and library catalog](https://github.com/KariMuhammad/tahfeez-path-wp/issues/19)

Implement tp_book, the three categories, level, cover, description, filter and access mode. Keep previews independent from full files.

### [M3-02 · Private PDF storage and authorized streaming](https://github.com/KariMuhammad/tahfeez-path-wp/issues/20)

Validate uploads and storage configuration. Enforce public, preview-only and enrolled modes in PHP. No restricted document may be served from a public URL.

### [M3-03 · Quran Foundation client and Content Sync](https://github.com/KariMuhammad/tahfeez-path-wp/issues/21)

Use backend credentials, canonical Uthmani data, atomic updates and recorded sync state. Refresh within seven days when connected and retry after outages.

### [M3-04 · Verified development Surah sample](https://github.com/KariMuhammad/tahfeez-path-wp/issues/22)

Provide a separately licensed, attributed, unmodified sample for keyless development. Label sample mode and verify exact characters and verse boundaries.

### [M3-05 · RTL Mushaf reader and navigation](https://github.com/KariMuhammad/tahfeez-path-wp/issues/23)

Render the shortcode and reader route with Amiri, accessible Surah selection and fast cached navigation. Check all production Surahs, script integrity and service errors.

### [M3-06 · Library and reader acceptance](https://github.com/KariMuhammad/tahfeez-path-wp/issues/24)

Test all three policies, enrollment changes, caching, failed updates and recovery. Document cron, credentials, attribution and content licensing prerequisites.

## [M4 · C — One-to-one LMS](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/4)

Complete the administrator, student and scoped teacher workflows, including progress and family notifications. Estimated effort is 15–20 days.

### [M4-01 · Roles, capabilities and access policies](https://github.com/KariMuhammad/tahfeez-path-wp/issues/25)

Install student and teacher roles with least privilege. Require both capability and ownership for every private read and write. Separate public profiles from accounts.

### [M4-02 · Registration, login and approval lifecycle](https://github.com/KariMuhammad/tahfeez-path-wp/issues/26)

Use native authentication and recovery with pending, approved, rejected and suspended states. Staff approve registrations. Prevent account self-promotion.

### [M4-03 · Enrollments and teacher assignment](https://github.com/KariMuhammad/tahfeez-path-wp/issues/27)

Assign a student, program, teacher, study plan, materials and meeting URL. Support multiple enrollments and revoke previous teacher access on reassignment.

### [M4-04 · Individual study plans and completion](https://github.com/KariMuhammad/tahfeez-path-wp/issues/28)

Staff define ordered measurable objectives. Record completion, handle zero targets and calculate bounded percentages independently from attendance.

### [M4-05 · One-to-one scheduling and approvals](https://github.com/KariMuhammad/tahfeez-path-wp/issues/29)

Support direct staff scheduling and student requests. Validate IANA times and DST, UTC storage, meeting URLs, collisions, confirmation and rescheduling.

### [M4-06 · Student dashboard](https://github.com/KariMuhammad/tahfeez-path-wp/issues/30)

Show own courses, teacher, plan, progress, upcoming and completed sessions, join actions, notes, permitted books and a class request form.

### [M4-07 · Scoped teacher portal](https://github.com/KariMuhammad/tahfeez-path-wp/issues/31)

Show assigned students and personal sessions only. Recheck current assignment on every operation. Support completed, canceled and absent statuses.

### [M4-08 · Structured post-class reports](https://github.com/KariMuhammad/tahfeez-path-wp/issues/32)

Record lesson covered, strengths and homework or next step. Update objectives and session history consistently and prevent duplicate report effects.

### [M4-09 · Parent contact and notification delivery](https://github.com/KariMuhammad/tahfeez-path-wp/issues/33)

Verify optional parent contact before sending. Send separate localized student and parent reports and scheduling notices, with failure handling and no duplicate sends.

### [M4-10 · Administrator overview and activity](https://github.com/KariMuhammad/tahfeez-path-wp/issues/34)

Provide unified account, assignment and class queues plus summary statistics. Limit logged data and support accountable administrative changes.

### [M4-11 · LMS integration and isolation tests](https://github.com/KariMuhammad/tahfeez-path-wp/issues/35)

Exercise two teachers, unrelated students, reassignment, pending users, status transitions, meeting visibility, cache exclusion and notification recipients.

## [M5 — Release and handover](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/5)

Verify a clean shared-host installation, accessibility, privacy, performance, content and operational readiness. Estimated effort is 5–8 days.

### [M5-01 · Cross-device accessibility and performance review](https://github.com/KariMuhammad/tahfeez-path-wp/issues/36)

Check all templates at target widths, zoom, keyboard, reduced motion and RTL. Test form feedback, slow media, fonts, asset budgets and loading behavior.

### [M5-02 · Privacy, permissions and operational review](https://github.com/KariMuhammad/tahfeez-path-wp/issues/37)

Verify personal data retention, export and erasure, access boundaries, restricted media, nonces, private cache rules and log minimization.

### [M5-03 · Content and launch sign-off](https://github.com/KariMuhammad/tahfeez-path-wp/issues/38)

Replace demo claims with approved copy, testimonials, faculty, prices, policies, licensed books, translations and validated religious text. Confirm all exclusions.

### [M5-04 · Build and test the two release ZIPs](https://github.com/KariMuhammad/tahfeez-path-wp/issues/39)

Run PHP lint, WordPress coding standards and automated tests. Install both ZIPs on a clean site and test upgrades, deactivation, backup restore and rollback.

### [M5-05 · Shared-host deployment rehearsal](https://github.com/KariMuhammad/tahfeez-path-wp/issues/40)

Check PHP, database, HTTPS, uploads, private storage, scheduled sync, SMTP and caching on authorized staging. Require separate authorization before live deployment.

### [M5-06 · Arabic handover and release record](https://github.com/KariMuhammad/tahfeez-path-wp/issues/41)

Provide an administrator guide, Arabic training walkthrough, deployment and recovery checklist, known limits, evidence and owner sign-off.

## Delivery gates

Each issue needs evidence of its acceptance checks. Record open limitations before closing a milestone. Live deployment and real external email require separate authorization. Production credentials, customer records and unpublished materials must stay outside this repository.
