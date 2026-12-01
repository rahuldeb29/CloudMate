# Backup: pricing scripts merge (25 Nov 2026)

Exact copies of every file as it was **before** the seven pricing scripts were
merged into one `public/assets/js/pricing.js`. Folder layout mirrors the project.

## What changed
- `public/assets/js/pricing.js` was rewritten to handle every page's Monthly/Yearly
  toggle and the custom VPS configurator, driven by `data-*` attributes.
- These scripts are no longer loaded and were **moved** to `_archive/public/assets/js/`:
  shared-hosting.js, wordpress-hosting.js, vps-hosting.js, reseller-hosting.js,
  cloud-hosting.js, vps-configurator.js
- Blade files: old per-page `<script>` tags replaced by one `pricing.js` tag;
  `data-*` hooks renamed. **No CSS classes, markup structure or styles changed.**
  - resources/views/components/pricing.blade.php
  - resources/views/pages/shared-hosting, wordpress-hosting, vps-hosting,
    reseller-hosting, cloud-hosting (.blade.php)
- config/cloudmate.php: added `yearly_price` to the two home plans (prices that used
  to be hard-coded in pricing.js) and a new `configurators` block (VPS rates and
  enquiry email text, plus the cloud rates from the old cloud-hosting.js).
- public/assets/css/vps-hosting.css: two comments now name pricing.js (no rule changes).

Verified: every price, label, link, mailto text, compare table and tooltip on the six
pages was recorded in both Monthly and Yearly (and the VPS sliders / OS choice)
before and after the change. All matched exactly.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-25-pricing-merge\public, _backup\2026-11-25-pricing-merge\resources, _backup\2026-11-25-pricing-merge\config .
```

```powershell
php artisan view:clear; php artisan config:clear
```

That restores all 15 files, including the six old scripts in public/assets/js.
The copies in `_archive/public/assets/js/` can stay or be deleted.
