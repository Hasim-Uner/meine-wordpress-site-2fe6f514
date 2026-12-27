# Module Context

Scope: `blocksy-child/inc/*.php`

## Module Buckets

- Bootstrap and helpers: `enqueue.php`, `menu-setup.php`, `helpers.php` (utilities) with `helpers-{faq,public-urls,provisioning,redirects}.php`
- Streckenplan und Leselinie der Verkaufsseiten (Routenliste): `weg.php`
- Page cache of the host, purged once per deploy: `seitencache.php`
- SEO and schema: `seo-meta.php`, `org-schema.php`, `llms-txt.php`, `seo-cockpit/seo-cockpit-indexnow.php`
- Contact form: `contact-page.php` (modules `contact-page-{route,options,rest,mail}.php`)
- Funnel and CRM: `review-crm.php` (Marktcheck intake; modules `review-crm-{options,calendar,storage,qualification,validation,rest,mail,admin,dashboard}.php`), `crm.php`, `crm-sales/`, `blog-notify.php`, `mail.php`
- Routing and doors: `commercial-routing.php` (routes, navigation contracts), `funnel-doors.php` (six doors, mode and way per request for header and footer)
- Registries and sync: `glossary/`, `service-cluster-pages.php`, `legacy-system-retirement.php`
- Admin products: `client-portal.php`, `admin-manager.php`

## Rules

- Keep modules single-purpose and wire them through `functions.php`.
- Split a large module into dash-named siblings (`helpers-redirects.php`) that the old file
  requires, never into a subfolder: rsync uploads files alphabetically and before
  subfolders, so the parts are live before the file that needs them.
- Line ceilings per module: `scripts/context-budget.py`. New modules stay under 900 lines.
- Do not duplicate meta or schema generation in templates.
- When a registry file changes, run the `registry-release-qa` skill.
- Keep webhook URLs, API keys, and external credentials out of the repo.
- If you alter a contract consumed by JS or WordPress admin, update the matching docs.

## Guardrails

- Prefer additive helpers over hidden side effects.
- Do not bury business logic in anonymous arrays without naming the intent.
- Use stable slugs and central URL helpers instead of hardcoded internal paths.
