# Backup: About Us, Help Center, Knowledge Base and Contact pages (27 Nov 2026)

Copies of routes/web.php, both config files, the SEO test, and the navbar, footer,
cta-section, faq and why-choose components from before this change.

## What changed
- **New pages**, in the SSL/Domains design language, each with the colourful bento grid:
  - `/about-us`: About Us
    - Hero with a company profile card (no trust strip under the hero)
    - "Who we are" with four numbers
    - "What we do" bento
    - Values
    - Parent company band (LHY Technologies)
    - Final call to action
  - `/help-center`: Help Center
    - Search box (searches the knowledge base page)
    - "Get support" bento: guides, ticket, call, status
    - Client-area shortcuts
    - How support works
    - FAQ
  - `/knowledge-base`: Knowledge Base
    - Search that filters the popular guides (assets/js/knowledge-base.js)
    - Nine popular guides
    - Category bento
    - More topics
    - "Still stuck?" callout
  - `/contact`: Contact
    - Hero
    - Ticket/phone/email/office bento
    - Office details with a Google map
    - Other enquiries
    - FAQ
- **New files**:
  - resources/views/pages/about.blade.php
  - resources/views/pages/help-center.blade.php
  - resources/views/pages/knowledge-base.blade.php
  - resources/views/pages/contact.blade.php
  - resources/views/components/bento-grid.blade.php
  - public/assets/css/company.css
  - public/assets/js/knowledge-base.js
- **Content**:
  - config/pages.php has `about`, `help`, `kb` and `contact`.
  - config/cloudmate.php has `company`: address, hours and links.
  - Facts come from www.cloudmate.in/about, /contact and the client-area knowledge base.
  - Guide and category links point to the real articles on host.cloudmate.in.
- **Routes**:
  - Help Center and Knowledge Base no longer use the "coming soon" page.
  - `/contact-support` was replaced by `/contact` (route name `contact`).
  - Every `route('contact-support')` link now uses `route('contact')`.
- **Links**: the navbar "About Us" link and the footer About, Contact Us, Help Center,
  Knowledge Base and Contact Support links now point to the new pages.
- **Tests**: SeoTest checks the four new pages, and uses /compare-plans as its "coming soon" example.

## Roll back
From the project folder in PowerShell:

```powershell
Copy-Item -Recurse -Force _backup\2026-11-27-company-pages\routes, _backup\2026-11-27-company-pages\config, _backup\2026-11-27-company-pages\resources, _backup\2026-11-27-company-pages\tests .
```

```powershell
Remove-Item resources\views\pages\about.blade.php, resources\views\pages\help-center.blade.php, resources\views\pages\knowledge-base.blade.php, resources\views\pages\contact.blade.php, resources\views\components\bento-grid.blade.php, public\assets\css\company.css, public\assets\js\knowledge-base.js
```

```powershell
php artisan route:clear; php artisan view:clear; php artisan config:clear
```
