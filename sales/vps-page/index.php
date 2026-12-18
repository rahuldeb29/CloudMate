<?php
/**
 * CloudMate — VPS landing page for Meta (Facebook / Instagram) ads.
 * Standalone: no Laravel, no shared includes, no assets from the main website.
 * Plan data below was verified against https://www.cloudmate.in/vps and the
 * billing portal (host.cloudmate.in) on 17 Dec 2026.
 */

declare(strict_types=1);

header('X-Robots-Tag: noindex, follow');
header('Cache-Control: private, no-cache');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://connect.facebook.net https://widget.trustpilot.com; "
    . "img-src 'self' data: https://www.facebook.com https://*.trustpilot.com; connect-src 'self' https://www.facebook.com https://connect.facebook.net; "
    . "frame-src https://widget.trustpilot.com; style-src 'self' 'unsafe-inline'; font-src 'self'; form-action 'self'; base-uri 'self'; object-src 'none'");

define('VPS_OFFERS', true);
require __DIR__ . '/inc/config.php';
require __DIR__ . '/inc/lib.php';

$cfg = vo_config();

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* --------------------------------------------------------------------------
 * Verified plan data — Regular VPS (the only category with live checkout links).
 * Prices are the billing portal's monthly prices, before tax.
 * INR: Indian customers are charged 18% GST on top (cloudmate.in/vps: "All Plans include Tax @ 18% for Indian Users").
 * Checkout: host.cloudmate.in/cart.php?a=add&pid=<pid>&currency=<1 INR | 3 USD>
 * ------------------------------------------------------------------------ */
$plans = [
    ['id' => 'RG-VPS1', 'pid' => 302, 'type' => 'Regular Test Instance', 'cores' => 1, 'ram' => '512 MB', 'storage' => 10,  'traffic' => '1 TB',      'uplink' => '50 Mbps',  'price' => ['USD' => 5,  'INR' => 400]],
    ['id' => 'RG-VPS2', 'pid' => 303, 'type' => 'Regular Instance',      'cores' => 1, 'ram' => '1 GB',   'storage' => 20,  'traffic' => '2 TB',      'uplink' => '100 Mbps', 'price' => ['USD' => 6,  'INR' => 480]],
    ['id' => 'RG-VPS3', 'pid' => 304, 'type' => 'Regular Instance',      'cores' => 1, 'ram' => '2 GB',   'storage' => 10,  'traffic' => '2 TB',      'uplink' => '100 Mbps', 'price' => ['USD' => 6,  'INR' => 480]],
    ['id' => 'RG-VPS4', 'pid' => 305, 'type' => 'Regular Instance',      'cores' => 2, 'ram' => '4 GB',   'storage' => 40,  'traffic' => '5 TB',      'uplink' => '250 Mbps', 'price' => ['USD' => 10, 'INR' => 800]],
    ['id' => 'RG-VPS5', 'pid' => 306, 'type' => 'Regular Instance',      'cores' => 4, 'ram' => '8 GB',   'storage' => 80,  'traffic' => '20 TB',     'uplink' => '500 Mbps', 'price' => ['USD' => 16, 'INR' => 1280]],
    ['id' => 'RG-VPS6', 'pid' => 307, 'type' => 'Regular Instance',      'cores' => 4, 'ram' => '16 GB',  'storage' => 160, 'traffic' => 'Unmetered', 'uplink' => '1 Gbps',   'price' => ['USD' => 24, 'INR' => 1920]],
    ['id' => 'RG-VPS7', 'pid' => 308, 'type' => 'Regular Instance',      'cores' => 8, 'ram' => '16 GB',  'storage' => 320, 'traffic' => 'Unmetered', 'uplink' => '1 Gbps',   'price' => ['USD' => 32, 'INR' => 2560]],
    ['id' => 'RG-VPS8', 'pid' => 309, 'type' => 'Regular Instance',      'cores' => 8, 'ram' => '32 GB',  'storage' => 640, 'traffic' => 'Unmetered', 'uplink' => '2 Gbps',   'price' => ['USD' => 64, 'INR' => 5120]],
];

/** Included on every Regular VPS plan (cloudmate.in/vps + billing portal configure page). */
$included = [
    'Full root / administrator access',
    '3.0 GHz CPU cores and DDR4 RAM',
    'SSD storage',
    'DDoS protection',
    '1 dedicated IPv4 + free IPv6',
    '99.95% network uptime guarantee',
    'Linux or Windows Server images',
    'Derby (UK) or Gravelines (France)',
    '24×7 ticket support',
];

/* Prices are shown in US dollars only (INR figures above are kept for reference, not displayed). */
$currency = 'USD';

function price_label(float $amount, string $cur): string
{
    return $cur === 'INR' ? '₹' . number_format($amount, 0, '.', ',') : '$' . rtrim(rtrim(number_format($amount, 2, '.', ','), '0'), '.');
}
function checkout_url(int $pid, string $cur): string
{
    return 'https://host.cloudmate.in/cart.php?a=add&pid=' . $pid . '&currency=' . ($cur === 'INR' ? 1 : 3);
}

$from = [
    'USD' => min(array_map(static fn ($p) => $p['price']['USD'], $plans)),
    'INR' => min(array_map(static fn ($p) => $p['price']['INR'], $plans)),
];
$fromLabel = price_label($from[$currency], $currency);
$fromAttrs = 'data-usd="' . e(price_label($from['USD'], 'USD')) . '/month"';

$planJson = array_map(static fn ($p) => [
    'id' => $p['id'], 'type' => $p['type'], 'cores' => $p['cores'], 'ram' => $p['ram'], 'storage' => $p['storage'] . ' GB',
    'traffic' => $p['traffic'], 'uplink' => $p['uplink'], 'price' => ['USD' => $p['price']['USD']], 'pid' => $p['pid'],
    'url' => ['USD' => checkout_url($p['pid'], 'USD')],
], $plans);

