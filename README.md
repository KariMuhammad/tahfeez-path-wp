# Tahfeez Path

Classic server-rendered WordPress theme and academy plugin. Start with the [WordPress editing guide](docs/EDITING.md). See [milestones and acceptance criteria](docs/ROADMAP.md), [M1 checks](docs/M1-CHECKS.md), [M2 checks](docs/M2-CHECKS.md) and [M2.5 checks](docs/M2.5-CHECKS.md).

## Library and Digital Mushaf

Use **Tahfeez Path → Setup and examples** to add missing academy pages, then visit the [library](http://localhost:8080/en/library/) or the [reader](http://localhost:8080/en/mushaf/). See [editing instructions](docs/EDITING.md#library-and-digital-mushaf) and [storage, Content Sync and verification](docs/M3-CHECKS.md). Local keyless mode contains only the licensed Tanzil Al-Fatihah sample. Production needs its own server credentials and source review.

## Visual editor

[Add a page](http://localhost:8080/wp-admin/post-new.php?post_type=page), leave the academy role on **Standard page**, then open **+ → Tahfeez Path** or **Patterns → Tahfeez Path**. For an ad landing page choose the **Campaign** template. See [Build a page visually](docs/EDITING.md#build-a-page-visually) for bilingual previews, shared patterns, media, controls and publication. The cinematic homepage remains in the Customizer.

## Local setup

Run Docker Desktop with Linux containers and use PowerShell in this directory. The compiled frontend is checked into the local source tree. Run the first command for a fresh database or to re-activate the theme and core plugin.

```powershell
powershell -NoProfile -File tools/setup.ps1
docker compose ps
```

- In [Setup and examples](http://localhost:8080/wp-admin/admin.php?page=tp-demo), choose pages only or the optional local demonstration. Check page assignments and replace the legal drafts before any public use.
- [English homepage](http://localhost:8080/en/), [Arabic homepage](http://localhost:8080/ar/) and [trial page](http://localhost:8080/en/book-free-trial/)
- [Administration](http://localhost:8080/wp-admin/) uses tpadmin with ADMIN_PASSWORD in the generated, ignored .env file.
- [Mailpit](http://localhost:8025/) catches WordPress mail through a local-only must-use plugin. Keep it out of production.

Use `docker compose stop` to pause services and `docker compose up -d --wait` to resume them. Preserve the named volumes and .env. The initialization settings in .env do not reset an existing database. The setup script runs WP-CLI in the Compose tools profile.

## Language URLs

Use pretty permalinks and save Settings → Permalinks once after updating the core plugin. The root redirects to `/en/`. Academy pages use the roles assigned in WordPress, and paired standard pages retain their individual slugs under `/en/` and `/ar/`.

On tahfeezpath.com, install `infrastructure/tp-language.php` in `wp-content/mu-plugins/` alongside the core plugin update. This lets the academy handle its own language routes while TranslatePress remains available on other pages. Keep the WordPress home URL at the domain root.

## Frontend

Edit the JS modules in wp-content/themes/tahfeez-path/js. Rebuild both browser bundles after JavaScript changes. Node is used during development only.

```powershell
npm.cmd ci
npm.cmd run build
npx.cmd playwright install chromium
npm.cmd test
```

The comparison test needs the private, unchanged _reference directory. It intercepts reference imports locally and writes screenshots to ignored test-results/. Set TP_URL without a trailing slash if the local origin changes. The WordPress theme uses its own static files at runtime.

## Boundaries

This is a local preview. Do not deploy the development stack, publish private material or enable real mail. The trial form uses the local WordPress database. Local mail goes only to Mailpit. Real SMTP and staging verification are outstanding. Classroom, report, payment and content workflows are tracked separately. Sample testimonials, figures, teaching examples and Arabic draft translations need editorial review.
