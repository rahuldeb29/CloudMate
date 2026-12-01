# Backup: hero tab code removed (25 Nov 2026)

`public/assets/js/hero.js` only drove a plan-tab panel (Web / VPS / Dedicated /
WordPress) that is not in the hero markup, so none of it ever ran. The file was moved
to `_archive/public/assets/js/hero.js` and its `<script>` tag removed from
`resources/views/components/hero.blade.php`. No CSS belonged to it.

Verified: the home page HTML is identical apart from the removed script tag; pricing
toggle, carousel, FAQ and domain search work; all tests pass.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-25-hero-tabs\public, _backup\2026-11-25-hero-tabs\resources .
```

```powershell
php artisan view:clear
```
