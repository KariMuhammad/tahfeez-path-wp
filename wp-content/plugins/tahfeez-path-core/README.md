# Tahfeez Path Core

Activate alongside the classic Tahfeez Path theme on WordPress 6.5+ with PHP 8.1+. Use pretty permalinks. Go to **Tahfeez Path → Setup and examples** to assign bilingual pages and menus. Review the privacy, terms and guarantee drafts, then configure the trial inbox and public contact details under **Settings**. The [editing guide](../../../docs/EDITING.md) covers daily use.

- Content and taxonomies live in WordPress. Shared CPT records carry Arabic fields. Page role assignments are in tp_pages, academy settings in tp_academy and setup references in tp_seed_records.
- Activation and version checks provision the site-prefixed tp_trials table. Deactivation clears rewrite rules while retaining data. No automatic destructive uninstall runs.
- The action tp_render_trial_form supports modal and page contexts when the booking and privacy pages exist. The public handler uses admin-post.php. Staff management requires manage_options. Emails use wp_mail and the site's mail transport.
- Keep form responses, authenticated pages and administration outside full-page caching. Ensure form nonces are fresh. Use HTTPS, restrict backups, and agree retention and deletion practices before storing real applicant data.
- Only the public catalog, bilingual content, setup and trial funnel are implemented here. Book records are scaffolding for M3. Restricted files, reader, teaching accounts, private classes and progress tracking belong to subsequent milestones.