$pageConfig = [
    'pixelId'         => $cfg['meta_pixel_id'],
    'consentRequired' => (bool) $cfg['require_tracking_consent'],
    'capi'            => $cfg['meta_capi_token'] !== '',
    'currency'        => $currency,
    'included'        => $included,
];

$title       = 'Fast SSD VPS Servers from ' . $fromLabel . '/month | CloudMate';
$description = 'Self-managed SSD VPS in the UK and France with full root access, Linux or Windows, DDoS protection and a 99.95% network uptime guarantee. Plans from ' . $fromLabel . '/month.';
$siteUrl     = (string) $cfg['site_url'];
$showCookie  = $cfg['meta_pixel_id'] !== '' && $cfg['require_tracking_consent'];
$asset       = static fn (string $f): string => $f . '?v=' . (string) @filemtime(__DIR__ . '/' . $f);
$jsonFlags   = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<meta name="robots" content="noindex, follow">
<meta name="googlebot" content="noindex, follow">
<meta name="theme-color" content="#0060fe">
<link rel="canonical" href="<?= e($siteUrl) ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="CloudMate">
<meta property="og:title" content="Self-managed SSD VPS servers in the UK &amp; France | CloudMate">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($siteUrl) ?>">
<meta property="og:image" content="<?= e($siteUrl) ?>images/og-vps.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="CloudMate self-managed SSD VPS servers in the UK and France">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" href="images/favicon.png">
<link rel="preload" href="fonts/poppins-800.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="images/hero-server.webp" as="image" fetchpriority="high" media="(min-width: 641px)">
<link rel="stylesheet" href="<?= e($asset('style.css')) ?>">
<script id="vo-config" type="application/json"><?= json_encode($pageConfig, $jsonFlags) ?></script>
<script id="vo-plans" type="application/json"><?= json_encode($planJson, $jsonFlags) ?></script>
<script src="<?= e($asset('script.js')) ?>" defer></script>
</head>
<body data-currency="<?= e($currency) ?>">
<svg xmlns="http://www.w3.org/2000/svg" class="sprite" aria-hidden="true" focusable="false">
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
  <symbol id="i-down" viewBox="0 0 24 24"><path d="M12 5v14M6 13l6 6 6-6"/></symbol>
  <symbol id="i-chev" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-x" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></symbol>
  <symbol id="i-cpu" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9.5" y="9.5" width="5" height="5" rx="1"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/></symbol>
  <symbol id="i-disk" viewBox="0 0 24 24"><ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></symbol>
  <symbol id="i-globe" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></symbol>
  <symbol id="i-terminal" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 9l3 3-3 3M12.5 15H17"/></symbol>
  <symbol id="i-support" viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19c0 1.5-2 2.5-5 2.5"/></symbol>
  <symbol id="i-pulse" viewBox="0 0 24 24"><path d="M3 12h4l2.5-6 5 12 2.5-6h4"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-12a7 7 0 0114 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></symbol>
  <symbol id="i-tag" viewBox="0 0 24 24"><path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.5"/></symbol>
  <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></symbol>
  <symbol id="i-code" viewBox="0 0 24 24"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M14 4l-4 16"/></symbol>
  <symbol id="i-box" viewBox="0 0 24 24"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/></symbol>
  <symbol id="i-branch" viewBox="0 0 24 24"><circle cx="6" cy="5" r="2"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="8" r="2"/><path d="M6 7v10M18 10c0 4-6 3-12 7"/></symbol>
  <symbol id="i-briefcase" viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2M3 12h18"/></symbol>
  <symbol id="i-flow" viewBox="0 0 24 24"><rect x="3" y="3" width="6" height="6" rx="1.5"/><rect x="15" y="15" width="6" height="6" rx="1.5"/><path d="M9 6h5a3 3 0 013 3v6M15 18h-5a3 3 0 01-3-3V9"/></symbol>
  <symbol id="i-key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3M14 9l2 2"/></symbol>
  <symbol id="i-monitor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/></symbol>
  <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 018 0v3"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6.5 8.5-6.5"/></symbol>
  <symbol id="i-star" viewBox="0 0 24 24"><path d="M12 3l2.8 5.8 6.2.9-4.5 4.4 1.1 6.2L12 17.4l-5.6 2.9 1.1-6.2L3 9.7l6.2-.9z"/></symbol>
</svg>

<a class="skip-link" href="#plans">Skip to VPS plans</a>

<!-- HEADER (sticky). The logo only returns to the top of this page; it does not link to the main site. -->
<header class="site-header" id="site-header">
  <p class="offer-bar">Linux VPS from <strong>$<?= e((string) $plans[0]['price']['USD']) ?>/month</strong><span class="offer-bar__more"> · 7-day refund for new customers · No setup fee</span></p>
  <div class="container site-header__inner">
    <a href="#main" class="site-header__logo" aria-label="CloudMate, back to top">
      <img src="images/cloudmate-logo.webp" alt="" width="160" height="36" decoding="async">
    </a>
    <nav class="site-header__tabs" aria-label="Page sections">
      <ul>
        <li><a href="#plans">Plans</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#use-cases">Use Cases</a></li>
        <li><a href="#why-us">Why Us</a></li>
        <li><a href="#reviews">Reviews</a></li>
        <li><a href="#faq">FAQ</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
    <div class="site-header__actions">
      <a href="tel:+919461043473" class="site-header__phone" data-contact-intent>+91 94610 43473</a>
      <a href="#plans" class="site-header__cta"><span>See <span class="site-header__cta-extra">VPS </span>plans</span></a>
    </div>
  </div>
</header>

<main id="main" tabindex="-1">

