# Backup: speed and tag fixes (26 Nov 2026)

Copies of `resources/`, `routes/`, `bootstrap/`, `tests/`, `public/.htaccess` and
`public/assets/images/` from before these changes.

## What changed (no visual change: every page's styles, image sizes and HTML were
## compared before/after at desktop and phone widths)
- **Logo**: navbar and footer use `cloudmate-logo-dark.webp` (27 KB, same 1024x209
  pixels) instead of the 101 KB PNG. The PNG stays for search-engine logo data.
- **Image sizes**: every `<img>` now has width/height (real file dimensions; read with
  getimagesize() where the file is chosen at runtime), so pages don't jump while loading.
- **Titles**: shared → "Shared Hosting in India | LiteSpeed & cPanel | CloudMate";
  reseller → "Reseller Hosting India | WHM & cPanel | CloudMate" (was 69 characters).
- **Home**: removed the `keywords` meta tag (ignored by Google).
- **Cacheable pages** (routes/web.php): page routes skip the session and CSRF middleware
  (no cookies) and send `Cache-Control: public, max-age=600` with an ETag, so repeat
  visits get `304 Not Modified`. A route that needs a session or a form must be added
  outside that group.
- **Sitemap**: the `<?xml ...?>` line is now added in the route, not the Blade view
  (it broke on PHP with short_open_tag on).
- **public/.htaccess**: Brotli/gzip compression and browser-cache lifetimes for static
  files (CSS/JS 1 day, images/icons/fonts 30 days). Each block only runs if the Apache
  module exists. Checked with `httpd -t`: Syntax OK.
- **Tests**: cache headers / no cookies, image sizes, title length (tests/Feature/SeoTest.php).

Not done (needs a decision on the live server): forcing http → https and www → non-www.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-speed\resources, _backup\2026-11-26-speed\routes, _backup\2026-11-26-speed\bootstrap, _backup\2026-11-26-speed\tests, _backup\2026-11-26-speed\public .
```

```powershell
Remove-Item public\assets\images\cloudmate-logo-dark.webp; php artisan view:clear; php artisan route:clear
```
