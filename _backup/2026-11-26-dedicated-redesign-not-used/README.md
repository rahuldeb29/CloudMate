# Dedicated server page redesign (not used)

The cleaned-up design tried on 26 Nov 2026 and then rolled back at the owner's request:
flat hero with a key-facts row, no pill badges, plain feature cards, use-case list,
flat navy call to action. Kept here in case it's wanted later.

The live page is the original design with two changes:
- the server image (cloudmate-server.webp) shows only in the infrastructure section,
  uncropped;
- the hero's image area is an empty reserved slot that shows
  public/assets/images/dedi-hero.webp as soon as that file is added.

## Use this redesign instead
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-dedicated-redesign-not-used\resources, _backup\2026-11-26-dedicated-redesign-not-used\public, _backup\2026-11-26-dedicated-redesign-not-used\config .
```

```powershell
php artisan view:clear; php artisan config:clear
```
