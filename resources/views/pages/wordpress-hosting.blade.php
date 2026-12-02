@extends('layouts.app')

@section('title', 'WordPress & WooCommerce Hosting in India | CloudMate')
@section('meta_description', 'WordPress and WooCommerce hosting in India with NVMe SSD storage, LiteSpeed caching, free SSL, daily backups, free migration and expert support.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/wordpress-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ \App\Support\Asset::url('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    // Hero animation: an animated SVG (built-in SVG animation, plays inside a plain <img>).
    // If the file is missing the hero shows its image from config/pages.php as before.
    $heroAnimation = 'assets/images/wordpress-hero-animation.svg';
    $hasHeroAnimation = is_file(public_path($heroAnimation));
@endphp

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

        {{-- ── Hero ── --}}
        <section class="cmwp-hero">
            <div class="cmwp-container cmwp-hero-grid">
                <div class="cmwp-hero-copy">
                    <span class="cmwp-eyebrow">Managed WordPress Hosting for Indian Businesses</span>

                    <h1>Your business deserves a <span>faster WordPress website.</span></h1>

                    <p>
                        Launch, grow and scale your business or online store with CloudMate's
                        managed WordPress hosting — built for speed, security and reliability in India.
                    </p>

                    <div class="cmwp-hero-buttons">
                        <a href="#cmwp-plans" class="cmwp-btn cmwp-btn-primary">
                            Start with WordPress Hosting <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('contact') }}"
                            class="cmwp-btn cmwp-btn-outline">
                            <i class="fa-solid fa-headset"></i> Talk to an Expert
                        </a>
                    </div>

                    <div class="cmwp-assurances">
                        <span><i class="fa-solid fa-check"></i> 24/7 Support</span>
                        <span><i class="fa-solid fa-check"></i> Simple Setup</span>
                        <span><i class="fa-solid fa-check"></i> India-based Support</span>
                    </div>
                </div>

                @if ($hasHeroAnimation)
                    <div class="cmwp-hero-visual">
                        <img src="{{ \App\Support\Asset::url($heroAnimation) }}" class="cmwp-hero-animation" width="1000" height="566"
                             alt="Animated illustration of a website being built" fetchpriority="high" decoding="async">
                    </div>
                @else
                    <div class="cmwp-hero-visual">{!! $slot('hero', 'cmwp-media-hero', true) !!}</div>
                @endif
            </div>
        </section>

        {{-- At a glance (redesign, components/stat-strip.blade.php) --}}
        @include('components.stat-strip')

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
                                <a href="#cmwp-plans" class="cmwp-usecase-link">{{ $case['cta'] }} {!! $icon('arrow') !!}</a>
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

                <div class="cmwp-pricing-grid">
                    @foreach ($plans as $plan)
                        @php
                            $style = $planStyle[$plan['name']] ?? $planStyle['Starter'];
                            $yearlyRate = $toInt($plan['price']);
                            $yearlyTotal = $toInt($plan['yearly']);
                            $monthlyRate = $plan['monthly_price'] ?? (ceil($yearlyRate * 1.2 / 10) * 10 - 1);
                        @endphp

                        <article
                            class="cmwp-plan cmwp-plan-{{ $style['type'] }} {{ $plan['popular'] ? 'cmwp-plan-popular' : '' }} cm-scene-card"
                            data-plan-card="{{ $loop->index }}" data-monthly="{{ $monthlyRate }}" data-yearly="{{ $yearlyRate }}"
                            data-yearly-total="{{ $yearlyTotal }}">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::plan(null, $plan['name']), 'place' => 'top'])

                            <div class="cmwp-plan-ribbon {{ $style['ribbon'] === '' ? 'cmwp-ribbon-empty' : '' }}">
                                {{ $style['ribbon'] }}</div>

                            <div class="cmwp-plan-body">
                                <div class="cmwp-plan-header">
                                    <div class="cmwp-plan-title">
                                        <span class="cmwp-plan-icon"><i class="fa-solid {{ $plan['icon'] }}"
                                                aria-hidden="true"></i></span>
                                        <h3>{{ $plan['name'] }}</h3>
                                    </div>
                                    <p>{{ $plan['description'] }}</p>
                                </div>

                                <div class="cmwp-plan-price">
                                    <strong class="cmwp-price-value" data-plan-price>₹{{ number_format($yearlyRate) }}</strong>
                                    <span>/month</span>
                                </div>

                                <div class="cmwp-plan-billing">
                                    <span class="cmwp-billing-badge is-yearly" data-plan-billing>Billed ₹{{ number_format($yearlyTotal) }}
                                        yearly</span>
                                </div>

                                {{-- No WordPress hosting products in the client area yet: add the order link here. --}}
                                <a href="#" class="cmwp-plan-cta">
                                    Choose {{ $plan['name'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>

                                <div class="cmwp-plan-divider"></div>

                                <div class="cmwp-plan-feature-content">
                                    <h4>Top Features</h4>
                                    <ul class="cmwp-plan-features">
                                        @foreach ($plan['features'] as $feature)
                                            <li>
                                                <span class="cmwp-feature-check"><i class="fa-solid fa-check"
                                                        aria-hidden="true"></i></span>
                                                <span>{{ $feature }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </article>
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
                                {!! $slot($card['image'], 'cmwp-bento-media') !!}</div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── Plan comparison ── --}}
        <section class="cmwp-section cmwp-comparison-section" id="cmwp-compare" aria-labelledby="cmwp-comparison-title">
            <div class="cmwp-container">
                <div class="cmwp-comparison-heading">
                    <span class="cmwp-compare-eyebrow">Compare Plans</span>
                    <h2 id="cmwp-comparison-title">Find the right WordPress hosting plan.</h2>
                    <p>
                        Scalable, secure, and high-performance WordPress hosting for everyone —
                        from personal websites to growing businesses and online stores.
                    </p>
                </div>

                <div class="cmwp-compare-scroll" role="region" aria-label="Compare WordPress hosting plans" tabindex="0">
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
                                    <div class="cmwp-compare-feature-label">{!! $icon('tag') !!} <span>Starting Price</span>
                                    </div>
                                </th>
                                @foreach ($plans as $plan)
                                    <td class="{{ $plan['popular'] ? 'cmwp-compare-recommended' : '' }}">
                                        <div class="cmwp-compare-price"><strong>₹{{ $plan['price'] }}</strong><span>/mo</span>
                                        </div>
                                        <small class="cmwp-compare-billing">Billed yearly</small>
                                    </td>
                                @endforeach
                            </tr>

                            @foreach ($comparison as [$feature, $featureIcon, $values])
                                <tr class="cmwp-compare-feature-row">
                                    <th scope="row">
                                        <div class="cmwp-compare-feature-label">{!! $icon($featureIcon) !!}
                                            <span>{{ $feature }}</span></div>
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

                <div class="cmwp-compare-scroll-hint">{!! $icon('migration') !!} Swipe horizontally to compare all plans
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
                        <p>Fast, secure and managed WordPress hosting — built for Indian businesses, online stores and
                            agencies.</p>
                    </div>
                    <a href="#cmwp-plans" class="cmwp-btn cmwp-btn-white">Start Your WordPress Hosting <i
                            class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection