@extends('layouts.app')

{{--
| PAGE: Shared Hosting
| URL: /shared-hosting (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
| Plans and prices ..... config/cloudmate.php "plans.shared"; checkout links "shared_hosting_checkout_urls"
| Section text ......... config/pages.php "shared" (ribbons, features, comparison rows, value strip)
| Plan finder .......... components/sig-site-fit.blade.php
| Hero price ........... components/hero-price.blade.php
|
| Shared sections used here:
| Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
| FAQ section .......... components/faq.blade.php, questions in config/faq.php
| Plan cards ........... components/plan-card.blade.php (styles: assets/css/plan-card.css)
| Google price data .... components/schema-offers.blade.php (structured data, not visible)
| Number strip ......... components/stat-strip.blade.php (works out its numbers from config)
|
| Styles: public/assets/css/shared-hosting.css (+ tokens.css and styles.css on every page)
| Theme: accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
| Script: public/assets/js/pricing.js (Monthly / Yearly toggle)
--}}

@section('title', 'Shared Hosting in India | LiteSpeed & cPanel | CloudMate')
@section('meta_description', 'Fast, secure shared hosting in India with LiteSpeed, cPanel, free SSL, DDoS protection and 24/7 expert support. Compare plans for one website or many.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/shared-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ \App\Support\Asset::url('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    $plans = config('cloudmate.plans.shared');

    // Page copy lives in config/pages.php ('shared').
    $heroHighlights = config('pages.shared.hero_highlights');
    $valueStrip = config('pages.shared.value_strip');
    $benefits = config('pages.shared.benefits');

@endphp

{{-- Search engines: price range of the plans shown on this page. --}}
@push('seo')
    @include('components.schema-offers', ['name' => 'Shared Hosting', 'prices' => array_column($plans, 'price')])
@endpush

@section('content')

    <div class="cmsh-page">

        {{-- 1. PROMOTIONAL BANNER (only when the promotion is active) --}}
        @if (config('cloudmate.shared_hosting_promo_active', false))
            <div class="cmsh-promo">
                <div class="cmsh-container cmsh-promo-inner">
                    <strong>Save 20% on shared hosting</strong>
                    <span>High-performance hosting for your business at a lower price.</span>
                    <a href="#cmsh-plans">View plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        @endif


        {{-- 2. HERO --}}
        <section class="cmsh-hero" aria-labelledby="cmsh-hero-title">
            <div class="cmsh-container">



                <div class="cmsh-hero-grid">

                    <div class="cmsh-hero-copy">

                        <span class="cmsh-eyebrow">Shared Hosting</span>

                        <h1 id="cmsh-hero-title">
                            Shared hosting that makes going online <span>effortless.</span>
                        </h1>

                        <p class="cmsh-hero-description">
                            Fast LiteSpeed hosting for websites, blogs and businesses in India.
                        </p>

                        <ul class="cmsh-hero-benefits" aria-label="Hosting highlights">
                            @foreach ($heroHighlights as [$icon, $title, $note])
                                <li>
                                    <i class="{{ $icon }}" aria-hidden="true"></i>
                                    <span>
                                        <strong>{{ $title }}</strong>
                                        <small>{{ $note }}</small>
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        {{-- Starting price (redesign: "price" hero, config/theme.php) --}}
                        @if (config('theme.pages.shared-hosting'))
                            @include('components.hero-price', [
                                'amount' => '₹' . number_format(min(array_map(fn($p) => (float) ($p['monthly_price'] ?? $p['price']), $plans)), 2),
                                'note' => 'Prices include 18% GST',
                                'cta' => ['Explore plans', '#cmsh-plans', 'cmsh-btn cmsh-btn-primary'],
                            ])
                        @else
                            <a href="#cmsh-plans" class="cmsh-btn cmsh-btn-primary">
                                Explore plans
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif

                    </div>

                    <div class="cmsh-hero-visual">
                        <img src="{{ asset('assets/images/hero-shared-hosting.webp') }}"
                            alt="CloudMate shared hosting control panel and website dashboard" width="860" height="620"
                            fetchpriority="high">
                    </div>

                </div>
            </div>
        </section>

        {{-- At a glance (redesign, components/stat-strip.blade.php) --}}
        @include('components.stat-strip')


        {{-- 3. VALUE STRIP --}}
        <ul class="cmsh-container cmsh-value-strip" aria-label="CloudMate hosting advantages">
            @foreach ($valueStrip as [$icon, $label])
                <li>
                    <i class="{{ $icon }}" aria-hidden="true"></i>
                    <span>{{ $label }}</span>
                </li>
            @endforeach
        </ul>


        {{-- 4. PRICING --}}
        {{-- =========================================================
        4. SHARED HOSTING — PRICING
        ========================================================= --}}

        <section class="cmsh-section cmsh-pricing-section" id="cmsh-plans" aria-labelledby="cmsh-plans-title" data-pricing
            data-format="inr-fixed">

            <div class="cmsh-container">

                {{-- SECTION HEADING --}}

                <header class="cmsh-heading cmsh-centered">

                    <span class="cmsh-eyebrow">
                        Shared Hosting Plans
                    </span>

                    <h2 id="cmsh-plans-title">
                        Simple plans. Powerful hosting.
                    </h2>

                    <p>
                        Choose a shared hosting plan that fits your website
                        and grow with confidence.
                    </p>

                </header>


                {{-- MONTHLY / YEARLY BILLING TOGGLE --}}

                <div class="cmsh-billing-wrapper">

                    <div class="cmsh-billing-toggle" role="group" aria-label="Billing period">

                        <button type="button" class="cmsh-billing-option is-active" data-billing-option="monthly"
                            aria-pressed="true">

                            Monthly

                        </button>

                        <button type="button" class="cmsh-billing-option" data-billing-option="yearly" aria-pressed="false">

                            Yearly

                        </button>

                        <span class="cmsh-saving-badge">
                            Yearly billing available
                        </span>

                    </div>

                </div>


                {{-- HOSTING PLANS --}}

                <div class="cm-plan-grid" style="--plan-cols: {{ min(count($plans), 4) }}">
                    @php
                        $includedFeatures = config('pages.shared.included_features');
                        $securityFeatures = config('pages.shared.security_features');
                        $ribbons = config('pages.shared.ribbons');
                    @endphp

                    @foreach ($plans as $plan)
                        @php
                            $monthlyRate = (float) ($plan['monthly_price'] ?? $plan['price']);
                            $yearlyRate = (float) ($plan['yearly_price'] ?? $monthlyRate);

                            $checkoutUrl = config(
                                'cloudmate.shared_hosting_checkout_urls.' . $plan['key'],
                                config('cloudmate.client_area_url')
                            );
                        @endphp

                        @include('components.plan-card', [
                            'key' => $plan['key'],
                            'name' => $plan['name'],
                            'description' => $plan['description'],
                            'ribbon' => $ribbons[$plan['key']] ?? '',
                            'popular' => $plan['popular'],
                            'tone' => [null, null, 'purple', 'green'][$loop->index] ?? null,
                            'price' => '₹' . number_format($monthlyRate, 2),
                            'billing' => 'Billed Monthly',
                            'monthly' => $monthlyRate,
                            'yearly' => $yearlyRate,
                            'yearlyTotal' => $yearlyRate * 12,
                            'monthlyUrl' => $plan['monthly_url'] ?? $checkoutUrl,
                            'yearlyUrl' => $plan['yearly_url'] ?? $checkoutUrl,
                            'cta' => 'Choose ' . $plan['name'],
                            'ctaLabel' => 'Choose the ' . $plan['name'] . ' plan',
                            'groups' => [
                                'Top Features' => [
                                    ['label' => $plan['websites'] . ' websites', 'info' => 'Number of websites you can host on this plan.'],
                                    ['label' => $plan['storage'] . ' SSD storage', 'info' => 'Storage available for your website files and databases.'],
                                    ['label' => $plan['resources'], 'info' => 'RAM and CPU resources available with this hosting plan.'],
                                    ['label' => $plan['mailboxes'] . ' mailboxes', 'info' => 'Number of professional email mailboxes available.'],
                                ],
                                'Hosting Essentials' => $includedFeatures,
                                'Security & Support' => $securityFeatures,
                            ],
                        ])
                    @endforeach
                </div>


                {{-- GST INFORMATION --}}

                <p class="cmsh-tax-note">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        aria-hidden="true">

                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 11v5M12 7h.01" />

                    </svg>

                    Prices shown include 18% GST for Indian customers.
                    Final billing terms are confirmed at checkout.

                </p>

            </div>

        </section>

        {{-- Signature section (redesign; shown only while the page has a theme in config/theme.php) --}}
        @if (config('theme.pages.shared-hosting'))
            @include('components.sig-site-fit')
        @endif


        {{-- 5. FEATURES --}}
        <section class="cmsh-section cmsh-section-tint" aria-labelledby="cmsh-features-title">
            <div class="cmsh-container cmsh-features-grid">

                <div class="cmsh-features-art">
                    <img src="{{ asset('assets/images/cpanel-features.avif') }}"
                        alt="cPanel control panel with one-click tools for websites, email and files" loading="lazy"
                        width="570" height="430">
                </div>

                <div class="cmsh-features-copy">

                    <span class="cmsh-eyebrow">Everything you need</span>

                    <h2 id="cmsh-features-title">Powerful features for a better website.</h2>

                    <p>A feature-rich shared hosting platform built for speed, security and simplicity.</p>

                    <ul class="cmsh-benefits-grid">
                        @foreach ($benefits as [$icon, $title, $text])
                            <li class="cmsh-benefit cm-scene-card">
                                @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title)])
                                <span class="cmsh-benefit-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                                <div>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $text }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                </div>

            </div>
        </section>


        {{-- 6. PLAN COMPARISON --}}
        {{-- =========================================================
        6. SHARED HOSTING — PREMIUM PLAN COMPARISON
        ========================================================= --}}

        @php
            $sharedCompareRows = config('pages.shared.compare_rows');
            $sharedCommonFeatures = config('pages.shared.common_features');
            $sharedPlanDescriptions = config('pages.shared.plan_descriptions');
        @endphp


        <section class="cmsh-section cmsh-compare-section" id="cmsh-compare" aria-labelledby="cmsh-comparison-title">

            <div class="cmsh-container">


                {{-- SECTION HEADING --}}

                <header class="cmsh-compare-heading">

                    <span class="cmsh-compare-eyebrow">
                        Compare Hosting Plans
                    </span>

                    <h2 id="cmsh-comparison-title">
                        Find the right hosting for your website.
                    </h2>

                    <p>
                        Compare our shared hosting plans and choose
                        the perfect fit for your business.
                    </p>

                </header>


                {{-- COMPARISON TABLE --}}

                <div class="cmsh-compare-scroll" role="region" aria-label="Shared hosting plan comparison" tabindex="0">

                    <table class="cmsh-compare-table">

                        <colgroup>

                            <col class="cmsh-compare-feature-col">

                            @foreach ($plans as $plan)
                                <col class="cmsh-compare-plan-col">
                            @endforeach

                        </colgroup>


                        {{-- PLAN HEADERS --}}

                        <thead>

                            <tr>

                                <th scope="col" class="cmsh-compare-core-heading">

                                    Core Features

                                </th>


                                @foreach ($plans as $plan)

                                                        <th scope="col" class="cmsh-compare-plan-heading
                                                            {{ $plan['popular']
                                    ? 'cmsh-compare-popular'
                                    : '' }}">

                                                            <div class="cmsh-compare-badge-space">

                                                                @if ($plan['popular'])

                                                                    <span class="cmsh-compare-badge">
                                                                        Recommended
                                                                    </span>

                                                                @endif

                                                            </div>

                                                            <strong class="cmsh-compare-plan-name">
                                                                {{ $plan['name'] }}
                                                            </strong>

                                                            <small class="cmsh-compare-description">
                                                                {{ $sharedPlanDescriptions[$plan['key']] ?? '' }}
                                                            </small>

                                                        </th>

                                @endforeach

                            </tr>

                        </thead>


                        {{-- TABLE BODY --}}

                        <tbody>


                            {{-- STARTING PRICE --}}

                            <tr class="cmsh-compare-price-row">

                                <th scope="row">
                                    Starting Price
                                </th>

                                @foreach ($plans as $plan)

                                                            <td class="{{ $plan['popular']
                                        ? 'cmsh-compare-popular'
                                        : '' }}">

                                                                <div class="cmsh-compare-price">

                                                                    <strong>
                                                                        ₹{{ number_format(
                                        (float) ($plan['monthly_price'] ?? $plan['price']),
                                        2
                                    ) }}
                                                                    </strong>

                                                                    <span>/mo</span>

                                                                </div>

                                                                <small class="cmsh-compare-billing">
                                                                    Monthly billing
                                                                </small>

                                                            </td>

                                @endforeach

                            </tr>


                            {{-- PLAN-SPECIFIC RESOURCES --}}

                            @foreach ($sharedCompareRows as $row)

                                <tr class="cmsh-compare-feature-row">

                                    <th scope="row">
                                        {{ $row['label'] }}
                                    </th>

                                    @foreach ($plans as $plan)

                                                        <td class="{{ $plan['popular']
                                        ? 'cmsh-compare-popular'
                                        : '' }}">

                                                            <span class="cmsh-compare-value">

                                                                {{ $plan[$row['field']] }}

                                                                {{ $row['suffix'] }}

                                                            </span>

                                                        </td>

                                    @endforeach

                                </tr>

                            @endforeach


                            {{-- COMMON HOSTING FEATURES --}}

                            @foreach ($sharedCommonFeatures as [$label, $value])

                                <tr class="cmsh-compare-feature-row">

                                    <th scope="row">
                                        {{ $label }}
                                    </th>

                                    @foreach ($plans as $plan)

                                                        <td class="{{ $plan['popular']
                                        ? 'cmsh-compare-popular'
                                        : '' }}">

                                                            <span class="cmsh-compare-included">

                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round" aria-hidden="true">

                                                                    <path d="m5 12 4 4L19 6" />

                                                                </svg>

                                                                <span>{{ $value }}</span>

                                                            </span>

                                                        </td>

                                    @endforeach

                                </tr>

                            @endforeach

                        </tbody>


                        {{-- TABLE FOOTER / PLAN BUTTONS --}}

                        <tfoot>

                            <tr>

                                <th scope="row">

                                    <div class="cmsh-compare-footer-label">

                                        <strong>Ready to get started?</strong>

                                        <small>
                                            Choose your hosting plan.
                                        </small>

                                    </div>

                                </th>


                                @foreach ($plans as $plan)

                                                        @php
                                                            $checkoutUrl = $plan['monthly_url'] ?? config(
                                                                'cloudmate.shared_hosting_checkout_urls.' . $plan['key'],
                                                                config('cloudmate.client_area_url')
                                                            );
                                                        @endphp

                                                        <td class="{{ $plan['popular']
                                    ? 'cmsh-compare-popular'
                                    : '' }}">

                                                            <a href="{{ $checkoutUrl }}" class="cmsh-compare-btn
                                                               {{ $plan['popular']
                                    ? 'cmsh-compare-btn-primary'
                                    : '' }}" aria-label="Choose {{ $plan['name'] }} hosting">

                                                                Choose {{ $plan['name'] }}

                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                                    stroke-linejoin="round" aria-hidden="true">

                                                                    <path d="M5 12h14m-6-6 6 6-6 6" />

                                                                </svg>

                                                            </a>

                                                        </td>

                                @endforeach

                            </tr>

                        </tfoot>

                    </table>

                </div>


                {{-- MOBILE SCROLL HINT --}}

                <div class="cmsh-compare-scroll-hint">

                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                        <path d="M3 12h18M7 8l-4 4 4 4m10-8 4 4-4 4" />

                    </svg>

                    Swipe horizontally to compare all plans

                </div>


                {{-- PRICING NOTE --}}

                <p class="cmsh-compare-note">
                    Prices shown include 18% GST for Indian customers.
                    Final billing terms are confirmed at checkout.
                </p>

            </div>

        </section>


        {{-- 7. HELP CHOOSING A PLAN --}}
        <div class="cmsh-container" id="cmsh-plan-help">
            <div class="cmsh-help-bar">

                <span class="cmsh-help-icon"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>

                <div class="cmsh-help-copy">
                    <h2>Need help choosing a plan?</h2>
                    <p>Tell us about your website and we'll recommend the best option for you.</p>
                </div>

                <a href="{{ config('cloudmate.contact_url') }}" class="cmsh-btn cmsh-btn-primary">
                    Talk to our experts
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>

            </div>
        </div>


        {{-- 8. FAQ --}}
        @include('components.faq')


        {{-- 9. FINAL CTA --}}
        <section class="cmsh-final-wrap" aria-labelledby="cmsh-final-title">
            <div class="cmsh-container">
                <div class="cmsh-final-cta">

                    <div class="cmsh-final-copy">
                        <h2 id="cmsh-final-title">Launch your website with CloudMate.</h2>
                        <p>Fast, secure and affordable shared hosting for websites, blogs and businesses in India.</p>
                    </div>

                    <a href="#cmsh-plans" class="cmsh-btn cmsh-btn-white">
                        Explore shared hosting
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>

                </div>
            </div>
        </section>

    </div>

@endsection