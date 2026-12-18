# CloudMate VPS landing page (Meta Ads)

A standalone landing page at `/vps-offers/` for Facebook and Instagram ad traffic. It is plain PHP 8 with
vanilla JS and CSS. It doesn't use Laravel, a database or Composer, and it shares no code, styles or
configuration with the main site.

| File | Purpose |
|---|---|
| `index.php` | The page (13 sections). Holds the verified plan data in `$plans`, sends `X-Robots-Tag: noindex, follow` and a CSP |
| `style.css`, `script.js` | Styling and behaviour (plan modal, accordions, form, consent-aware Meta Pixel) |
| `contact.php` | Contact-sales endpoint: CSRF token, honeypot, time trap, rate limit, validation, SMTP/mail() delivery, server-side Lead (CAPI) |
| `track.php` | Optional Conversions API relay for PageView / ViewContent / InitiateCheckout / Contact (never Lead or Purchase) |
| `inc/config.php` | Safe defaults + loader (`config.local.php` → `VPS_OFFERS_CONFIG` file → `VPS_OFFERS_*` env vars) |
| `inc/lib.php` | Helpers (sessions, rate limiting, SMTP client, CAPI) |
| `config.sample.php` | Template for `config.local.php` |
| `.htaccess` | Denies `inc/`, config and docs; noindex header; no-store caching for PHP. No rewrite rules |

## Deploy

1. Upload the `vps-offers/` folder to the web root (next to the main site's `index.php`). Don't change
   any existing file. The root `.htaccess` leaves real directories alone, so `/vps-offers/` is served directly.
2. Create the config with the real values on the server only:
   - `cp config.sample.php config.local.php` and edit it (it is git-ignored and denied by `.htaccess`), **or**
   - put it outside the web root and set `SetEnv VPS_OFFERS_CONFIG /home/USER/vps-offers.php`, **or**
   - set individual env vars, e.g. `VPS_OFFERS_SMTP_PASSWORD`, `VPS_OFFERS_META_PIXEL_ID`.
3. Set `storage_dir` to a writable folder, ideally outside the web root. It holds rate-limit counters only,
   with IPs hashed. The default is the system temp folder.
4. Check:
   - `curl -sI https://www.cloudmate.in/vps-offers/ | grep -i -E "x-robots|cache-control"` shows
     `noindex, follow`, and Cache-Control is **not** `public` (the root `.htaccess` sets public caching
     for `.php`; this folder overrides it, but confirm on LiteSpeed).
   - `https://www.cloudmate.in/vps-offers/inc/config.php` and `/config.local.php` return 403/404.
   - Send a real test enquiry and confirm it arrives at `sales_recipients`.
5. Don't add the page to `sitemap.xml` or `robots.txt` (robots must stay crawlable so the noindex is seen).

### Required configuration

| Key | Needed for | Notes |
|---|---|---|
| `mail_transport`, `smtp_*`, `mail_from` | Contact form | Enquiries go to `sales_recipients` (default support@cloudmate.in). Until the mail account is set, the form answers 503 with the support email and phone, and never shows a false "sent" |
| `meta_pixel_id` | Pixel | Digits only (10–20). Empty = no Pixel code is loaded at all |
| `meta_capi_token` | Conversions API | Optional. Server-side only, never sent to the browser |
| `meta_test_event_code` | Testing CAPI | Remove after testing |
| `require_tracking_consent` | Consent banner | Default `true`: Pixel loads only after "Accept" |
| `trust_proxy_headers` | Correct client IP behind Cloudflare/CDN | Leave `false` unless a trusted proxy sets the headers |

## Meta tracking

- **PageView**: when the Pixel loads, after consent.
- **ViewContent**: when the pricing table is first seen, and when a plan's "View Features" opens (value + currency).
- **InitiateCheckout**: when a "Get Now" / checkout link is clicked (plan, value, currency).
- **Contact**: on the first focus of the contact form, or a click on the phone link.
- **Lead**: only after `contact.php` has accepted and delivered the enquiry. The browser and server events share an `event_id` for deduplication.
- **Purchase is not fired here.** Track it from the billing system (WHMCS order/invoice-paid hook or
  Meta's partner integration). UTM parameters are carried onto the checkout URLs to support this.
- Interactions before consent aren't lost: the event fires on the next qualifying interaction after "Accept".
- `fbclid` becomes `_fbc` and travels with CAPI events. UTMs and `fbclid` are kept in sessionStorage, added to the
  enquiry email, and appended to checkout links.

## Updating prices or plans

Prices, specs and WHMCS product IDs are in `$plans` at the top of `index.php` (verified against
`host.cloudmate.in` on 17 Dec 2026: RG-VPS1–8, pid 302–309). Prices are shown in USD only and checkout links use `currency=3` (USD); the INR figures in `$plans` are kept for reference but never shown.
Edit them there; the table, modal, hero and JSON for the script all read from it.

## Items to confirm before running ads

- RG-VPS5 traffic: the website says 20 TB, but the billing portal says "Unmetered" (page shows 20 TB).
- The billing portal lists identical 6/12-month prices to monthly; the page only claims monthly billing.
- Provisioning time is not stated (no "instant" claim); virtualisation type is not stated.
- Windows Server licence cost is not stated. Check whether it adds a fee at checkout.
- Images `hero-server.webp`, `infrastructure.webp` and the logo are copies of existing CloudMate site
  assets. Confirm the licences cover ad landing-page use.
- The navbar and footer reproduce www.cloudmate.in's own navbar and footer (menus, links, notice bar) in this
  folder's own markup and CSS; nothing is loaded from the main site. `lhy-logo.png`, `social-*.png` and `pay-*`
  are copies of the main site's footer images. The yellow notice bar repeats the main site's current offer
  ("Save 20% on all Shared Hosting Plans", promo NEWUSER); update or remove it in `index.php` when that offer changes.
  The page logo is deliberately not a link.
- Reviews: five real 5-star reviews are copied word for word from trustpilot.com/review/cloudmate.in
  (snapshot 18 Dec 2026, TrustScore 4.1 from 28 reviews; `$reviews` and `$reviewSummary` in `index.php`).
  Each card links to its original review, and the overall score is shown next to them. The profile also has
  1-star reviews; refresh the score and count when they change.
- Refund copy follows lhytechnologies.com/legal-refund-policy (7 days, new customers' first order).
