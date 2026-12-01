@extends('layouts.app')

@section('title', 'Reseller Hosting India | White Label WHM & cPanel Hosting | CloudMate')

@section('meta_description', 'Start your own hosting business with CloudMate reseller hosting. Explore white-label hosting, WHM and cPanel, flexible resources and expert support.')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('assets/css/reseller-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ asset('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php

    /*
    |--------------------------------------------------------------------------
    | RESELLER HOSTING PLANS
    |--------------------------------------------------------------------------
    | Example plans from the design mockup.
    | Replace prices and specifications with verified CloudMate plans.
    */

    $yearlyDiscount = 20;

    $plans = config('cloudmate.plans.reseller');


    /*
    |--------------------------------------------------------------------------
    | FEATURES INCLUDED IN ALL EXAMPLE PLANS
    |--------------------------------------------------------------------------
    */

    $includedFeatures = [
        [
            'icon' => 'fa-solid fa-sliders',
            'label' => 'WHM Access',
        ],
        [
            'icon' => 'fa-solid fa-tag',
            'label' => 'White-Label Branding',
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'label' => 'Free SSL (for all accounts)',
        ],
        [
            'icon' => 'fa-solid fa-right-left',
            'label' => 'Free Migration',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | TRUST STRIP
    |--------------------------------------------------------------------------
    */

    $trustItems = [
        [
            'icon' => 'fa-solid fa-tag',
            'title' => 'White-Label Platform',
            'text' => 'Sell hosting under your own brand.',
        ],
        [
            'icon' => 'fa-solid fa-window-maximize',
            'title' => 'WHM/cPanel Included',
            'text' => 'Industry-leading control panels.',
        ],
        [
            'icon' => 'fa-solid fa-database',
            'title' => 'Scalable Resources',
            'text' => 'Grow your hosting business.',
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => '24/7 Expert Support',
            'text' => 'Always there when you need us.',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | PLATFORM FEATURES
    |--------------------------------------------------------------------------
    */

    $platformFeatures = [
        [
            'icon' => 'fa-solid fa-tag',
            'title' => 'White-Label Branding',
            'text' => 'Sell hosting with your own name, logo and brand.',
        ],
        [
            'icon' => 'fa-solid fa-gear',
            'title' => 'WHM Control Panel',
            'text' => 'Manage clients, packages and server resources easily.',
        ],
        [
            'icon' => 'fa-solid fa-window-maximize',
            'title' => 'cPanel Accounts',
            'text' => 'Create and manage individual hosting accounts for your clients.',
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'title' => 'Free SSL & Backups',
            'text' => 'Help keep your clients’ websites secure and protected.',
        ],
        [
            'icon' => 'fa-solid fa-file-invoice-dollar',
            'title' => 'Billing Ready',
            'text' => 'Integrate with popular billing platforms such as WHMCS.',
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => 'Priority Support',
            'text' => 'Get expert help from our reseller support team.',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | RESELLER HOSTING USE CASES
    |--------------------------------------------------------------------------
    */

    $useCases = [
        [
            'icon' => 'fa-solid fa-desktop',
            'title' => 'Web Designers',
            'text' => 'Host and manage client websites under your brand.',
        ],
        [
            'icon' => 'fa-solid fa-users',
            'title' => 'Agencies',
            'text' => 'Offer hosting as a value-added service to your clients.',
        ],
        [
            'icon' => 'fa-regular fa-user',
            'title' => 'Freelancers',
            'text' => 'Manage multiple client projects in one place.',
        ],
        [
            'icon' => 'fa-solid fa-rocket',
            'title' => 'Hosting Startups',
            'text' => 'Kickstart your own hosting brand with lower investment.',
        ],
        [
            'icon' => 'fa-solid fa-layer-group',
            'title' => 'Managed Service Providers',
            'text' => 'Provide scalable hosting services to your customers.',
        ],
        [
            'icon' => 'fa-solid fa-code',
            'title' => 'Developers',
            'text' => 'Host, test and deploy multiple client projects.',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | COMPARISON TABLE
    |--------------------------------------------------------------------------
    */

    $comparisonRows = [
        [
            'icon' => 'fa-solid fa-users',
            'label' => 'cPanel Accounts',
            'field' => 'accounts',
        ],
        [
            'icon' => 'fa-solid fa-database',
            'label' => 'NVMe SSD Storage',
            'field' => 'storage',
        ],
        [
            'icon' => 'fa-solid fa-right-left',
            'label' => 'Bandwidth',
            'field' => 'bandwidth',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | IMAGE PATHS
    |--------------------------------------------------------------------------
    */

    $heroImage = 'assets/images/whm-reseller-hosting-hero.jpg';

    $platformImage = 'assets/images/reseller-platform.jpg';


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT LINKS
    |--------------------------------------------------------------------------
    | Configure verified billing URLs in config/cloudmate.php.
    | Email enquiry is used until actual checkout links are available.
    */

    $checkoutUrl = static function ($plan, $billing = 'monthly') {

        return config(
            'cloudmate.reseller_checkout_urls.'
            . $plan['key'] . '.' . $billing
        ) ?: 'mailto:support@cloudmate.in?subject=' .
            rawurlencode(
                'Reseller Hosting - ' . $plan['name']
                . ' - ' . ucfirst($billing) . ' Enquiry'
            );

    };

@endphp


@section('content')

<div class="cmreseller" data-pricing data-format="inr">


    {{-- =====================================================
         01. HERO SECTION
         ===================================================== --}}

    <section class="cmres-hero"
             aria-labelledby="cmres-hero-title">

        <div class="cmres-container">

           

            <div class="cmres-hero-grid">

                {{-- LEFT: HERO COPY --}}

                <div class="cmres-hero-copy">

                    <span class="cmres-pill">

                        <i class="fa-solid fa-layer-group"
                           aria-hidden="true"></i>

                        Reseller Hosting

                    </span>

                    <h1 id="cmres-hero-title">

                        Start your own hosting business.

                        <span>
                            White-label. Scalable. Profitable.
                        </span>

                    </h1>

                    <p class="cmres-hero-description">

                        Launch a reseller hosting business with
                        WHM/cPanel, full white-label branding,
                        free migrations and expert support.
                        Sell hosting under your own brand and
                        build a recurring revenue stream
                        with CloudMate.

                    </p>

                    <div class="cmres-hero-actions">

                        <a href="#reseller-plans"
                           class="cmres-btn cmres-btn-primary">

                            Choose a Plan

                            <i class="fa-solid fa-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                        <a href="mailto:support@cloudmate.in"
                           class="cmres-btn cmres-btn-outline">

                            <i class="fa-solid fa-headset"
                               aria-hidden="true"></i>

                            Talk to an Expert

                        </a>

                    </div>

                    <div class="cmres-hero-checks">

                        @foreach ([
                            'White-Label Hosting',
                            'WHM & cPanel',
                            'Free Migration',
                            '24/7 Support',
                        ] as $feature)

                            <span>

                                <i class="fa-solid fa-check"
                                   aria-hidden="true"></i>

                                {{ $feature }}

                            </span>

                        @endforeach

                    </div>

                </div>


                {{-- RIGHT: RESELLER DASHBOARD --}}

                <div class="cmres-hero-visual">

                    @if (file_exists(public_path($heroImage)))

                        <div class="cmres-dashboard-wrap">

                            <img
                                class="cmres-dashboard-image"
                                src="{{ asset($heroImage) }}"
                                alt="Illustration of a CloudMate WHM reseller hosting dashboard"
                                fetchpriority="high"
                                decoding="async">

                            <div class="cmres-floating-label cmres-float-whm">

                                <span class="cmres-cpanel-mark">
                                    cP
                                </span>

                                <strong>WHM + cPanel</strong>

                            </div>

                            <div class="cmres-floating-label cmres-float-brand">

                                <i class="fa-solid fa-tag"
                                   aria-hidden="true"></i>

                                <strong>White Label</strong>

                            </div>

                            <div class="cmres-floating-label cmres-float-revenue">

                                <i class="fa-solid fa-chart-line"
                                   aria-hidden="true"></i>

                                <strong>Recurring Revenue</strong>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         02. TRUST STRIP
         ===================================================== --}}

    <section class="cmres-trust-section"
             aria-label="Reseller hosting benefits">

        <div class="cmres-container">

            <div class="cmres-trust-strip">

                @foreach ($trustItems as $item)

                    <div class="cmres-trust-item">

                        <span class="cmres-trust-icon">

                            <i class="{{ $item['icon'] }}"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <strong>{{ $item['title'] }}</strong>

                            <small>{{ $item['text'] }}</small>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </section>


    {{-- =====================================================
         03. RESELLER HOSTING PRICING
         ===================================================== --}}

    <section class="cmres-section cmres-pricing"
             id="reseller-plans"
             aria-labelledby="cmres-pricing-title">

        <div class="cmres-container">

            <header class="cmres-heading cmres-center">

                <h2 id="cmres-pricing-title">
                    Choose the right reseller plan.
                </h2>

                <p>
                    Flexible and affordable reseller hosting plans
                    for every stage of your business.
                </p>

            </header>


            {{-- BILLING TOGGLE --}}

            <div class="cmres-billing-wrapper">

                <div class="cmres-billing-toggle"
                     role="group"
                     aria-label="Reseller hosting billing period">

                    <button
                        type="button"
                        class="cmres-billing-option is-active"
                        data-billing-option="monthly"
                        aria-pressed="true">

                        Monthly

                    </button>

                    <button
                        type="button"
                        class="cmres-billing-option"
                        data-billing-option="yearly"
                        aria-pressed="false">

                        Yearly

                    </button>

                    <span class="cmres-saving-badge">

                        Save up to {{ $yearlyDiscount }}%

                    </span>

                </div>

            </div>


            {{-- PRICING CARDS --}}

          {{-- PRICING CARDS --}}

@php
    $planRibbons = [
        'starter' => '',
        'growth' => 'BEST FOR GROWING BUSINESSES',
        'business' => 'MOST POPULAR',
        'enterprise' => 'BUILT FOR SCALE',
    ];
@endphp

<div class="cmres-plan-grid">

    @foreach ($plans as $plan)

        @php
            $yearlyPrice = round(
                $plan['monthly'] *
                (1 - $yearlyDiscount / 100),
                2
            );

            $planFeatures = array_merge(
                [
                    'Up to ' . $plan['accounts'] . ' cPanel Accounts',
                    $plan['storage'] . ' NVMe SSD Storage',
                    $plan['bandwidth'] . ' Bandwidth',
                ],
                array_column($includedFeatures, 'label')
            );

            $ribbon = $planRibbons[$plan['key']] ?? '';
        @endphp

        <article
            class="cmres-plan-card
                   cmres-plan-{{ $plan['key'] }}
                   {{ $plan['popular'] ? 'is-popular' : '' }}"

            data-plan-card="{{ $plan['key'] }}"
            data-monthly="{{ $plan['monthly'] }}"
            data-yearly="{{ $yearlyPrice }}"
            data-monthly-url="{{ $checkoutUrl($plan, 'monthly') }}"
            data-yearly-url="{{ $checkoutUrl($plan, 'yearly') }}">

            {{-- FULL WIDTH TOP RIBBON --}}

            <div class="cmres-plan-ribbon
                {{ empty($ribbon) ? 'is-empty' : '' }}">

                {{ $ribbon }}

            </div>


            <div class="cmres-plan-body">

                {{-- PLAN HEADER --}}

                <div class="cmres-plan-header">

                    <div class="cmres-plan-title">

                        <span class="cmres-plan-icon">

                            <i class="{{ $plan['icon'] }}"
                               aria-hidden="true"></i>

                        </span>

                        <h3>{{ $plan['name'] }}</h3>

                    </div>

                    <p>{{ $plan['description'] }}</p>

                </div>


                {{-- PRICE --}}

                <div class="cmres-plan-price">

                    <strong data-plan-price>

                        ₹{{ number_format($plan['monthly']) }}

                    </strong>

                    <span>/month</span>

                </div>


                {{-- BILLING LABEL --}}

                <span
                    class="cmres-billing-label"
                    data-plan-billing>

                    Billed Monthly

                </span>


                {{-- PLAN BUTTON --}}

                <a
                    href="{{ $checkoutUrl($plan) }}"
                    class="cmres-btn
                           cmres-btn-primary
                           cmres-plan-button"
                    data-plan-checkout>

                    Choose {{ $plan['name'] }}

                    <i class="fa-solid fa-arrow-right"
                       aria-hidden="true"></i>

                </a>


                {{-- DIVIDER --}}

                <div class="cmres-plan-divider"></div>


                {{-- TOP FEATURES --}}

                <h4 class="cmres-plan-feature-heading">
                    Top Features
                </h4>

                <ul class="cmres-plan-features">

                    @foreach ($planFeatures as $feature)

                        <li>

                            <span class="cmres-plan-check">

                                <i class="fa-solid fa-check"
                                   aria-hidden="true"></i>

                            </span>

                            <span>{{ $feature }}</span>

                        </li>

                    @endforeach

                </ul>

            </div>

        </article>

    @endforeach

</div>

            <p class="cmres-pricing-note">

                <i class="fa-solid fa-circle-info"
                   aria-hidden="true"></i>

                Illustrative plans and pricing. Final prices, taxes,
                included features and availability must be confirmed.

            </p>

            <span class="cmres-sr-only"
                  data-billing-announce
                  data-text-monthly="Monthly billing selected. Reseller hosting prices updated."
                  data-text-yearly="Yearly billing selected. Reseller hosting prices updated."
                  aria-live="polite"></span>

        </div>

    </section>


    {{-- =====================================================
         04. PLATFORM FEATURES
         ===================================================== --}}

    <section class="cmres-section cmres-platform"
             aria-labelledby="cmres-platform-title">

        <div class="cmres-container">

            <div class="cmres-platform-grid">

                {{-- LEFT: WHM AND CPANEL IMAGE --}}

                <div class="cmres-platform-visual">

                    @if (file_exists(public_path($platformImage)))

                        <div class="cmres-platform-image-wrap">

                            <img
                                src="{{ asset($platformImage) }}"
                                alt="WHM and cPanel reseller hosting management interfaces"
                                loading="lazy"
                                decoding="async">

                            <div class="cmres-floating-label cmres-brand-label">

                                <i class="fa-solid fa-shield-halved"
                                   aria-hidden="true"></i>

                                <div>

                                    <strong>Your Brand Here</strong>

                                    <small>White-Label Hosting</small>

                                </div>

                            </div>

                        </div>

                    @endif

                </div>


                {{-- RIGHT: FEATURES --}}

                <div class="cmres-platform-copy">

                    <header class="cmres-heading">

                        <span class="cmres-pill">

                            <i class="fa-solid fa-layer-group"
                               aria-hidden="true"></i>

                            Platform Features

                        </span>

                        <h2 id="cmres-platform-title">

                            Everything you need to run a
                            successful reseller business.

                        </h2>

                        <p>

                            A powerful, white-label platform
                            with the tools, control and flexibility
                            to grow your own hosting brand.

                        </p>

                    </header>

                    <div class="cmres-feature-grid">

                        @foreach ($platformFeatures as $feature)

                            <article class="cmres-feature-card">

                                <span class="cmres-feature-icon">

                                    <i class="{{ $feature['icon'] }}"
                                       aria-hidden="true"></i>

                                </span>

                                <h3>{{ $feature['title'] }}</h3>

                                <p>{{ $feature['text'] }}</p>

                            </article>

                        @endforeach

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         05. USE CASES
         ===================================================== --}}

    <section class="cmres-section cmres-usecases"
             aria-labelledby="cmres-usecase-title">

        <div class="cmres-container">

            <header class="cmres-heading cmres-center">

                <h2 id="cmres-usecase-title">

                    Perfect for agencies, developers
                    and entrepreneurs.

                </h2>

                <p>

                    Reseller hosting gives you the freedom
                    to build, manage and grow your own
                    hosting business.

                </p>

            </header>

            <div class="cmres-usecase-grid">

                @foreach ($useCases as $case)

                    <article class="cmres-usecase-card">

                        <span class="cmres-usecase-icon">

                            <i class="{{ $case['icon'] }}"
                               aria-hidden="true"></i>

                        </span>

                        <h3>{{ $case['title'] }}</h3>

                        <p>{{ $case['text'] }}</p>

                    </article>

                @endforeach

            </div>

        </div>

    </section>


    {{-- =====================================================
         06. PLAN COMPARISON
         ===================================================== --}}

    <section class="cmres-section cmres-comparison"
             id="reseller-compare"
             aria-labelledby="cmres-compare-title">

        <div class="cmres-container">

            <header class="cmres-heading cmres-center">

                <h2 id="cmres-compare-title">

                    Compare reseller plans at a glance.

                </h2>

                <p>

                    See what each plan offers and choose
                    the one that fits your business goals.

                </p>

            </header>

            <div class="cmres-table-wrap"
                 role="region"
                 aria-label="Reseller hosting plan comparison"
                 tabindex="0">

                <table class="cmres-table">

                    <colgroup>

                        <col class="cmres-col-feature">

                        <col span="4" class="cmres-col-plan">

                    </colgroup>

                    <thead>

                        <tr>

                            <th scope="col">Features</th>

                            @foreach ($plans as $plan)

                                <th
                                    scope="col"
                                    class="{{ $plan['popular']
                                        ? 'cmres-recommended'
                                        : '' }}">

                                    {{ $plan['name'] }}

                                </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody>

                        {{-- RESOURCE SPECIFICATIONS --}}

                        @foreach ($comparisonRows as $row)

                            <tr>

                                <th scope="row">

                                    <span class="cmres-table-feature">

                                        <i class="{{ $row['icon'] }}"
                                           aria-hidden="true"></i>

                                        {{ $row['label'] }}

                                    </span>

                                </th>

                                @foreach ($plans as $plan)

                                    <td class="{{ $plan['popular']
                                        ? 'cmres-recommended'
                                        : '' }}">

                                        {{ $row['field'] === 'accounts'
                                            ? 'Up to ' . $plan['accounts']
                                            : $plan[$row['field']] }}

                                    </td>

                                @endforeach

                            </tr>

                        @endforeach


                        {{-- INCLUDED FEATURES --}}

                        @foreach ($includedFeatures as $feature)

                            <tr>

                                <th scope="row">

                                    <span class="cmres-table-feature">

                                        <i class="{{ $feature['icon'] }}"
                                           aria-hidden="true"></i>

                                        {{ $feature['label'] }}

                                    </span>

                                </th>

                                @foreach ($plans as $plan)

                                    <td class="{{ $plan['popular']
                                        ? 'cmres-recommended'
                                        : '' }}">

                                        <i class="fa-solid fa-check cmres-table-check"
                                           aria-hidden="true"></i>

                                        <span class="cmres-sr-only">
                                            Included
                                        </span>

                                    </td>

                                @endforeach

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <p class="cmres-mobile-table-note">

                Swipe horizontally to compare all plans.

            </p>

        </div>

    </section>


    {{-- =====================================================
         07. EXISTING FAQ COMPONENT
         ===================================================== --}}

    @include('components.faq')


    {{-- =====================================================
         08. FINAL CTA
         ===================================================== --}}

    <section class="cmres-final-section">

        <div class="cmres-container">

            <div class="cmres-final-cta">

                <div class="cmres-final-icon">

                    <i class="fa-solid fa-cloud"
                       aria-hidden="true"></i>

                </div>

                <div class="cmres-final-copy">

                    <h2>

                        Launch your reseller hosting
                        business with CloudMate.

                    </h2>

                    <p>

                        White-label hosting, powerful tools
                        and expert support — everything you
                        need to grow your own hosting brand.

                    </p>

                </div>

                <a href="#reseller-plans"
                   class="cmres-btn cmres-btn-white">

                    Choose Your Plan

                    <i class="fa-solid fa-arrow-right"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>

</div>

@endsection