# Backup: Compare Plans, Cloud Servers, Reseller Plans and Reseller Support pages (27 Nov 2026)

Copies of routes/web.php, both config files, the SEO test and company.css from
before this change.

## What changed
- **New pages** in the SSL/Domains design language, each with the colourful bento grid:
  - `/compare-plans`
    - "What are you building?" plan finder (assets/js/plan-finder.js)
    - Six hosting-type cards with starting prices
    - Dark side-by-side table
    - "Which hosting is right for you?" bento
    - FAQ and call to action
  - `/cloud-servers`
    - Plans: CS-1 to CS-4, with prices and order links from www.cloudmate.in/cloud
    - Specs included with every server
    - Bento, a callout to Compare Plans, FAQ and call to action
  - `/reseller-plans`
    - Reseller-tier bento: Reseller, Master, Alpha and Domain reseller
    - Master M1 to M4 and Alpha A1/A2 plans, from www.cloudmate.in/master-reseller and /alpha-reseller
    - Dark side-by-side table
    - Features included in every plan
    - FAQ and call to action
  - `/reseller-support`
    - "How we help" bento
    - Getting-started steps
    - Reseller and WHM guides, linked to the real knowledge base articles
    - Useful links, FAQ and call to action
- **New files**:
  - resources/views/pages/compare-plans.blade.php
  - resources/views/pages/cloud-servers.blade.php
  - resources/views/pages/reseller-plans.blade.php
  - resources/views/pages/reseller-support.blade.php
  - resources/views/components/plan-card.blade.php
  - public/assets/js/plan-finder.js
- **Config**:
  - config/cloudmate.php has `cloud_servers` and `reseller_tiers` (prices, specs, client-area product ids).
  - config/pages.php has `compare`, `cloud_servers`, `reseller_plans` and `reseller_support`.
- **CSS**: company.css has new sections 8 (plan finder, hosting-type cards) and 9 (spec tiles, two-card grid, wide tables).
- **Routes**: the four pages no longer use the "coming soon" page. Only `managed-hosting` still does.
- **Tests**: SeoTest checks the four new pages, and uses /managed-hosting as its "coming soon" example.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-plans-pages\routes, _backup\2026-11-27-plans-pages\config, _backup\2026-11-27-plans-pages\tests, _backup\2026-11-27-plans-pages\public .
```

```powershell
Remove-Item resources\views\pages\compare-plans.blade.php, resources\views\pages\cloud-servers.blade.php, resources\views\pages\reseller-plans.blade.php, resources\views\pages\reseller-support.blade.php, resources\views\components\plan-card.blade.php, public\assets\js\plan-finder.js
```

```powershell
php artisan route:clear; php artisan view:clear; php artisan config:clear
```
