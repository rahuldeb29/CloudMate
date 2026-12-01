# Backup: design system phase 1, tokens (27 Nov 2026)

A copy of public/assets/css/tokens.css from before this change.

## What changed
`tokens.css` now holds the full design system as CSS variables, all prefixed `--ds-`
(`--cm-` was already used by the navbar):
- colour: brand, text, surfaces, lines, status, and one accent per product family
  (hosting blue, servers indigo, domains/SSL green, reseller purple, support neutral)
- type: Poppins only; a 9-step scale from 12 to 56px, with 16px body text; weights,
  line heights and letter spacing
- spacing: 4px steps, plus three section paddings
- layout: a 1320px container and responsive gutters
- corners: 5 radii
- shadows: 3, plus a focus ring
- motion: 2 speeds and one easing, set to 0 for reduced motion
- layers: z-index values

The seven existing `--brand-*` colours keep their exact values.

**Nothing on screen changed.** Nothing uses the `--ds-*` tokens yet. Before/after
computed styles of every element were identical on /, /ssl-certificates,
/shared-hosting, /vps-hosting, /about-us and /compare-plans. All 12 tests pass.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-design-tokens\public .
```
