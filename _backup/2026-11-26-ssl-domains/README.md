# Backup: SSL Certificates and Domains pages (26 Nov 2026)

Copies of `resources/`, `routes/`, `config/` and `tests/` from before the two pages were added.

## What was added
- **/ssl-certificates** — resources/views/pages/ssl-certificates.blade.php
- **/domains** — resources/views/pages/domains.blade.php
- **public/assets/css/ssl-domains.css** — shared styles (prefix `cmds-`), built from the
  VPS / hosting pages' values so both pages match the existing design.
- **config/cloudmate.php** — `domains` (one list for the Domains page and the home hero
  price pills), `ssl` certificates, `ssl_checkout_urls`.
- **config/pages.php** — `ssl` and `domains` page copy.
- **routes/web.php** — the two routes (inside the cacheable page group; added to the
  sitemap automatically).
- **Menu and footer** — "SSL Certifications" (typo) is now "SSL Certificates" and links to
  the page; Domains, Domain Registration / Transfer / Pricing and SSL Certificates links
  now go to the new pages instead of `#`.
- **tests/Feature/SeoTest.php** — both pages added to the SEO checks.

## Real prices (added later the same day)
- SSL: all 59 certificates, prices (incl. 18% GST) and order links copied from
  www.cloudmate.in/ssl into `ssl_catalogue`; the four featured cards point at catalogue
  entries. Checked automatically: every name, price and order link matches the live page.
- Domains: the 8 extensions and "starting at" prices from www.cloudmate.in/domains.
  The live site lists no renewal/transfer prices, so the table shows one price.
- Domain search posts to cart.php?a=add&domain=register (same as the live site);
  transfer goes to cart.php?a=add&domain=transfer&query=...
- Feature wording matches the live pages (DNS management, domain lock, auto-renewal,
  email forwarding, status alerts, privacy protection for a fee; expert SSL support).

## Still to confirm
- Free SSL on shared and WordPress hosting (stated on those pages already).
- One live price had three decimals (Comodo OV Unified Communications Wildcard,
  ₹26061.758); it is shown as ₹26,061.76.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-26-ssl-domains\resources, _backup\2026-11-26-ssl-domains\routes, _backup\2026-11-26-ssl-domains\config, _backup\2026-11-26-ssl-domains\tests .
```

```powershell
Remove-Item resources\views\pages\ssl-certificates.blade.php, resources\views\pages\domains.blade.php, public\assets\css\ssl-domains.css; php artisan view:clear; php artisan config:clear; php artisan route:clear
```
