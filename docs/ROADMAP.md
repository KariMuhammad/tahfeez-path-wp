# Tahfeez Path · Phase 1 milestones and issues

The website uses server-rendered WordPress PHP, a presentation theme and an independent academy plugin. Only one-to-one teaching is included. Payments stay off-site. Automated messaging, cohorts, a separate family portal and embedded video classrooms are deferred.

This file records the approved scope. Follow the linked [GitHub issues](https://github.com/KariMuhammad/tahfeez-path-wp/issues?q=is%3Aissue) for live status. Estimates are working days for planning, subject to content and integration readiness. M1 is the initial implementation scope.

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

## [M3 · B — Educational library and Digital Mushaf](https://github.com/KariMuhammad/tahfeez-path-wp/milestone/3)

Deliver permission-controlled materials and a verified, synchronized Uthmani reader. Estimated effort is 5–7 days.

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