<!-- 1. HERO -->
<section class="hero">
  <div class="container hero__grid">
    <div class="hero__copy">
      <p class="eyebrow eyebrow--dark">DERBY, UK · GRAVELINES, FRANCE · DDoS PROTECTED</p>
      <h1>Fast SSD VPS Server<br>From <span class="accent price-swap" <?= $fromAttrs ?>><?= e($fromLabel) ?>/month</span></h1>
      <ul class="ticks">
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Full root access, Linux or Windows</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>DDoS protection · free IPv6 · self-managed</li>
        <li><svg aria-hidden="true"><use href="#i-check"/></svg>Built for developers, startups, agencies and growing businesses</li>
      </ul>
      <div class="hero__ctas">
        <a class="btn btn--primary btn--lg" href="#plans" data-scroll>Start at <span class="price-swap" <?= $fromAttrs ?>><?= e($fromLabel) ?>/month</span></a>
        <a class="link-arrow" href="#plans" data-scroll>See plans and prices <svg aria-hidden="true"><use href="#i-down"/></svg></a>
      </div>
      <p class="hero__assure">7-day refund for new customers · Billed monthly · No setup fee · Prices exclude applicable taxes</p>
    </div>
    <div class="hero__media">
      <picture>
        <source media="(max-width: 640px)" srcset="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
        <img src="images/hero-server.webp" width="471" height="330" alt="Rack-mounted servers in a data centre" fetchpriority="high">
      </picture>
    </div>
  </div>
</section>

<!-- 2. STATS STRIP -->
<section class="kpi" aria-label="CloudMate VPS at a glance">
  <div class="kpi__track">
    <?php
    $kpis = [
        ['99.95%', 'Network uptime guarantee'],
        ['2 Gbps', 'Max plan uplink'],
        ['UK · FR', 'Server regions'],
        ['24×7', 'Ticket support'],
        ['IPv6', 'Free on every plan'],
        ['16', 'OS images at checkout'],
    ];
    for ($loop = 0; $loop < 2; $loop++): ?>
      <ul class="kpi__list"<?= $loop ? ' aria-hidden="true"' : '' ?>>
        <?php foreach ($kpis as [$big, $small]): ?>
          <li><strong><?= e($big) ?></strong><span><?= e($small) ?></span></li>
        <?php endforeach; ?>
      </ul>
    <?php endfor; ?>
  </div>
</section>

<!-- 3. PRICING -->
<section class="plans" id="plans" tabindex="-1" aria-labelledby="plans-h">
  <div class="container">
    <h2 class="h2 center" id="plans-h">Simple monthly pricing. <span class="accent">No setup fees.</span></h2>
    <p class="lead center">Every plan includes SSD storage, a dedicated IPv4 address, free IPv6, DDoS protection, full root access and a 99.95% network uptime guarantee.</p>
    <ul class="pills">
      <li><svg aria-hidden="true"><use href="#i-support"/></svg>24×7 Ticket Support</li>
      <li><svg aria-hidden="true"><use href="#i-terminal"/></svg>Linux or Windows</li>
      <li><svg aria-hidden="true"><use href="#i-pin"/></svg>UK &amp; France regions</li>
    </ul>

    <div class="currency" role="note">
      <span class="currency__label">All prices in US dollars (USD)</span>
    </div>

    <div class="table-wrap">
      <table class="ptable">
        <caption class="sr-only">CloudMate Regular VPS plans with vCPU cores, RAM, SSD storage, monthly traffic, uplink and monthly price</caption>
        <thead>
          <tr>
            <th scope="col">Plan</th>
            <th scope="col">vCPU Cores</th>
            <th scope="col">RAM</th>
            <th scope="col">SSD Storage</th>
            <th scope="col">Traffic / mo</th>
            <th scope="col">Uplink</th>
            <th scope="col">Monthly Price</th>
            <th scope="col">Get Now</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($plans as $i => $p): ?>
          <tr>
            <th scope="row" class="ptable__plan"><span class="ptable__name"><?= e($p['id']) ?></span><span class="ptable__type"><?= e($p['type']) ?></span></th>
            <td data-label="vCPU Cores"><?= e($p['cores']) ?></td>
            <td data-label="RAM"><?= e($p['ram']) ?></td>
            <td data-label="SSD Storage"><?= e($p['storage']) ?> GB</td>
            <td data-label="Traffic / mo"><?= e($p['traffic']) ?></td>
            <td data-label="Uplink"><?= e($p['uplink']) ?></td>
            <td class="ptable__price">
              <span class="ptable__amount"><strong class="price-swap" data-usd="<?= e(price_label($p['price']['USD'], 'USD')) ?>"><?= e(price_label($p['price'][$currency], $currency)) ?></strong><span class="per">/mo</span></span>
              <small>Billed monthly</small>
            </td>
            <td class="ptable__actions">
              <a class="btn btn--primary btn--sm" href="<?= e(checkout_url($p['pid'], $currency)) ?>" data-checkout="<?= e($i) ?>" aria-label="Get <?= e($p['id']) ?> now">Get Now</a>
              <button type="button" class="btn-link" data-features="<?= e($i) ?>" aria-haspopup="dialog">View Features</button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <ul class="plans__assure">
      <li><svg aria-hidden="true"><use href="#i-check"/></svg>Billed monthly, no setup fee</li>
      <li><svg aria-hidden="true"><use href="#i-check"/></svg>7-day refund for new customers</li>
      <li><svg aria-hidden="true"><use href="#i-check"/></svg>Extra IPv4 addresses at checkout</li>
    </ul>
    <p class="plans__more">Choose your region (Derby, UK or Gravelines, France) and operating system at checkout. Need more cores, RAM or a custom setup? <a href="#contact" data-scroll>Talk to sales</a>.</p>
  </div>
</section>

<!-- 4. GUARANTEE -->
<section class="guarantee" aria-labelledby="guarantee-h">
  <div class="container">
    <div class="guarantee__card">
      <div class="guarantee__copy">
        <h2 id="guarantee-h">Try it for 7 days. Not right for you? Get a full refund.</h2>
        <p>New to CloudMate? Deploy your VPS, test your site and run your workload. If it isn't working out within 7 days of your first order, ask for a full refund.</p>
        <a class="btn btn--white" href="#plans" data-scroll>Claim My VPS Now <svg aria-hidden="true"><use href="#i-arrow"/></svg></a>
        <p class="guarantee__fine">For a new customer's first order. Servers suspended for abuse or terms violations are not eligible. <a href="https://lhytechnologies.com/legal-refund-policy/" target="_blank" rel="noopener">Read the refund policy</a></p>
      </div>
      <div class="guarantee__media">
        <img src="images/money-back.webp" width="300" height="300" alt="7-day full refund badge for new customers" loading="lazy" decoding="async">
      </div>
    </div>
  </div>
