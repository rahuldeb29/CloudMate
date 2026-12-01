# Backup: SSL "Which type of SSL do you need?" as a bento grid (26 Nov 2026)

Copies of both page views, ssl-domains.css, ssl-catalogue.js and config/pages.php
from before this change.

## What changed
- **SSL page, validation levels**: the three white cards became the colourful bento grid
  used on the WordPress and Domains pages:
  - DV: large blue card
  - OV: wide teal card
  - EV: purple card
  - "Not sure?": light card with a "Talk to an Expert" email link
  - Each card has a numbered label, checklist, pill button and HTML/CSS artwork.
- The "Compare DV/OV/EV certificates" buttons scroll to "All certificates" and open the
  matching type tab (`data-ssl-jump` in ssl-catalogue.js).
- Bento card styles are now positional (`.cmds-bento-1` to `-4`) so both pages share
  them. The Domains view uses `cmds-bento-{{ $loop->iteration }}`; it looks the same as before.
- `config/pages.php`: `ssl.validation_levels` was replaced by `ssl.validation_bento`.
- Removed the unused `.cmds-level*` styles.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-ssl-bento\resources, _backup\2026-11-26-ssl-bento\public, _backup\2026-11-26-ssl-bento\config .
```

```powershell
php artisan view:clear; php artisan config:clear
```
