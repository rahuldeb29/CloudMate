# Backup: design system phase 2, shared components (27 Nov 2026)

Copies of routes/web.php and tests/Feature/SeoTest.php from before this change.
Everything else in this phase is a new file.

## What changed
- **New: public/assets/css/components.css**, built only from the `--ds-*` tokens.
  Class prefix `ds-`, which nothing else on the site uses. It contains:
  - layout: container, sections (light, tinted, dark), grids
  - headings and buttons: section heading; buttons in four styles (primary, outline,
    ghost, white) and two sizes
  - small parts: icon tile, badges, pills, card, checklist, search field, callout
  - large parts: one pricing card, one comparison table, one call-to-action block
  - product-family accents: `.ds-accent-hosting`, `-servers`, `-domains`, `-reseller`, `-support`
- **New Blade components in resources/views/components/ds/**: `<x-ds.button>`,
  `<x-ds.section-heading>`, `<x-ds.plan-card>`, `<x-ds.compare-table>`,
  `<x-ds.callout>` and `<x-ds.cta>`.
- **New hidden page, /styleguide** (resources/views/pages/styleguide.blade.php and
  public/assets/css/styleguide.css). It shows every token and component and is
  `noindex, nofollow`. The sitemap route now leaves it out.
- **New test**: SeoTest checks that /styleguide is noindex, loads components.css and is
  not in the sitemap.
- **No existing page changed.** Only /styleguide loads components.css. All 13 tests pass.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-design-components\routes, _backup\2026-11-27-design-components\tests .
```

```powershell
Remove-Item -Recurse resources\views\components\ds; Remove-Item resources\views\pages\styleguide.blade.php, public\assets\css\components.css, public\assets\css\styleguide.css
```

```powershell
php artisan route:clear; php artisan view:clear
```