</section>

<!-- 5. FEATURES -->
<section class="features" id="features" aria-labelledby="features-h">
  <div class="container">
    <p class="eyebrow center">INCLUDED ON EVERY PLAN · RG-VPS1 TO RG-VPS8</p>
    <h2 class="h2 center" id="features-h">Features of every <span class="accent">CloudMate</span> VPS plan</h2>
    <p class="lead center">Protection, access and connectivity come standard with every Regular VPS. None of these are paid add-ons.</p>
    <div class="fgrid">
      <?php
      $features = [
          ['i-shield',   'DDoS protection',          'Every VPS sits behind CloudMate\'s centralised DDoS protection, so attack traffic is filtered before it reaches your server.', 'Security', 'blue'],
          ['i-terminal', 'Full root access',         'Complete root or administrator control. Install any stack and manage the server your way.', 'Control', ''],
          ['i-monitor',  'Linux or Windows',         'Pick AlmaLinux, Rocky Linux, Ubuntu, Debian and more, or Windows Server 2022 / 2025, at checkout.', 'Control', ''],
          ['i-globe',    'Free IPv6 included',       'A dedicated IPv4 address plus a free IPv6 address or subnet. Add more IPv4 addresses when you order.', 'Network', ''],
          ['i-pulse',    'Up to 2 Gbps uplink',      'Port speeds from 50 Mbps to 2 Gbps, with unmetered traffic on RG-VPS6 and above.', 'Network', 'navy'],
          ['i-cpu',      '3.0 GHz cores & DDR4 RAM', 'vCPU cores clocked at 3.0 GHz with DDR4 memory and SSD storage for responsive apps and databases.', 'Performance', ''],
          ['i-pin',      'UK & France regions',      'Deploy in Derby, United Kingdom or Gravelines, France to stay close to your European users.', 'Performance', ''],
          ['i-support',  '24×7 ticket support',      'Our support team takes tickets around the clock, every day of the year.', 'Support', 'blue'],
      ];
      foreach ($features as [$icon, $h, $p, $tag, $tone]): ?>
        <article class="fcard<?= $tone !== '' ? ' fcard--' . e($tone) : '' ?>">
          <svg class="fcard__icon" aria-hidden="true"><use href="#<?= e($icon) ?>"/></svg>
          <h3><?= e($h) ?></h3>
          <p><?= e($p) ?></p>
          <span class="fcard__tag"><?= e($tag) ?></span>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. USE CASES -->
<section class="usecases" id="use-cases" aria-labelledby="uc-h">
  <div class="container">
    <h2 class="h2 center" id="uc-h">Real-World Use Cases of <span class="accent">VPS Hosting</span></h2>
    <p class="lead center lead--wide">A VPS gives you dedicated resources and full control without the cost of a dedicated server. Here is what you can run on a CloudMate VPS.</p>
    <div class="acc-grid" data-accordion>
      <?php
      $uses = [
          ['i-globe',     'Website hosting with a control panel', 'Host business websites, WordPress or WooCommerce stores on your own server. cPanel/WHM is available as an option if you prefer a control panel.'],
          ['i-code',      'Web applications & APIs',              'Run Laravel, Node.js, Django, Go or .NET apps and REST or GraphQL APIs on the exact runtime versions your code needs.'],
          ['i-layers',    'Development & staging environments',   'Give each project an isolated staging server that mirrors production, so you can test updates safely before going live.'],
          ['i-box',       'Docker & containerised apps',          'With root access you can install Docker, Docker Compose or Podman and run containerised services on a single VPS.'],
          ['i-branch',    'DevOps & CI/CD tooling',               'Self-host Git runners, build agents, monitoring dashboards or artifact registries close to your workloads.'],
          ['i-briefcase', 'ERP & CRM applications',               'Run open-source ERP and CRM platforms such as Odoo or ERPNext for your team on your own server.'],
          ['i-disk',      'Database servers',                     'Host MySQL, MariaDB, PostgreSQL, MongoDB or Redis on SSD storage, with memory sized to your dataset.'],
          ['i-flow',      'Automation workflows',                 'Self-host automation tools such as n8n, plus scheduled scripts and jobs that need to run around the clock.'],
          ['i-key',       'VPN & remote access',                  'Set up WireGuard or OpenVPN for secure remote access to your company\'s tools, from a dedicated IP address.'],
          ['i-monitor',   'Windows applications & RDP',           'Choose a Windows Server image to run Windows-only software and reach it over Remote Desktop.'],
      ];
      foreach ($uses as $k => [$icon, $h, $p]): ?>
        <div class="acc">
          <h3 class="acc__h">
            <button type="button" class="acc__btn" aria-expanded="false" aria-controls="uc-<?= $k ?>" id="uc-b-<?= $k ?>">
              <span class="acc__icon"><svg aria-hidden="true"><use href="#<?= e($icon) ?>"/></svg></span>
              <span class="acc__title"><?= e($h) ?></span>
              <svg class="acc__plus" aria-hidden="true"><use href="#i-plus"/></svg>
            </button>
          </h3>
          <div class="acc__panel" id="uc-<?= $k ?>" role="region" aria-labelledby="uc-b-<?= $k ?>" hidden><p><?= e($p) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. WHY CHOOSE -->
