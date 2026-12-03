# CloudMate website

The marketing site for CloudMate (web hosting, VPS, servers, domains and SSL), built with
Laravel 12 and plain Blade templates, CSS and JavaScript. There is no database content and no
front-end build step: text and prices live in PHP config files, and pages read them directly.

Orders, logins and the domain checker go to the WHMCS client area
(`config/cloudmate.php` → `client_area_url`). This site only links there.

---

## Run it locally

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan serve
```

Open http://localhost:8000. CSS and JS are served straight from `public/assets/`, so there is
no `npm run` step. Save a file and refresh.

---

## Where things live

```
routes/web.php                  Every URL and which view it shows (plus old-URL redirects, sitemap)
config/
  cloudmate.php                 Plans, prices, checkout links, phone, email, address, map, Trustpilot
  pages.php                     Text for each page's sections (features, comparisons, ribbons…)
  products.php                  Product pages that share one template (VPS India, Colocation, city pages…)
  service_pages.php             Service pages that share one template (SEO, Web Development…)
  page_design.php               Hero image, trust strip and bento grid for those two groups
  faq.php                       FAQ questions and answers
  theme.php                     Which pages get the new theme, their accent colour and hero layout
  abuse.php                     Report-abuse form: recipient and statement
resources/views/
  layouts/app.blade.php         The page shell: <head>, SEO tags, fonts, navbar, footer
  pages/                        One file per page. Each starts with a header saying where its content comes from
  components/                   Reusable sections (navbar, footer, plan-card, faq, hero…)
public/assets/
  css/tokens.css                Design tokens: colours, fonts, sizes, spacing, radius, shadows
  css/styles.css                Navbar and site-wide helpers
  css/<page>.css                Styles for one page (e.g. vps-hosting.css)
  css/plan-card.css             The pricing card used on every page
  css/theme.css                 Accent colours and hero layouts for themed pages
  css/compare-mobile.css        Comparison tables on phones (+ js/compare-mobile.js: plan picker, cards)
  css/mobile.css                Last-loaded phone/tablet fixes
  js/                           One small script per feature, each with a header explaining it
  images/                       Images (.webp); illustrations are generated from resources/illustrations/
app/
  Support/                      Small helpers: Asset (cache-busting URLs), ImageSize, CardScene
  Http/Controllers/             AbuseReportController (the only form with server logic)
  Livewire/                     Unused stubs (see the note in each file)
```

---

## "I want to change…"

| Change | Edit |
| --- | --- |
| A plan's price, features or checkout link | `config/cloudmate.php` → `plans.<type>` and `*_checkout_urls` |
| Business Hosting plans | the `$plans` array at the top of `pages/business-hosting.blade.php` |
| Text on a page (features, comparisons, ribbons) | `config/pages.php` → the page's key |
| A product page like `/vps-india` or `/colocation` | `config/products.php` (+ `config/page_design.php` for its hero image) |
| A service page like `/seo` | `config/service_pages.php` |
| FAQ questions | `config/faq.php` |
| Phone, email, office address, map pin | `config/cloudmate.php` → `support_phone`, `support_email`, `company` |
| Menu items | the array at the top of `components/navbar.blade.php` |
| Footer links | `components/footer.blade.php`; client-area links in `config/cloudmate.php` → `footer_links` |
| Page title / meta description | the `@section('title')` and `@section('meta_description')` lines in the page |
| Brand colours, fonts, spacing | `public/assets/css/tokens.css` |
| A page's accent colour or hero layout | `config/theme.php` (colours defined in `theme.css`) |
| How pricing cards look | `public/assets/css/plan-card.css` |
| Live chat on/off | `config/cloudmate.php` → `tawk` |

If you're not sure, open the page's file in `resources/views/pages/`. Its header lists every
place its content comes from.

---

## How a page is put together

1. `routes/web.php` maps a URL to a view, e.g. `/vps-hosting` → `pages/vps-hosting.blade.php`.
2. The page `@extends('layouts.app')`, which adds the `<head>`, navbar and footer.
3. At the top of the page, an `@php` block reads its data from `config/…`.
4. Sections are either written in the page or pulled in with `@include('components.…')`.
5. A component adds its own CSS/JS with `@pushOnce('styles')` / `@pushOnce('scripts')`, so a
   stylesheet is only loaded on pages that use it.

### Pricing cards

Every pricing grid uses one component:

```blade
<div class="cm-plan-grid" style="--plan-cols: 4">
    @include('components.plan-card', [
        'name' => 'VPS Starter', 'price' => '₹499', 'monthly' => 499, 'yearly' => 399,
        'url' => '…', 'groups' => ['Top Features' => ['1 vCPU', '2 GB RAM']],
    ])
</div>
```

All options are listed at the top of `components/plan-card.blade.php`. The Monthly/Yearly
toggle is `public/assets/js/pricing.js`. It works through `data-*` attributes only, listed at
the top of that file.

### Adding a new page

1. Create `resources/views/pages/my-page.blade.php` (copy a similar page, header included).
2. Add `Route::view('/my-page', 'pages.my-page')->name('my-page');` in `routes/web.php`.
   The sitemap picks it up automatically.
3. Optional: give it the theme by adding it to `config/theme.php`.

---

## Conventions

- **Class prefixes** keep page styles from clashing. Each page uses its own prefix:
  `cmsh-` shared hosting, `cmvps-` VPS, `cmwp-` WordPress, `cmcloud-` cloud hosting,
  `cmbiz-` business, `cmres-` reseller, `cmdedi-` dedicated, `cmds-` SSL/domains and the
  company pages, `cmco-` company pages, `cmpp-` product pages, `cm-` shared parts.
- **Use the tokens** from `tokens.css` (`var(--brand-blue)`, `var(--space-4)`,
  `var(--radius-lg)`, `var(--font-body)`…) in new CSS instead of raw values. Older page CSS
  still has literal values; convert them when you touch a page.
- **Breakpoints:** 600px (phone), 850px (tablet), 1100px (laptop; navbar switches to the
  burger menu), 1350px (wide).
- **Cache-busting:** link assets with `\App\Support\Asset::url('assets/…')`. It adds the file's
  modified time, so visitors never get a stale copy.
- **Don't write `@php` inside a Blade comment.** Blade picks up `@php … @endphp` before it
  removes comments, so the word `@php` in a `{{-- --}}` comment swallows the code after it
  and the page crashes. Write "the PHP block" instead.
- **Images:** use `\App\Support\ImageSize::attr(public_path(…))` to add `width`/`height`, and
  `loading="lazy"` on anything below the first screen.
