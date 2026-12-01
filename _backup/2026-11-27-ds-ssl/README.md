# Backup: design system phase 3, SSL page (27 Nov 2026)

Copies of everything this step touched, from before the change:
- the SSL page view
- the footer and layout
- components.css and ssl-domains.css
- ssl-catalogue.js
- config/pages.php
- tests/Feature/PagesTest.php

`screenshots/` has before/after pairs at desktop width.

## What changed on /ssl-certificates
- **Shared design-system components:**
  - sections and the 1320px container
  - every section heading
  - the hero buttons
  - the "Why SSL matters" list
  - the free-SSL callout
  - the four featured pricing cards (prices now always line up)
  - the "How it works" steps
  - the dark comparison table
  - the final call to action
- **Kept as they were (SSL-specific):** the hero illustration and trust strip, the
  with/without-SSL illustration, the filterable 59-certificate table and its script,
  and the colourful validation grid.
- **Accent:** the page uses the Domains & SSL accent (green) for labels, icons, the
  featured card and the featured table column. Buttons stay brand blue.
- **Footer:** the help banner ("Need help choosing a hosting plan?") is hidden on this
  page only, because the new call-to-action block has the phone, email and office hours.
  - Other pages are unchanged.
  - A page hides the banner by setting `@section('hide_footer_help', '1')`.
- **Shared CSS additions** in components.css:
  - feature list, numbered steps, note and text link
  - the featured table column follows the section accent
  - pricing cards use CSS subgrid so prices line up
- **New test:** the footer banner hides only on pages that opt in.

The old SSL styles in ssl-domains.css are still used by Domains and the company pages.
They will be deleted once those pages move over.

Checked: 1440px and 375px with no sideways scroll; type tabs, search, empty state, reset
and "Compare DV/OV/EV" jump links work; 59/59 prices match the live site; 14 tests pass.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-ds-ssl\resources, _backup\2026-11-27-ds-ssl\public, _backup\2026-11-27-ds-ssl\config, _backup\2026-11-27-ds-ssl\tests .
```

```powershell
php artisan view:clear; php artisan config:clear
```