<section class="why" id="why-us" aria-labelledby="why-h">
  <div class="container">
    <p class="eyebrow center">YOUR SERVER. YOUR STACK. YOUR RULES.</p>
    <h2 class="h2 center" id="why-h">Why Choose CloudMate for <span class="accent">VPS Hosting?</span></h2>
    <p class="lead center">Straightforward VPS hosting built for performance, protection and complete control.</p>
    <div class="why__grid">
      <div class="why__list" data-accordion data-single>
        <?php
        $why = [
            ['Two European regions',          'Deploy in Derby, United Kingdom or Gravelines, France. You pick the region at checkout.'],
            ['DDoS protection included',      'Centralised DDoS protection is part of every plan, at no extra cost.'],
            ['Full control, Linux or Windows', 'Root or administrator access, with 16 operating system images to choose from.'],
            ['Room to grow',                  'Eight plans from 512 MB to 32 GB of RAM. Move up to a larger plan as your project grows.'],
        ];
        foreach ($why as $k => [$h, $p]): ?>
          <div class="acc acc--why<?= $k === 0 ? ' is-open' : '' ?>">
            <h3 class="acc__h">
              <button type="button" class="acc__btn" aria-expanded="<?= $k === 0 ? 'true' : 'false' ?>" aria-controls="why-<?= $k ?>" id="why-b-<?= $k ?>">
                <span class="acc__num"><?= sprintf('%02d', $k + 1) ?></span>
                <span class="acc__title"><?= e($h) ?></span>
                <svg class="acc__plus" aria-hidden="true"><use href="#i-plus"/></svg>
              </button>
            </h3>
            <div class="acc__panel" id="why-<?= $k ?>" role="region" aria-labelledby="why-b-<?= $k ?>"<?= $k === 0 ? '' : ' hidden' ?>><p><?= e($p) ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="why__media">
        <img src="images/infrastructure.webp" width="591" height="422" alt="Engineer managing a server rack" loading="lazy" decoding="async">
      </div>
    </div>
  </div>
</section>

<!-- 8. BUSINESS BENEFITS -->
<section class="benefits" aria-labelledby="ben-h">
  <div class="container">
    <h2 class="h2 center" id="ben-h">Why Businesses Choose <span class="accent">CloudMate</span> for VPS Hosting</h2>
    <p class="lead center">Clear pricing, a solid baseline of protection and real support, so you can focus on running your business.</p>
    <div class="bstack">
      <?php
      $benefits = [
          ['PRICING',     'i-tag',      'Transparent pricing',             'The monthly price in the table is the price in our billing portal. Taxes, where they apply, are shown before you pay, and the base plans have no setup fee.', ['No setup fee on any Regular VPS plan', 'Simple pricing in US dollars']],
          ['BILLING',     'i-calendar', 'Simple monthly billing',          'Every plan is billed month to month, so you can start small without committing to a long contract.', ['Billed monthly through the CloudMate client area', 'Add extra IPv4 addresses when you need them']],
          ['SECURITY',    'i-shield',   'Protection built in',             'Centralised DDoS protection comes with every plan, and full root access lets you harden the server to your own standards.', ['DDoS protection on every plan', 'Your own firewall rules and access policies']],
          ['RELIABILITY', 'i-pulse',    '99.95% network uptime guarantee', 'Your VPS runs on a fully redundant network backed by a 99.95% network uptime guarantee, which keeps your services reachable.', ['Fully redundant network', 'Live service status at status.cloudmate.in']],
          ['SUPPORT',     'i-support',  'Support and a risk-free start',   'Raise a ticket at any hour, any day. New customers can also claim a full refund within 7 days of their first order.', ['24×7 ticket support', '7-day full refund for new customers']],
      ];
      foreach ($benefits as $k => [$tag, $icon, $h, $p, $pts]): $n = sprintf('%02d', $k + 1); ?>
        <article class="bcard<?= $k === 3 ? ' bcard--dark' : '' ?>" style="--i: <?= $k ?>">
          <div class="bcard__copy">
            <p class="bcard__tag"><?= $n ?> · <?= e($tag) ?></p>
            <h3><?= e($h) ?></h3>
            <p><?= e($p) ?></p>
            <ul class="ticks ticks--sm">
              <?php foreach ($pts as $pt): ?><li><svg aria-hidden="true"><use href="#i-check"/></svg><?= e($pt) ?></li><?php endforeach; ?>
            </ul>
          </div>
          <div class="bcard__num" aria-hidden="true"><span><?= $n ?></span><svg><use href="#<?= e($icon) ?>"/></svg></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. STEPS -->
<section class="steps" aria-labelledby="steps-h">
  <div class="container">
    <h2 class="h2 center" id="steps-h">Live in <span class="accent">3 simple steps</span></h2>
    <ol class="steps__grid">
      <li><span class="steps__n" aria-hidden="true">1</span><h3>Pick a plan</h3><p>Choose a plan above, or <a href="#contact" data-scroll>tell us your needs</a> and we'll suggest one.</p></li>
      <li><span class="steps__n" aria-hidden="true">2</span><h3>Configure and check out</h3><p>Set your hostname, region (UK or France) and operating system, then pay in US dollars.</p></li>
      <li><span class="steps__n" aria-hidden="true">3</span><h3>Get your login</h3><p>Once your order is processed, your server access details arrive by email. Start building.</p></li>
    </ol>
    <div class="center"><a class="btn btn--primary" href="#plans" data-scroll>Start at <span class="price-swap" <?= $fromAttrs ?>><?= e($fromLabel) ?>/month</span> <svg aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
  </div>
</section>

<!-- 10. TESTIMONIALS — real reviews copied verbatim from trustpilot.com/review/cloudmate.in
     (snapshot 18 Dec 2026: TrustScore 4.1, 28 reviews). Each card links to the original review.
     Update $reviewSummary when the Trustpilot figures change. -->
