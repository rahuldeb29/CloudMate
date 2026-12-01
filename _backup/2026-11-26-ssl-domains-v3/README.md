# Backup: Compare section and design polish (26 Nov 2026)

Copies of both page views, ssl-domains.css, ssl-catalogue.js and both config files from
before this change.

## What changed
- **SSL page, "Compare SSL certificate types at a glance"**
  - The section sits on a dark navy band with soft blue and purple glows, so it stands
    out from the light sections around it.
  - The table is a raised white card.
  - Each column header has:
    - the certificate's coloured icon
    - a large price
    - an "Order now" button linking to the same store page as the cards above
  - The popular column (Standard SSL) has a filled blue header, a yellow "Most popular"
    tab and a blue outline down the column.
  - Feature icons sit in small tiles.
  - Rows highlight on hover.
  - On phones the feature column stays fixed while the table scrolls sideways.
  - A "See all 59 certificates" link sits below the table.
- **SSL page, "How it works"**: the four steps are white cards. Each has a coloured icon
  (blue, teal, purple, green) and a large step number, and the cards lift on hover. The
  icons were added to `pages.ssl.steps` in config/pages.php.
- **Domains page, naming tips**: white cards with coloured icon tiles (blue, teal, purple
  per column), lifting on hover.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-ssl-domains-v3\resources, _backup\2026-11-26-ssl-domains-v3\public, _backup\2026-11-26-ssl-domains-v3\config .
```

```powershell
php artisan view:clear; php artisan config:clear
```
