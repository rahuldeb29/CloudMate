# Backup: dedicated server page redesign (26 Nov 2026)

Copies of the four files as they were before the redesign.

## What changed
- The server image moved from the hero to the infrastructure section (which was empty).
  It is shown near its real size (472 x 331) so it stays sharp. Add
  `public/assets/images/dedi-infrastructure.webp` and it replaces the illustration.
- Hero: single column on a flat background, one heading colour, no pill badge or
  status dot; the separate trust strip became a plain key-facts row under the hero;
  the three hero check marks (same points again) were removed.
- Section headings: left-aligned, pill badges removed.
- Feature cards: four different pastel gradients replaced by one plain style.
- Use cases: six icon tiles replaced by a simple list.
- Comparison table: the solid blue "Dedicated Server" header became a light highlight.
- Final call to action: flat navy panel, no gradient, decorative circle or icon box.
- "Talk to an Expert" button now uses the brand ink colour instead of the browser's
  default link blue.
- config/pages.php: removed the unused `hero_checks` and the feature colour themes.

Server data, filters, prices and the FAQ are unchanged.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-dedicated-design\resources, _backup\2026-11-26-dedicated-design\public, _backup\2026-11-26-dedicated-design\config .
```

```powershell
php artisan view:clear; php artisan config:clear
```