<?php
$reviewSummary = ['score' => '4.1', 'count' => 28];
$reviews = [
    ['Anurag Sarin', 5, 'Reliable Cloud provider', "Fast, reliable cloud hosting with great price-to-performance ratio. Above all, ultra-low latency and zero unexpected outages.", 'Nov 2025', false, '6b032f6bef3435165e59b91b'],
    ['Ankit Kumar', 5, 'Rock-solid uptime', "Rock-solid uptime, lightning-fast speeds, and support that actually cares. Scalable plans make growth effortless—it’s hosting done right.", 'May 2025', false, '68260343c95e50b7cd97a157'],
    ['Master Coders', 5, 'Good VPS', "Good VPS, GOOD support", 'Jun 2025', true, '6960c473e9943abf7a213fb9'],
    ['Vimal Anand Anand digital', 5, 'Best Experience as a customer since 4…', "Best Experience as a customer since 4 year no problem in service and troubleshooting.\n10 Star", 'Apr 2024', true, '663b61fce9a75f18e95ca480'],
    ['Enaram LLC', 5, 'Senior confirmed expertise', "CloudMate help us dealing with high challenges on our servers, from hardware acquisition to high security management.\nThey are available anytime with reasonable prices !\nWarmly recommended !", 'Oct 2023', false, '653d01d4721ce49d4eb4c863'],
];
?>
<section class="reviews" id="reviews" aria-labelledby="rev-h">
  <div class="container">
    <h2 class="h2 center" id="rev-h">What Our <span class="accent">Clients</span> Say</h2>
    <p class="lead center">Real reviews from CloudMate customers on Trustpilot.</p>
    <a class="reviews__summary" href="https://www.trustpilot.com/review/cloudmate.in" target="_blank" rel="noopener">
      <span class="tp-stars" aria-hidden="true"><?php for ($s = 1; $s <= 5; $s++): ?><svg class="<?= $s <= 4 ? 'on' : 'half' ?>"><use href="#i-star"/></svg><?php endfor; ?></span>
      <span><strong>TrustScore <?= e($reviewSummary['score']) ?></strong> · <?= (int) $reviewSummary['count'] ?> reviews on Trustpilot</span>
      <svg class="arrow" aria-hidden="true"><use href="#i-arrow"/></svg>
    </a>

    <div class="rev-carousel" data-carousel>
      <div class="rev-track" tabindex="0" role="region" aria-label="Customer reviews (scroll for more)">
        <?php foreach ($reviews as $i => [$rname, $rating, $rtitle, $rtext, $rdate, $verified, $rid]): ?>
          <figure class="rev-card" aria-label="Review <?= $i + 1 ?> of <?= count($reviews) ?>">
            <div class="rev-card__top">
              <span class="tp-stars" role="img" aria-label="Rated <?= (int) $rating ?> out of 5"><?php for ($s = 1; $s <= 5; $s++): ?><svg class="<?= $s <= $rating ? 'on' : '' ?>" aria-hidden="true"><use href="#i-star"/></svg><?php endfor; ?></span>
              <svg class="rev-card__quote" aria-hidden="true" viewBox="0 0 32 32"><path d="M13 7H6a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h4v1a4 4 0 0 1-4 4H5v3h1a7 7 0 0 0 7-7V7zm16 0h-7a3 3 0 0 0-3 3v7a3 3 0 0 0 3 3h4v1a4 4 0 0 1-4 4h-1v3h1a7 7 0 0 0 7-7V7z" fill="currentColor"/></svg>
            </div>
            <blockquote class="rev-card__text"><p><?= nl2br(e($rtext), false) ?></p></blockquote>
            <div class="rev-card__divider" aria-hidden="true"></div>
            <figcaption class="rev-card__author">
              <span class="rev-card__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($rname, 0, 1))) ?></span>
              <span class="rev-card__meta">
                <strong><?= e($rname) ?></strong>
                <span><?= e($rtitle) ?></span>
                <a href="https://www.trustpilot.com/reviews/<?= e($rid) ?>" target="_blank" rel="noopener"><?= $verified ? 'Verified · ' : '' ?>Trustpilot · <?= e($rdate) ?><span class="sr-only"> (opens the original review)</span></a>
              </span>
            </figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
      <div class="rev-nav">
        <button type="button" class="rev-nav__btn" data-dir="-1" aria-label="Previous reviews"><svg aria-hidden="true"><use href="#i-arrow"/></svg></button>
        <div class="rev-dots" aria-hidden="true"><?php foreach ($reviews as $i => $_): ?><span<?= $i === 0 ? ' class="is-active"' : '' ?>></span><?php endforeach; ?></div>
        <button type="button" class="rev-nav__btn" data-dir="1" aria-label="Next reviews"><svg aria-hidden="true"><use href="#i-arrow"/></svg></button>
      </div>
    </div>
  </div>
</section>

<!-- 11. FAQ -->
<section class="faq" id="faq" aria-labelledby="faq-h">
  <div class="container">
    <p class="eyebrow center">FAQ</p>
    <h2 class="h2 center" id="faq-h">Questions <span class="accent">before you buy</span></h2>
    <p class="lead center">Everything you need to know before you deploy your first CloudMate VPS.</p>
    <?php
    $faqs = [
        ['Is the price in the table what I pay?', 'The table shows the monthly plan price in US dollars from our billing portal. Applicable taxes, such as GST for customers in India, are added at checkout. Optional extras you choose at checkout, such as additional IPv4 addresses, are added to your order total before you pay.'],
        ['How am I billed?', 'Regular VPS plans are billed monthly through the CloudMate client area at host.cloudmate.in. Prices are in US dollars (USD).'],
        ['Where are your servers?', 'You choose the region at checkout: Derby in the United Kingdom, or Gravelines in France.'],
        ['Which operating systems can I install?', 'At checkout you can pick AlmaLinux 8/9, Rocky Linux 8/9, Ubuntu 22.04/24.04, Debian 11/12, CentOS, Fedora, openSUSE, Scientific Linux, or Windows Server 2022/2025.'],
        ['Do I get full root access?', 'Yes. Regular VPS plans are self-managed and include full root (or administrator) access. You set your hostname and root password while configuring your order.'],
        ['What support is included?', 'Every plan includes 24×7 ticket support. Because the plans are self-managed, hands-on services such as server setup, migration or firewall configuration are available as paid options.'],
        ['How quickly will my server be ready?', 'Once your order and payment are processed, your server is set up and the access details are emailed to you. If you need a server by a specific time, contact our sales team before ordering.'],
        ['What if it is not right for me?', 'New customers can request a full refund within 7 days of their first order. Servers suspended for abuse or terms violations are not eligible. See the refund policy linked in the footer for details.'],
        ['Can I upgrade later?', 'Yes. You can move to a larger plan as your needs grow. Raise a support ticket and our team will help you upgrade.'],
        ['Can I add more IP addresses?', 'Yes. Each plan includes one dedicated IPv4 address and free IPv6. You can add more IPv4 addresses when you configure your order.'],
    ];
    $cols = array_chunk($faqs, (int) ceil(count($faqs) / 2), true);
    ?>
    <div class="faq__grid" data-accordion>
      <?php foreach ($cols as $col): ?>
        <div class="faq__col">
          <?php foreach ($col as $k => [$q, $a]): ?>
            <div class="acc acc--faq<?= $k === 0 ? ' is-open' : '' ?>">
              <h3 class="acc__h">
                <button type="button" class="acc__btn" aria-expanded="<?= $k === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $k ?>" id="faq-b-<?= $k ?>">
                  <span class="acc__title"><?= e($q) ?></span>
                  <svg class="acc__plus" aria-hidden="true"><use href="#i-plus"/></svg>
                </button>
              </h3>
              <div class="acc__panel" id="faq-<?= $k ?>" role="region" aria-labelledby="faq-b-<?= $k ?>"<?= $k === 0 ? '' : ' hidden' ?>><p><?= e($a) ?></p></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 12. CONTACT SALES -->
