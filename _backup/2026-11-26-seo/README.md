# Backup: SEO changes (26 Nov 2026)

Copies of `resources/`, `routes/`, `config/`, `tests/`, `public/robots.txt`,
`public/favicon.ico`, `public/assets/images/` and `.env.example` from before the changes.

## What changed (no visual change: every page's computed styles were compared before/after)
- **Layout head** (`resources/views/layouts/app.blade.php`):
  - canonical and og:url on every page, always on `config('cloudmate.site_url')`
    (env `SITE_URL`, default https://cloudmate.in);
  - social tags default to each page's own title and description (were "CloudMate" /
    generic text on 15 pages); share image `og-cloudmate.png`; large Twitter card;
  - removed `<meta name="googlebot" content="index, follow">`, which overrode the
    `noindex` on the coming-soon pages for Google;
  - `lang="en-IN"`; favicon / app icons linked;
  - site-wide structured data: Organization (with contact details), WebSite, WebPage,
    and a BreadcrumbList on inner pages;
  - Livewire no longer loaded (609 KB script; no page uses Livewire).
- **Descriptions** written for /shared-hosting and /wordpress-hosting (were generic).
- **Product structured data** (price range in ₹) on the 7 product pages,
  via `resources/views/components/schema-offers.blade.php`.
- **Sitemap** at /sitemap.xml (route in routes/web.php + resources/views/sitemap.blade.php):
  all page routes except coming-soon ones; new pages are added automatically.
- **robots.txt** now points to the sitemap.
- **404 page**: resources/views/errors/404.blade.php (branded, noindex, links to main pages).
- **Icons**: favicon.ico (was empty), icon-192.png, apple-touch-icon.png, og-cloudmate.png.
- **WordPress page**: inner `<main>` changed to `<div>` (the layout already has `<main>`).
- **Team photos** team-member-2/3.jpg resized from ~2100px to 240x160 (330 KB -> 19 KB).
- **Config**: `site_url` and `support_phone` added to config/cloudmate.php.
- **Tests**: tests/Feature/SeoTest.php.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-seo\resources, _backup\2026-11-26-seo\routes, _backup\2026-11-26-seo\config, _backup\2026-11-26-seo\tests, _backup\2026-11-26-seo\public .
```

```powershell
Copy-Item -Force _backup\2026-11-26-seo\.env.example .
```

```powershell
Remove-Item resources\views\errors\404.blade.php, resources\views\sitemap.blade.php, resources\views\components\schema-offers.blade.php, tests\Feature\SeoTest.php, public\assets\images\icon-192.png, public\assets\images\apple-touch-icon.png, public\assets\images\og-cloudmate.png; php artisan view:clear; php artisan config:clear; php artisan route:clear
```
