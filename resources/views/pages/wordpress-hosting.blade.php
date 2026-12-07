@extends('layouts.app')

{{--
| PAGE: WordPress & WooCommerce Hosting
| URL: /wordpress-hosting (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
| Plans and prices ..... config/cloudmate.php "plans.wordpress"
| Section text ......... config/pages.php "wordpress" (plan_style = ribbons, bento cards, comparison, images)
| Hero ................. markup below (styles: section 3b in wordpress-hosting.css)
|
| Shared sections used here:
| Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
| FAQ section .......... components/faq.blade.php, questions in config/faq.php
| Plan cards ........... components/plan-card.blade.php (styles: assets/css/plan-card.css)
| Google price data .... components/schema-offers.blade.php (structured data, not visible)
|
| Styles: public/assets/css/wordpress-hosting.css (+ tokens.css and styles.css on every page)
| Theme: accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
| Script: public/assets/js/pricing.js (Monthly / Yearly toggle)
--}}

@section('title', 'WordPress & WooCommerce Hosting in India | CloudMate')
@section('meta_description', 'WordPress and WooCommerce hosting in India with NVMe SSD storage, LiteSpeed caching, free SSL, daily backups, free migration and expert support.')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Fraunces:ital,opsz,wght@1,9..144,300&display=swap">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/wordpress-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ \App\Support\Asset::url('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    // ── Page data ────────────────────────────────────────────────────────────────
    // Prices live in config/cloudmate.php, images and copy in config/pages.php ('wordpress').
    // The markup below only loops over them.
    $images = config('pages.wordpress.images');

    // Renders one image slot: the <img> (hero loads first, the rest lazily) or a placeholder if the file is missing.
    $slot = function (string $key, string $class = '', bool $priority = false) use ($images): string {
        $image = $images[$key];
        $path = 'assets/images/' . $image['file'];

        if (!file_exists(public_path($path))) {
            return '<div class="cmwp-media cmwp-media-empty ' . e($class) . '" role="img" aria-label="' . e($image['alt']) . '">'
                . '<span>Add image<code>' . e($path) . '</code></span></div>';
        }

        return '<div class="cmwp-media ' . e($class) . '">'
            . '<img src="' . e(asset('assets/images/' . rawurlencode($image['file']))) . '" alt="' . e($image['alt']) . '"'
            . ' width="' . $image['w'] . '" height="' . $image['h'] . '"'
            . ($priority ? ' fetchpriority="high"' : ' loading="lazy"') . ' decoding="async"></div>';
    };

    // Example pricing/specifications: verify against actual CloudMate plans before publishing.
    // 'price' = per-month price billed yearly, 'yearly' = yearly total.
    // Add 'monthly_price' to a plan to override the estimated month-to-month price.
    $plans = config('cloudmate.plans.wordpress');

    $planStyle = config('pages.wordpress.plan_style');

    $toInt = fn($amount): int => (int) str_replace(',', '', (string) $amount);

    $useCases = config('pages.wordpress.use_cases');
    $bentoCards = config('pages.wordpress.bento_cards');
    $comparison = config('pages.wordpress.comparison');

    // SVG icon paths (24×24 grid), drawn once in the sprite below and reused with <use>.
    $svgIcons = [
        'layers' => '<path d="m12 3 10 5-10 5L2 8l10-5Z"/><path d="m2 12 10 5 10-5"/><path d="m2 16 10 5 10-5"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3"/><path d="M3 13h18M10 13v2h4v-2"/>',
        'cart' => '<path d="M2 3h3l3 13h11l3-10H6"/><circle cx="9" cy="21" r="1"/><circle cx="18" cy="21" r="1"/>',
        'server' => '<rect x="3" y="2" width="18" height="6" rx="2"/><rect x="3" y="9" width="18" height="6" rx="2"/><rect x="3" y="16" width="18" height="6" rx="2"/><path d="M7 5h.01M7 12h.01M7 19h.01"/><path d="M11 5h6M11 12h6M11 19h6"/>',
        'infinity' => '<path d="M6.5 7C2 7 2 17 6.5 17C11 17 13 7 17.5 7C22 7 22 17 17.5 17C13 17 11 7 6.5 7Z"/>',
        'migration' => '<path d="M3 7h17l-4-4"/><path d="m20 7-4 4"/><path d="M21 17H4l4-4"/><path d="m4 17 4 4"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 2v6M17 2v6M3 11h18"/>',
        'headset' => '<path d="M3 14v-3a9 9 0 0 1 18 0v3"/><rect x="2" y="12" width="5" height="7" rx="2"/><rect x="17" y="12" width="5" height="7" rx="2"/><path d="M19 19c0 3-4 3-7 3"/>',
        'tag' => '<path d="M20 3h-8L2 13l9 9 10-10V4a1 1 0 0 0-1-1Z"/><circle cx="16" cy="8" r="1.5"/>',
        'bolt' => '<path d="m13 2-10 12h8l-1 8 11-13h-9l1-7Z"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'minus' => '<path d="M6 12h12"/>',
        'arrow' => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
        'wordpress' => '<circle cx="12" cy="12" r="10"/><path d="M4.5 7h5M12 7h5"/><path d="m6 7 4 12 4-12"/><path d="m13 9 3 10 4-12"/>',
    ];

    $icon = fn(string $name): string => '<svg class="cmwp-icon" aria-hidden="true" focusable="false"><use href="#cmwp-i-' . e($name) . '"/></svg>';
@endphp

{{-- Search engines: price range of the plans shown on this page. --}}
@push('seo')
    @include('components.schema-offers', ['name' => 'WordPress Hosting', 'prices' => array_map($toInt, array_column($plans, 'price'))])
@endpush

@section('content')
    <div class="cmwp">{{-- not <main>: the layout already wraps every page in <main> --}}

                {{-- Icon sprite --}}
                <svg class="cmwp-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                    @foreach ($svgIcons as $name => $paths)
                        <symbol id="cmwp-i-{{ $name }}" viewBox="0 0 24 24">{!! $paths !!}</symbol>
                    @endforeach
                </svg>

                {{-- ── Hero (blue band, split heading, browser mockup with floating editor panels) ──
                     Everything sits on one canvas measured in --u units (1 unit = 1/1019 of the width),
                     so the whole composition scales with the screen like the reference design. --}}
                <section class="cmwpx-hero" aria-labelledby="cmwpx-title">
                    <div class="cmwpx-canvas">
                        <h1 class="cmwpx-title" id="cmwpx-title">
                            Building your<br> own <em>website</em> just<br> got easier
                        </h1>

                        <div class="cmwpx-intro">
                            <p>Building A Professional Website Can Help Grow Your Business By Increasing Your Visibility, Establishing Credibility.</p>
                            <div class="cmwpx-buttons">
                                <a href="#cmwp-plans" class="cmwpx-btn cmwpx-btn-lime">
                                    Start Building <i class="fa-solid fa-arrow-right"></i>
                                </a>
                                <a href="#cmwp-compare" class="cmwpx-btn cmwpx-btn-line">See Pricing</a>
                            </div>
                        </div>

                        {{-- Browser window: its bottom is cut off by the edge of the band --}}
                        <div class="cmwpx-window" aria-hidden="true">
                            <div class="cmwpx-site-nav">
                                <strong>Wox</strong>
                                <span class="cmwpx-site-links">
                                    <span>Features</span><span>Pricing</span>
                                    <span>Company <i class="fa-solid fa-chevron-down"></i></span>
                                    <span>Resources <i class="fa-solid fa-chevron-down"></i></span>
                                </span>
                                <span class="cmwpx-site-login">Login</span>
                                <span class="cmwpx-site-cta">Get Started</span>
                            </div>

                            <div class="cmwpx-select">
                                <b class="tl"></b><b class="tr"></b><b class="bl"></b><b class="br"></b>
                                <p>Build stunning<br>websites with ease</p>
                            </div>
                            <svg class="cmwpx-cursor" viewBox="0 0 24 24"><path d="M5 2.5v17l4.6-4.4 3 6.4 3-1.4-3-6.3H19z"/></svg>

                            <p class="cmwpx-site-sub">From sleek business sites to busy online stores, Wox has everything you need to bring your vision to life.</p>
                            <span class="cmwpx-site-btn">request a demo</span>

                            {{-- Preview cards of the mock site, faded towards the bottom edge --}}
                            <div class="cmwpx-site-cards">
                                <div class="cmwpx-card"><i class="cmwpx-card-img a"></i><b></b><span></span><span class="short"></span></div>
                                <div class="cmwpx-card"><i class="cmwpx-card-img b"></i><b></b><span></span><span class="short"></span></div>
                                <div class="cmwpx-card"><i class="cmwpx-card-img c"></i><b></b><span></span><span class="short"></span></div>
                                <div class="cmwpx-card"><i class="cmwpx-card-img d"></i><b></b><span></span><span class="short"></span></div>
                            </div>
                        </div>

                        <form class="cmwpx-domain" action="{{ rtrim(config('cloudmate.client_area_url'), '/') }}/domainchecker.php" method="get">
                            <label class="cmwpx-sr" for="cmwpx-domain-input">Find your domain</label>
                            <input type="text" id="cmwpx-domain-input" name="domain" placeholder="Find your domain..." autocomplete="off" spellcheck="false">
                            <span class="cmwpx-tld">.com <i class="fa-solid fa-chevron-down"></i></span>
                            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                        </form>

                        <div class="cmwpx-url" aria-hidden="true"><i class="fa-solid fa-lock"></i> https://www.yourbusiness.in</div>

                        {{-- Floating editor panels --}}
                        <div class="cmwpx-panel cmwpx-typo" aria-hidden="true">
                            <p class="cmwpx-panel-title">Typography</p>
                            <p class="cmwpx-label">Font</p>
                            <div class="cmwpx-field is-focus">Outfit <i class="fa-solid fa-chevron-down"></i></div>
                            <div class="cmwpx-pair">
                                <div><p class="cmwpx-label">Weight</p><div class="cmwpx-field">Medium <i class="fa-solid fa-chevron-down"></i></div></div>
                                <div><p class="cmwpx-label">Size</p><div class="cmwpx-field">48 <i class="fa-solid fa-chevron-down"></i></div></div>
                            </div>
                            <div class="cmwpx-pair">
                                <div><p class="cmwpx-label">Line height</p><div class="cmwpx-field">1.2 <i class="fa-solid fa-chevron-down"></i></div></div>
                                <div><p class="cmwpx-label">Spacing</p><div class="cmwpx-field">0 <i class="fa-solid fa-chevron-down"></i></div></div>
                            </div>
                        </div>

                        <div class="cmwpx-panel cmwpx-fill" aria-hidden="true">
                            <p class="cmwpx-label">Fill</p>
                            <div class="cmwpx-field"><span><i class="cmwpx-swatch"></i>#D8EF3C</span></div>
                        </div>

                        <div class="cmwpx-aa" aria-hidden="true">
                            <span>Aa</span>
                            <span class="cmwpx-aa-big"><b class="tl"></b><b class="tr"></b><b class="bl"></b><b class="br"></b>Aa</span>
                        </div>

                        <div class="cmwpx-panel cmwpx-size" aria-hidden="true">
                            <p class="cmwpx-panel-title">Size <i class="fa-solid fa-plus"></i></p>
                            <div class="cmwpx-kv"><span>Width</span><div class="cmwpx-field">Auto</div><div class="cmwpx-field">Fit <i class="fa-solid fa-chevron-down"></i></div></div>
                            <div class="cmwpx-kv"><span>Height</span><div class="cmwpx-field">Auto</div><div class="cmwpx-field">Fit <i class="fa-solid fa-chevron-down"></i></div></div>
                            <div class="cmwpx-kv"><span>Grow</span>
                                <div class="cmwpx-seg"><i class="on fa-solid fa-left-right"></i><i class="fa-solid fa-up-down"></i><i class="fa-solid fa-xmark"></i></div>
                            </div>
                            <div class="cmwpx-kv"><span>Max Width</span><div class="cmwpx-field">100%</div><div class="cmwpx-field">Rel <i class="fa-solid fa-chevron-down"></i></div></div>
                            <div class="cmwpx-kv"><span></span><div class="cmwpx-field cmwpx-add"><span><i class="fa-solid fa-arrows-left-right-to-line"></i> Add...</span></div></div>
                        </div>

                        <div class="cmwpx-badge" aria-hidden="true"><span>Free<br>Migration</span></div>
                    </div>
                </section>

                {{-- ── Business & WooCommerce use cases ── --}}
                <section class="cmwp-section cmwp-business-section" aria-labelledby="cmwp-business-heading">
                    <div class="cmwp-container">
                        <div class="cmwp-business-heading">
                            <span class="cmwp-business-eyebrow">Built for your business</span>
                            <h2 id="cmwp-business-heading">Your business. Your website. <span>Your growth.</span></h2>
                            <p>
                                Powerful WordPress hosting for professional websites and ambitious online stores.
                                Everything you need to build, launch and grow.
                            </p>
                        </div>

                        <div class="cmwp-usecase-grid">
                            @foreach ($useCases as $case)
                                <article class="cmwp-usecase cmwp-usecase-{{ $case['slug'] }} cm-scene-card">
                                    @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $case['label'] . ' ' . $case['title'], 'website'), 'place' => 'top'])
                                    <div class="cmwp-usecase-copy">
                                        <div class="cmwp-usecase-label">
                                            <span class="cmwp-usecase-icon">{!! $icon($case['icon']) !!}</span>
                                            <span>{{ $case['label'] }}</span>
                                        </div>
                                        <h3>{{ $case['title'] }}</h3>
                                        <p>{{ $case['text'] }}</p>
                                        <a href="#cmwp-plans" class="cmwp-usecase-link">{{ $case['cta'] }}
                                            {!! $icon('arrow') !!}</a>
                                    </div>

                                    <div class="cmwp-usecase-visual">{!! $slot($case['image'], 'cmwp-media-usecase') !!}</div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- ── Pricing ── --}}
                <section class="cmwp-section cmwp-pricing-section" id="cmwp-plans" data-pricing data-default="yearly"
                    data-format="inr-whole">
                    <div class="cmwp-container">
                        <div class="cmwp-heading">
                            <h2>Choose the right WordPress hosting plan.</h2>
                            <p>
                                Flexible plans for businesses, online stores and growing agencies —
                                with managed WordPress, high performance and expert support.
                            </p>
                        </div>

                        <div class="cmwp-billing-wrapper">
                            <div class="cmwp-billing-toggle" role="group" aria-label="Billing period">
                                <button type="button" class="cmwp-billing-option" data-billing-option="monthly"
                                    aria-pressed="false">Monthly</button>
                                <button type="button" class="cmwp-billing-option is-active" data-billing-option="yearly"
                                    aria-pressed="true">Yearly</button>
                                <span class="cmwp-saving-badge">Save with yearly billing</span>
                            </div>
                        </div>

                        <div class="cm-plan-grid" style="--plan-cols: {{ min(count($plans), 4) }}">
                            @foreach ($plans as $plan)
                                @php
                                    $style = $planStyle[$plan['name']] ?? $planStyle['Starter'];
                                    $yearlyRate = $toInt($plan['price']);
                                    $yearlyTotal = $toInt($plan['yearly']);
                                    $monthlyRate = $plan['monthly_price'] ?? (ceil($yearlyRate * 1.2 / 10) * 10 - 1);
                                @endphp

                                {{-- No WordPress hosting products in the client area yet: add the order links here. --}}
                                @include('components.plan-card', [
                                    'key' => $loop->index,
                                    'name' => $plan['name'],
                                    'description' => $plan['description'],
                                    'icon' => 'fa-solid ' . $plan['icon'],
                                    'ribbon' => $style['ribbon'],
                                    'popular' => $plan['popular'],
                                    'tone' => [null, null, 'purple', 'green'][$loop->index] ?? null,
                                    'price' => '₹' . number_format($yearlyRate),
                                    'billing' => 'Billed ₹' . number_format($yearlyTotal) . ' yearly',
                                    'billingYearly' => true,
                                    'monthly' => $monthlyRate,
                                    'yearly' => $yearlyRate,
                                    'yearlyTotal' => $yearlyTotal,
                                    'url' => '#',
                                    'cta' => 'Choose ' . $plan['name'],
                                    'groups' => ['Top Features' => $plan['features']],
                                ])
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- ── WooCommerce showcase ── --}}
                <section class="cmwp-section cmwp-woo-section">
                    <div class="cmwp-container">
                        <div class="cmwp-woocommerce-banner">
                            <div class="cmwp-woocommerce-copy">
                                <div class="cmwp-woo-label">
                                    <span class="cmwp-woo-brand">WOO</span>
                                    <span>WooCommerce Hosting</span>
                                </div>

                                <h2>From first product to your next <span>thousand orders.</span></h2>

                                <p>
                                    A hosting platform built for WooCommerce — so you can launch, run and grow
                                    your online store with speed, security and confidence.
                                </p>

                                <ul class="cmwp-check-list">
                                    <li>Optimized for WooCommerce</li>
                                    <li>Handle traffic spikes with ease</li>
                                    <li>Secure payments and customer data</li>
                                    <li>A stable, scalable platform for growing Indian brands</li>
                                </ul>

                                <a href="#cmwp-plans" class="cmwp-woo-cta">Explore WooCommerce Hosting <i
                                        class="fa-solid fa-arrow-right"></i></a>
                            </div>

                            <div class="cmwp-woo-visual">{!! $slot('analytics', 'cmwp-media-analytics') !!}</div>
                        </div>
                    </div>
                </section>

                {{-- ── Why CloudMate: bento grid ── --}}
                <section class="cmwp-section cmwp-bento-section" aria-labelledby="cmwp-bento-heading">
                    <div class="cmwp-container">
                        <div class="cmwp-bento-heading">
                            <span class="cmwp-bento-eyebrow"><i class="fa-brands fa-wordpress"></i> Why CloudMate WordPress
                                Hosting</span>
                            <h2 id="cmwp-bento-heading">Performance, security and scale — built for serious growth.</h2>
                            <p>
                                High-speed WordPress and WooCommerce hosting with enterprise-grade security,
                                rock-solid reliability, and expert support to help your business grow.
                            </p>
                        </div>

                        <div class="cmwp-bento-grid">
                            @foreach ($bentoCards as $card)
                                <article class="cmwp-bento-card cmwp-bento-{{ $card['slug'] }} cm-scene-card">
                                    @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $card['label'] . ' ' . $card['title'], 'install'), 'place' => 'top'])
                                    <div class="cmwp-bento-content">
                                        <span class="cmwp-bento-number">{{ $card['label'] }}</span>
                                        <h3>{!! $card['title'] !!}</h3>
                                        <p>{{ $card['text'] }}</p>

                                        <ul class="cmwp-bento-list">
                                            @foreach ($card['points'] as $point)
                                                <li><i class="fa-solid fa-check"></i> {{ $point }}</li>
                                            @endforeach
                                        </ul>

                                        <a href="{{ $card['href'] }}" class="cmwp-bento-btn">{{ $card['cta'] }} <i
                                                class="fa-solid fa-arrow-right"></i></a>
                                    </div>

                                    <div class="cmwp-bento-art cmwp-bento-art-{{ $card['slug'] }}">
                                        {!! $slot($card['image'], 'cmwp-bento-media') !!}
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>

                {{-- ── Plan comparison ── --}}
                <section class="cmwp-section cmwp-comparison-section" id="cmwp-compare"
                    aria-labelledby="cmwp-comparison-title">
                    <div class="cmwp-container">
                        <div class="cmwp-comparison-heading">
                            <span class="cmwp-compare-eyebrow">Compare Plans</span>
                            <h2 id="cmwp-comparison-title">Find the right WordPress hosting plan.</h2>
                            <p>
                                Scalable, secure, and high-performance WordPress hosting for everyone —
                                from personal websites to growing businesses and online stores.
                            </p>
                        </div>

                        <div class="cmwp-compare-scroll" role="region" aria-label="Compare WordPress hosting plans"
                            tabindex="0">
                            <table class="cmwp-compare-table">
                                <colgroup>
                                    <col class="cmwp-compare-feature-column">
                                    @foreach ($plans as $plan)
                                        <col class="cmwp-compare-plan-column">
                                    @endforeach
                                </colgroup>

                                <thead>
                                    <tr>
                                        <th scope="col" class="cmwp-compare-feature-heading">
                                            <div class="cmwp-compare-intro">
                                                <h3>WordPress Hosting Plans</h3>
                                                <p>Compare features and pick the plan that fits your goals.</p>
                                            </div>
                                        </th>

                                        @foreach ($plans as $plan)
                                            <th scope="col"
                                                class="cmwp-compare-plan-heading {{ $plan['popular'] ? 'cmwp-compare-recommended' : '' }}">
                                                <div class="cmwp-compare-badge-space">
                                                    @if ($plan['popular'])
                                                        <span class="cmwp-compare-badge">Recommended</span>
                                                    @endif
                                                </div>
                                                <strong class="cmwp-compare-plan-name">{{ $plan['name'] }}</strong>
                                                <small>{{ ($planStyle[$plan['name']] ?? $planStyle['Starter'])['tagline'] }}</small>
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr class="cmwp-compare-price-row">
                                        <th scope="row">
                                            <div class="cmwp-compare-feature-label">{!! $icon('tag') !!} <span>Starting
                                                    Price</span>
                                            </div>
                                        </th>
                                        @foreach ($plans as $plan)
                                            <td class="{{ $plan['popular'] ? 'cmwp-compare-recommended' : '' }}">
                                                <div class="cmwp-compare-price">
                                                    <strong>₹{{ $plan['price'] }}</strong><span>/mo</span>
                                                </div>
                                                <small class="cmwp-compare-billing">Billed yearly</small>
                                            </td>
                                        @endforeach
                                    </tr>

                                    @foreach ($comparison as [$feature, $featureIcon, $values])
                                        <tr class="cmwp-compare-feature-row">
                                            <th scope="row">
                                                <div class="cmwp-compare-feature-label">{!! $icon($featureIcon) !!}
                                                    <span>{{ $feature }}</span>
                                                </div>
                                            </th>
                                            @foreach ($values as $index => $value)
                                                <td class="{{ $plans[$index]['popular'] ? 'cmwp-compare-recommended' : '' }}">
                                                    @if ($value === true)
                                                        <span class="cmwp-compare-status cmwp-compare-yes" role="img"
                                                            aria-label="Included">{!! $icon('check') !!}</span>
                                                    @elseif ($value === false)
                                                        <span class="cmwp-compare-status cmwp-compare-no" role="img"
                                                            aria-label="Not included">{!! $icon('minus') !!}</span>
                                                    @else
                                                        <span class="cmwp-compare-value">{{ $value }}</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th scope="row">
                                            <div class="cmwp-compare-feature-label">{!! $icon('bolt') !!} <span>Ready to get
                                                    started?</span></div>
                                        </th>
                                        @foreach ($plans as $plan)
                                            <td class="{{ $plan['popular'] ? 'cmwp-compare-recommended' : '' }}">
                                                <a href="#"
                                                    class="cmwp-compare-btn {{ $plan['popular'] ? 'cmwp-compare-btn-primary' : '' }}">
                                                    Choose {{ $plan['name'] }} {!! $icon('arrow') !!}
                                                </a>
                                            </td>
                                        @endforeach
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="cmwp-compare-scroll-hint">{!! $icon('migration') !!} Swipe horizontally to compare all
                            plans
                        </div>
                        <p class="cmwp-compare-note">Prices shown are monthly equivalents when billed annually.</p>
                    </div>
                </section>

                {{-- ── FAQ (shared CloudMate component) ── --}}
                <section class="cmwp-section cmwp-bottom-section">
                    <div class="cmwp-container">@include('components.faq')</div>
                </section>

                {{-- ── Final call to action ── --}}
                <section class="cmwp-final-section">
                    <div class="cmwp-container">
                        <div class="cmwp-final-cta">
                            <div>
                                <h2>Bring your business online with CloudMate.</h2>
                                <p>Fast, secure and managed WordPress hosting — built for Indian businesses, online stores
                                    and
                                    agencies.</p>
                            </div>
                            <a href="#cmwp-plans" class="cmwp-btn cmwp-btn-white">Start Your WordPress Hosting <i
                                    class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </section>

    </div>
@endsection