<section class="contact" id="contact" aria-labelledby="contact-h" tabindex="-1">
  <div class="container contact__grid">
    <div class="contact__intro">
      <p class="eyebrow">CONTACT SALES</p>
      <h2 class="contact__h" id="contact-h">Let's build something <span class="accent">reliable.</span></h2>
      <p class="lead">Tell us what you're planning to host. Our team can help you choose the right VPS configuration for your workload.</p>
      <img src="images/contact-sales.webp" width="720" height="520" alt="Illustration of an enquiry form next to a server rack" loading="lazy" decoding="async">
    </div>

    <div class="form-card">
      <p class="form-card__eyebrow"><span aria-hidden="true"></span>CONTACT SALES</p>
      <h3 class="form-card__h">Let's talk <span class="accent">hosting.</span></h3>
      <p class="form-card__sub">Share what you're building and our sales team will get back to you with a recommendation.</p>

      <form id="contact-form" action="contact.php" method="post" novalidate>
        <input type="hidden" name="csrf_token" value="">
        <input type="hidden" name="event_id" value="">
        <input type="hidden" name="tracking_consent" value="">
        <input type="hidden" name="fbp" value="">
        <input type="hidden" name="fbc" value="">
        <?php foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'fbclid'] as $u): ?>
          <input type="hidden" name="<?= e($u) ?>" value="">
        <?php endforeach; ?>

        <div class="field">
          <label for="f-name">Full Name <span class="req" aria-hidden="true">*</span></label>
          <div class="fbox"><input type="text" id="f-name" name="name" placeholder="e.g. Aditi Sharma" required maxlength="100" autocomplete="name" aria-describedby="e-name"></div>
          <p class="field__err" id="e-name"></p>
        </div>

        <div class="field">
          <label for="f-email">Email Address <span class="req" aria-hidden="true">*</span></label>
          <div class="fbox"><input type="email" id="f-email" name="email" placeholder="you@company.com" required maxlength="254" autocomplete="email" inputmode="email" aria-describedby="e-email"></div>
          <p class="field__err" id="e-email"></p>
        </div>

        <div class="field">
          <label for="f-service">Service <span class="req" aria-hidden="true">*</span></label>
          <div class="fbox fbox--select">
            <select id="f-service" name="service_type" required aria-describedby="e-service_type">
              <option value="" selected disabled>Select your service</option>
              <?php foreach (vo_services() as $key => $label): ?>
                <option value="<?= e($key) ?>"><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
            <svg class="fbox__chev" aria-hidden="true"><use href="#i-chev"/></svg>
          </div>
          <p class="field__err" id="e-service_type"></p>
        </div>

        <div class="field">
          <label for="f-message">Message <span class="req" aria-hidden="true">*</span></label>
          <div class="fbox fbox--area">
            <textarea id="f-message" name="message" rows="4" required minlength="50" maxlength="1000" placeholder="Workload type, expected traffic, current setup, timeline..." aria-describedby="e-message f-count"></textarea>
            <span class="field__count" id="f-count">0/1000 · min <b>50</b></span>
          </div>
          <p class="field__err" id="e-message"></p>
        </div>

        <div class="hp" aria-hidden="true">
          <label for="f-website">Website</label>
          <input type="text" id="f-website" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <!-- Consent is given by sending (notice below the button), as on the reference form. -->
        <input type="hidden" name="consent" value="1">

        <button type="submit" class="btn btn--primary btn--block btn--submit">
          <span class="btn__label">Send Message</span>
          <span class="btn__arrow" aria-hidden="true"><svg class="btn__icon"><use href="#i-arrow"/></svg></span>
          <span class="spinner" aria-hidden="true"></span>
        </button>
        <div class="form-status" role="status" aria-live="polite" tabindex="-1"></div>
        <p class="form-trust"><svg aria-hidden="true"><use href="#i-lock"/></svg>SSL encrypted <span aria-hidden="true">·</span> 24×7 ticket support <span aria-hidden="true">·</span> No spam, ever</p>
        <p class="form-legal">By sending, you agree that CloudMate may contact you about this enquiry. See our <a href="https://lhytechnologies.com/privacy-policy/" target="_blank" rel="noopener">Privacy Policy</a>.</p>
      </form>
    </div>
  </div>
</section>

</main>

