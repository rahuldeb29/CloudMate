# Backup: code-quality fixes (25 Nov 2026)

Copies of `resources/`, `public/assets/css`, `public/assets/js`, `config/` and `tests/`
exactly as they were before the changes below.

## What changed (owner-approved items A2, A3, A4, A5, A7, A8, A9, A10)
- **Unused CSS removed (A2):** styles for classes no page uses (breadcrumbs, blog
  categories/pagination, why-trust bar, hero floating art, products footer, reseller
  popular badge, shared sr-only/outline button) and the ~470 lines for the cloud
  configurator, which has no section on the page. Two orphaned keyframes went with them.
- **hero.css (A3):** the two `@media (max-width: 650px)` blocks merged into one, keeping
  the winning value for every property.
- **Trustpilot (A4):** carousel.js no longer requests the missing
  `/api/trustpilot-summary.php`; hero.js no longer copies the rating across.
  Both ratings come from config.
- **dedicated-server.js (A5):** rewritten from 552 to 143 lines, same behaviour.
- **Support email / client area (A7):** `support_email` and `client_area_url` in
  config/cloudmate.php replace the hard-coded addresses in every view.
- **Page copy to config (A8):** new `config/pages.php` holds each page's lists
  (highlights, features, use cases, bento cards, comparison rows, ribbons…).
  Two lists no page used were dropped (cloud `$cloudResources`, shared `$compareRows`).
- **PHP 8.5 warning (A9):** config/database.php uses `Pdo\Mysql::ATTR_SSL_CA` on PHP 8.5+.
- **Smoke test (A10):** tests/Feature/PagesTest.php opens every route.

Verified: every page's HTML and every element's computed style (desktop and 375px phone
width) recorded before and compared after, through all toggles, sliders, filters, FAQ
and carousel states. All matched.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-25-quality-fixes\resources, _backup\2026-11-25-quality-fixes\config, _backup\2026-11-25-quality-fixes\tests .
```

```powershell
Copy-Item -Recurse -Force _backup\2026-11-25-quality-fixes\public\assets\css, _backup\2026-11-25-quality-fixes\public\assets\js public\assets
```

```powershell
Remove-Item config\pages.php, tests\Feature\PagesTest.php; php artisan view:clear; php artisan config:clear
```
