# Backup: SSL and Domains page redesign, round 2 (26 Nov 2026)

Copies of the two page views, ssl-domains.css, the old tabs.js and both config files
from before this round.

## What changed
- **SSL page**
  - New "Why SSL matters" section: a with/without-SSL browser illustration and four
    numbered reasons (replaces the "More than a padlock" cards).
  - "All certificates" rebuilt like the dedicated server table: type tabs, brand and
    budget filters, search, sort, brand tiles, validation badges, Order buttons,
    "View all" and an empty state (assets/js/ssl-catalogue.js). Phones show each
    certificate as a card.
  - The "Most popular" card (PositiveSSL) gets the blue highlight; Wildcard has a teal accent.
- **Domains page**
  - Popular extensions: two large featured cards (.com, .in) and six compact cards.
  - Price table restyled like the dedicated server table (extension tile, type badge,
    Register button).
  - "Why CloudMate" rebuilt as the WordPress page's bento grid, with HTML/CSS artwork.
- **Config**: each certificate in `ssl_catalogue` now has brand, validation and coverage;
  each domain has a type (Generic / Country / Niche); `pages.domains.features` became `bento`.
- `public/assets/js/tabs.js` moved to `_archive/` (no longer used).

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-ssl-domains-v2\resources, _backup\2026-11-26-ssl-domains-v2\public, _backup\2026-11-26-ssl-domains-v2\config .
```

```powershell
Remove-Item public\assets\js\ssl-catalogue.js; php artisan view:clear; php artisan config:clear
```
