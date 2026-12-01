@extends('layouts.app')

@section('title', 'Shared Hosting in India | CloudMate')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/shared-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ asset('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    $plans = config('cloudmate.plans.shared');

    $heroHighlights = [
        ['fa-solid fa-bolt', 'LiteSpeed', 'Web server'],
        ['fa-solid fa-sliders', 'cPanel', 'Control panel'],
        ['fa-solid fa-shield-halved', 'Free SSL', 'Included'],
        ['fa-solid fa-headset', '24/7', 'Expert support'],
    ];

    $valueStrip = [
        ['fa-solid fa-gauge-high', 'Fast & reliable'],
        ['fa-solid fa-shield-halved', 'Secure & protected'],
        ['fa-solid fa-arrows-up-down', 'Scalable resources'],
        ['fa-solid fa-headset', 'India-based support'],
    ];

    $benefits = [
        ['fa-solid fa-gauge-high', 'LiteSpeed + LSCache', 'Fast page delivery with built-in caching.'],
        ['fa-solid fa-shield-halved', 'Free SSL', 'Protect connections with an SSL certificate.'],
        ['fa-solid fa-sliders', 'cPanel', 'Manage your files, domains and email easily.'],
        ['fa-brands fa-wordpress', 'WordPress 1-click setup', 'Install WordPress and start building.'],
        ['fa-solid fa-lock', 'DDoS protection', 'An additional layer of network protection.'],
        ['fa-solid fa-layer-group', 'Web application firewall', 'Help protect your site from common threats.'],
    ];

    $compareRows = [
        ['fa-solid fa-layer-group', 'Websites', 'websites'],
        ['fa-solid fa-hard-drive', 'SSD storage', 'storage'],
        ['fa-solid fa-microchip', 'Resources', 'resources'],
        ['fa-regular fa-envelope', 'Mailboxes', 'mailboxes'],
    ];
@endphp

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

                        <a href="#cmsh-plans" class="cmsh-btn cmsh-btn-primary">
                            Explore plans
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>

                    </div>

                    <div class="cmsh-hero-visual">
                        <img src="{{ asset('assets/images/hero-shared-hosting.webp') }}" alt="CloudMate shared hosting control panel and website dashboard" width="860" height="620"
                            fetchpriority="high">
                    </div>

                </div>
            </div>
        </section>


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

        <section class="cmsh-section cmsh-pricing-section" id="cmsh-plans" aria-labelledby="cmsh-plans-title"
            data-pricing data-format="inr-fixed">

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

                <div class="cmsh-plan-grid">

                    @foreach ($plans as $plan)

                        @php

                            $monthlyRate = (float) (
                                $plan['monthly_price'] ?? $plan['price']
                            );

                            $yearlyRate = (float) (
                                $plan['yearly_price'] ?? $monthlyRate
                            );

                            $yearlyTotal = $yearlyRate * 12;

                            $planFeatures = [
                                [
                                    'label' => $plan['websites'] . ' websites',
                                    'info' => 'Number of websites you can host on this plan.',
                                ],
                                [
                                    'label' => $plan['storage'] . ' SSD storage',
                                    'info' => 'Storage available for your website files and databases.',
                                ],
                                [
                                    'label' => $plan['resources'],
                                    'info' => 'RAM and CPU resources available with this hosting plan.',
                                ],
                                [
                                    'label' => $plan['mailboxes'] . ' mailboxes',
                                    'info' => 'Number of professional email mailboxes available.',
                                ],
                            ];

                            $includedFeatures = [
                                [
                                    'label' => 'LiteSpeed Web Server',
                                    'info' => 'High-performance web server technology.',
                                ],
                                [
                                    'label' => 'cPanel Control Panel',
                                    'info' => 'Manage website files, domains, databases and email.',
                                ],
                                [
                                    'label' => 'WordPress 1-Click Setup',
                                    'info' => 'Install WordPress quickly through your hosting control panel.',
                                ],
                            ];

                            $securityFeatures = [
                                [
                                    'label' => 'Free SSL Certificate',
                                    'info' => 'Protect connections between your website and visitors.',
                                ],
                                [
                                    'label' => 'DDoS Protection',
                                    'info' => 'An additional layer of network protection.',
                                ],
                                [
                                    'label' => 'Web Application Firewall',
                                    'info' => 'Helps protect websites from common web threats.',
                                ],
                                [
                                    'label' => 'Expert Support',
                                    'info' => 'Get assistance from the CloudMate support team.',
                                ],
                            ];

                            $ribbons = [
                                'bronze' => '',
                                'ecommerce' => 'MOST POPULAR',
                                'elite' => 'BUILT FOR GROWTH',
                                'alpha' => 'MAXIMUM FLEXIBILITY',
                            ];

                            $ribbon = $ribbons[$plan['key']] ?? '';

                            $checkoutUrl = config(
                                'cloudmate.shared_hosting_checkout_urls.' . $plan['key'],
                                'https://host.cloudmate.in/'
                            );

                            $monthlyUrl = $plan['monthly_url'] ?? $checkoutUrl;
                            $yearlyUrl = $plan['yearly_url'] ?? $checkoutUrl;

                        @endphp


                        <article class="cmsh-plan-card
                                   cmsh-plan-{{ $plan['key'] }}
                                   {{ $plan['popular'] ? 'is-popular' : '' }}" data-plan-card="{{ $plan['key'] }}"
                            data-monthly="{{ $monthlyRate }}" data-yearly="{{ $yearlyRate }}"
                            data-yearly-total="{{ $yearlyTotal }}"
                            data-monthly-url="{{ $monthlyUrl }}" data-yearly-url="{{ $yearlyUrl }}">


                            {{-- COLOURED PLAN RIBBON --}}

                            <div class="cmsh-plan-ribbon
                                        {{ empty($ribbon) ? 'cmsh-ribbon-empty' : '' }}">

                                {{ $ribbon }}

                            </div>


                            <div class="cmsh-plan-body">

                                {{-- PLAN HEADER --}}

                                <div class="cmsh-plan-header">

                                    <h3>{{ $plan['name'] }}</h3>

                                    <p class="cmsh-plan-description">
                                        {{ $plan['description'] }}
                                    </p>

                                </div>


                                {{-- PRICE --}}

                                <div class="cmsh-plan-price">

                                    <strong class="cmsh-price-value" data-plan-price>
                                        ₹{{ number_format($monthlyRate, 2) }}
                                    </strong>

                                    <span class="cmsh-price-period">
                                        /month
                                    </span>

                                </div>


                                {{-- BILLING BADGE --}}

                                <div class="cmsh-plan-billing">

                                    <span class="cmsh-billing-badge" data-plan-billing>
                                        Billed Monthly
                                    </span>

                                </div>


                                {{-- PRIMARY CTA --}}

                                <a href="{{ $monthlyUrl }}" class="cmsh-plan-cta" data-plan-checkout
                                    aria-label="Choose the {{ $plan['name'] }} plan">

                                    Choose {{ $plan['name'] }}

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                                        <path d="M5 12h14m-6-6 6 6-6 6" />

                                    </svg>

                                </a>


                                <div class="cmsh-plan-divider"></div>


                                {{-- FEATURE GROUPS --}}

                                @foreach ([
                                        'Top Features' => $planFeatures,
                                        'Hosting Essentials' => $includedFeatures,
                                        'Security & Support' => $securityFeatures
                                    ] as $groupTitle => $features)

                                    <div class="cmsh-plan-feature-group">

                                        <h4>{{ $groupTitle }}</h4>

                                        <ul class="cmsh-plan-features">

                                            @foreach ($features as $feature)

                                                <li>

                                                    <span class="cmsh-feature-check" aria-hidden="true">

                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                                            stroke-linecap="round" stroke-linejoin="round">

                                                            <path d="m5 12 4 4L19 6" />

                                                        </svg>

                                                    </span>


                                                    <span class="cmsh-feature-label">
                                                        {{ $feature['label'] }}
                                                    </span>


                                                    {{-- FEATURE TOOLTIP --}}

                                                    <span class="cmsh-feature-info" tabindex="0" aria-label="{{ $feature['info'] }}">

                                                        ?

                                                        <span class="cmsh-feature-tooltip">
                                                            {{ $feature['info'] }}
                                                        </span>

                                                    </span>

                                                </li>

                                            @endforeach

                                        </ul>

                                    </div>

                                @endforeach

                            </div>

                        </article>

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


        {{-- 5. FEATURES --}}
        <section class="cmsh-section cmsh-section-tint" aria-labelledby="cmsh-features-title">
            <div class="cmsh-container cmsh-features-grid">

                <div class="cmsh-features-art">
                    <img src="{{ asset('assets/images/cpanel-features.avif') }}" alt="cPanel control panel with one-click tools for websites, email and files" loading="lazy"
                        width="570" height="430">
                </div>

                <div class="cmsh-features-copy">

                    <span class="cmsh-eyebrow">Everything you need</span>

                    <h2 id="cmsh-features-title">Powerful features for a better website.</h2>

                    <p>A feature-rich shared hosting platform built for speed, security and simplicity.</p>

                    <ul class="cmsh-benefits-grid">
                        @foreach ($benefits as [$icon, $title, $text])
                            <li class="cmsh-benefit">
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
    $sharedCompareRows = [
        [
            'label' => 'Websites',
            'field' => 'websites',
            'suffix' => '',
        ],
        [
            'label' => 'SSD Storage',
            'field' => 'storage',
            'suffix' => '',
        ],
        [
            'label' => 'RAM & CPU Resources',
            'field' => 'resources',
            'suffix' => '',
        ],
        [
            'label' => 'Email Mailboxes',
            'field' => 'mailboxes',
            'suffix' => '',
        ],
    ];

    $sharedCommonFeatures = [
        ['Web Server Technology', 'LiteSpeed'],
        ['Control Panel', 'cPanel'],
        ['SSL Certificate', 'Free SSL'],
        ['WordPress Installation', '1-Click Setup'],
        ['DDoS Protection', 'Included'],
        ['Web Application Firewall', 'Included'],
        ['Customer Support', '24/7 Expert Support'],
    ];

    $sharedPlanDescriptions = [
        'bronze' => 'Getting started',
        'ecommerce' => 'Growing businesses',
        'elite' => 'Multiple websites',
        'alpha' => 'Maximum flexibility',
    ];
@endphp


<section class="cmsh-section cmsh-compare-section"
         id="cmsh-compare"
         aria-labelledby="cmsh-comparison-title">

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

        <div class="cmsh-compare-scroll"
             role="region"
             aria-label="Shared hosting plan comparison"
             tabindex="0">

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

                        <th scope="col"
                            class="cmsh-compare-core-heading">

                            Core Features

                        </th>


                        @foreach ($plans as $plan)

                            <th scope="col"
                                class="cmsh-compare-plan-heading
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

                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            aria-hidden="true">

                                            <path d="m5 12 4 4L19 6"/>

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
                                    'https://host.cloudmate.in/'
                                );
                            @endphp

                            <td class="{{ $plan['popular']
                                ? 'cmsh-compare-popular'
                                : '' }}">

                                <a href="{{ $checkoutUrl }}"

                                   class="cmsh-compare-btn
                                   {{ $plan['popular']
                                       ? 'cmsh-compare-btn-primary'
                                       : '' }}"

                                   aria-label="Choose {{ $plan['name'] }} hosting">

                                    Choose {{ $plan['name'] }}

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true">

                                        <path d="M5 12h14m-6-6 6 6-6 6"/>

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

            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true">

                <path d="M3 12h18M7 8l-4 4 4 4m10-8 4 4-4 4"/>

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

                <a href="{{ config('cloudmate.contact_url', 'https://host.cloudmate.in/') }}"
                    class="cmsh-btn cmsh-btn-primary">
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