<!-- 13. FOOTER -->
<?php
$footerCols = [
    'Products' => [
        ['VPS Servers', 'https://www.cloudmate.in/vps'],
        ['VPS India', 'https://www.cloudmate.in/vps-india'],
        ['Dedicated Servers', 'https://www.cloudmate.in/dedi-servers'],
        ['Shared Hosting', 'https://www.cloudmate.in/shared-hosting'],
        ['Reseller Hosting', 'https://www.cloudmate.in/reseller-hosting'],
        ['Server Colocation', 'https://www.cloudmate.in/colocation'],
        ['Domains', 'https://www.cloudmate.in/domains'],
    ],
    'Resources' => [
        ['Help Center', 'https://host.cloudmate.in/index.php/knowledgebase'],
        ['CloudMate Blog', 'https://www.cloudmate.in/blog/'],
        ['Community', 'https://community.lhytechnologies.com/'],
        ['Network Status', 'https://status.cloudmate.in'],
    ],
    'Company' => [
        ['About Us', 'https://www.cloudmate.in/about'],
        ['Data Center', 'https://www.cloudmate.in/data-center'],
        ['Careers', 'https://lhytechnologies.com/careers/'],
        ['Contact Us', 'https://www.cloudmate.in/contact'],
    ],
    'Policy' => [
        ['Terms of Use', 'https://lhytechnologies.com/terms-and-conditions/'],
        ['Privacy Policy', 'https://lhytechnologies.com/privacy-policy/'],
        ['Refund Policy', 'https://lhytechnologies.com/legal-refund-policy/'],
        ['Legal', 'https://lhytechnologies.com/legal-notice/'],
    ],
];
?>
<footer class="footer">
  <div class="container footer__main">
    <div class="footer__brand">
      <div class="footer__logo">
        <img src="images/favicon.png" alt="" width="40" height="40" loading="lazy" decoding="async">
        <p class="footer__logo-text">CloudMate</p>
      </div>
      <p class="footer__desc">VPS, dedicated servers, colocation and domains from CloudMate, a brand of LHY Technologies, backed by 24×7 ticket support.</p>
    </div>
    <?php foreach ($footerCols as $title => $links): ?>
    <div class="footer__col">
      <h2 class="footer__title"><?= e($title) ?></h2>
      <ul class="footer__links">
        <?php foreach ($links as [$label, $href]): ?>
        <li><a href="<?= e($href) ?>" target="_blank" rel="noopener"><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endforeach; ?>
    <div class="footer__col">
      <h2 class="footer__title">Contact Us</h2>
      <address class="footer__contact">
        <span><svg aria-hidden="true"><use href="#i-pin"/></svg>31-A Govindpuri-H, Swej Farm, Jaipur 302019, India</span>
        <a href="tel:+919461043473" data-contact-intent><svg aria-hidden="true"><use href="#i-support"/></svg>+91 94610 43473</a>
        <a href="mailto:support@cloudmate.in"><svg aria-hidden="true"><use href="#i-mail"/></svg>support@cloudmate.in</a>
      </address>
      <div class="footer__social">
        <a href="https://www.facebook.com/cloudmatesoftwares/" target="_blank" rel="noopener noreferrer" aria-label="CloudMate on Facebook"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v6h4v-6h3l.5-4h-3.5V8.8c0-.5.3-.8.5-.8z"/></svg></a>
        <a href="https://www.linkedin.com/company/cloudmate-softwares/" target="_blank" rel="noopener noreferrer" aria-label="CloudMate on LinkedIn"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 9h3.5v11H5zM6.7 3.5a2 2 0 110 4 2 2 0 010-4zM10.5 9H14v1.6c.5-.9 1.7-1.9 3.5-1.9 3.6 0 4 2.3 4 5.3V20H18v-5.2c0-1.3 0-2.9-1.8-2.9s-2.1 1.4-2.1 2.8V20h-3.6z"/></svg></a>
      </div>
    </div>
  </div>
  <div class="container footer__inner">
    <p>© <?= e(date('Y')) ?> LHY Technologies Pvt. Ltd. All rights reserved. CloudMate is a registered trademark of LHY Technologies.</p>
    <nav aria-label="Legal">
      <a href="https://lhytechnologies.com/privacy-policy/" target="_blank" rel="noopener">Privacy Policy</a>
      <a href="https://lhytechnologies.com/terms-and-conditions/" target="_blank" rel="noopener">Terms of Service</a>
      <a href="https://lhytechnologies.com/legal-refund-policy/" target="_blank" rel="noopener">Refund Policy</a>
      <?php if ($showCookie): ?><button type="button" class="footer__btn" data-cookie-settings>Cookie Settings</button><?php endif; ?>
    </nav>
  </div>
</footer>

<!-- Plan features modal -->
<div class="modal" id="plan-modal" hidden>
  <div class="modal__backdrop" data-close></div>
  <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="pm-title" tabindex="-1">
    <button type="button" class="modal__close" data-close aria-label="Close plan features"><svg aria-hidden="true"><use href="#i-x"/></svg></button>
    <p class="modal__eyebrow">PLAN FEATURES</p>
    <h2 class="modal__title" id="pm-title">Plan</h2>
    <p class="modal__price"></p>
    <dl class="modal__specs"></dl>
    <p class="modal__sub">INCLUDED WITH EVERY PLAN</p>
    <ul class="modal__list"></ul>
    <a class="btn btn--primary btn--block modal__cta" href="#plans">Get Now</a>
  </div>
</div>

<?php if ($showCookie): ?>
<div class="cookie" id="cookie-banner" role="region" aria-label="Cookie choices" hidden>
  <p class="cookie__h">Your cookie choices</p>
  <p>We use strictly necessary cookies to run this page. With your permission we also use the Meta Pixel to measure how our ads perform. <a href="https://lhytechnologies.com/privacy-policy/" target="_blank" rel="noopener">Privacy Policy</a></p>
  <div class="cookie__btns">
    <button type="button" class="btn btn--ghost btn--sm" data-consent="denied">Reject</button>
    <button type="button" class="btn btn--primary btn--sm" data-consent="granted">Accept</button>
  </div>
</div>
<?php endif; ?>
</body>
</html>
