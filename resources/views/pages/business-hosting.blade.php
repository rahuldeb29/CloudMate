@extends('layouts.app')

@section('title', 'Business Hosting India | Fast & Secure Web Hosting | CloudMate')

@section('meta_description', 'Reliable business hosting for growing websites. Explore flexible hosting plans, fast storage, business email and expert support from CloudMate.')

@push('styles')
    <link rel="stylesheet"
          href="{{ \App\Support\Asset::url('assets/css/business-hosting.css') }}">
@endpush
@push('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/pricing.js') }}" defer></script>
@endpush

@php

    /*
    |--------------------------------------------------------------------------
    | BUSINESS HOSTING PLANS
    |--------------------------------------------------------------------------
    */

    $plans = [
        [
            'key' => 'starter',
            'name' => 'Starter',
            'description' => 'A great start for small businesses and personal projects.',
            'monthly' => 249,
            'yearly' => 199,
            'websites' => '1 Website',
            'storage' => '10 GB',
            'bandwidth' => '100 GB',
            'email' => null,
            'icon' => 'fa-solid fa-layer-group',
            'ribbon' => '',
        ],
        [
            'key' => 'business',
            'name' => 'Business',
            'description' => 'The perfect plan for growing businesses and professional websites.',
            'monthly' => 499,
            'yearly' => 399,
            'websites' => 'Up to 5 Websites',
            'storage' => '50 GB',
            'bandwidth' => '500 GB',
            'email' => '10 Email Accounts',
            'icon' => 'fa-solid fa-briefcase',
            'ribbon' => 'MOST POPULAR',
        ],
        [
            'key' => 'growth',
            'name' => 'Growth',
            'description' => 'More power and resources for expanding businesses.',
            'monthly' => 849,
            'yearly' => 699,
            'websites' => 'Up to 10 Websites',
            'storage' => '100 GB',
            'bandwidth' => '1 TB',
            'email' => '25 Email Accounts',
            'icon' => 'fa-solid fa-cart-shopping',
            'ribbon' => 'FOR GROWING BUSINESSES',
        ],
        [
            'key' => 'enterprise',
            'name' => 'Enterprise',
            'description' => 'High-performance hosting for established businesses.',
            'monthly' => 1599,
            'yearly' => 1299,
            'websites' => 'Up to 25 Websites',
            'storage' => '250 GB',
            'bandwidth' => '2.5 TB',
            'email' => 'Unlimited Email Accounts',
            'icon' => 'fa-solid fa-database',
            'ribbon' => 'BUILT FOR SCALE',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | HERO HIGHLIGHTS
    |--------------------------------------------------------------------------
    */

    $heroHighlights = [
        [
            'icon' => 'fa-solid fa-database',
            'title' => 'NVMe SSD',
            'text' => 'Ultra-fast storage',
        ],
        [
            'icon' => 'fa-solid fa-lock',
            'title' => 'Free SSL',
            'text' => 'Keep your site secure',
        ],
        [
            'icon' => 'fa-solid fa-rotate',
            'title' => 'Daily Backups',
            'text' => 'Automatic & reliable',
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => '24/7 Support',
            'text' => 'Always here to help',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | TRUST STRIP
    |--------------------------------------------------------------------------
    */

    $trustItems = [
        [
            'icon' => 'fa-solid fa-bolt',
            'title' => 'Fast & Reliable',
            'text' => 'Optimized for high performance',
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'title' => 'Secure & Protected',
            'text' => 'Security for your business data',
        ],
        [
            'icon' => 'fa-solid fa-layer-group',
            'title' => 'Scalable Resources',
            'text' => 'Grow as your business expands',
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => 'India-based Support',
            'text' => 'Expert help when you need it',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | BUSINESS HOSTING FEATURES
    |--------------------------------------------------------------------------
    */

    $features = [
        [
            'icon' => 'fa-solid fa-bolt',
            'title' => 'Performance',
            'text' => 'NVMe SSD storage and optimized infrastructure for fast, reliable websites.',
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'title' => 'Security',
            'text' => 'Free SSL and hosting security controls to help protect your business.',
        ],
        [
            'icon' => 'fa-solid fa-database',
            'title' => 'Backups',
            'text' => 'Automatic daily backups to help keep your business data recoverable.',
        ],
        [
            'icon' => 'fa-regular fa-envelope',
            'title' => 'Business Email',
            'text' => 'Professional email addresses using your own business domain.',
        ],
        [
            'icon' => 'fa-solid fa-arrow-trend-up',
            'title' => 'Easy Scaling',
            'text' => 'Upgrade your hosting resources as your traffic and business grow.',
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => 'Expert Support',
            'text' => 'Get technical assistance from our support team whenever you need it.',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | THREE-STEP LAUNCH PROCESS
    |--------------------------------------------------------------------------
    */

    $launchSteps = [
        [
            'icon' => 'fa-regular fa-window-maximize',
            'title' => 'Choose a Plan',
            'text' => 'Pick the hosting plan that fits your business needs.',
        ],
        [
            'icon' => 'fa-solid fa-gear',
            'title' => 'Set Up Your Website',
            'text' => 'Add your existing website or create a new one.',
        ],
        [
            'icon' => 'fa-solid fa-rocket',
            'title' => 'Go Live',
            'text' => 'Launch your business website and start reaching customers.',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | BUSINESS USE CASES
    |--------------------------------------------------------------------------
    */

    $useCases = [
        [
            'icon' => 'fa-solid fa-users',
            'title' => 'Agencies',
            'text' => 'Host multiple client websites with reliable performance.',
        ],
        [
            'icon' => 'fa-solid fa-cart-shopping',
            'title' => 'E-commerce Stores',
            'text' => 'Run your online store with speed and security.',
        ],
        [
            'icon' => 'fa-solid fa-briefcase',
            'title' => 'Service Businesses',
            'text' => 'Create a professional online presence for your business.',
        ],
        [
            'icon' => 'fa-regular fa-file-lines',
            'title' => 'Blogs & Publishers',
            'text' => 'Flexible hosting for content that continues to grow.',
        ],
        [
            'icon' => 'fa-solid fa-people-group',
            'title' => 'Teams & Organizations',
            'text' => 'Manage business websites and professional email.',
        ],
    ];


    /*
    |--------------------------------------------------------------------------
    | IMAGE PATHS
    |--------------------------------------------------------------------------
    */

    $heroImage = 'assets/images/business-hero.jpg';

    $featuresImage = 'assets/images/business-features.webp';


    /*
    |--------------------------------------------------------------------------
    | VERIFIED TRUST DATA
    |--------------------------------------------------------------------------

    */

    $trustStats = config('cloudmate.business_trust_stats', []);

    $testimonial = config('cloudmate.business_testimonial');


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT LINKS
    |--------------------------------------------------------------------------
    */

    $checkoutUrl = static function ($plan, $billing) {

        return config(
            'cloudmate.business_checkout_urls.'
            . $plan['key'] . '.' . $billing
        ) ?: '#'; // no order link yet

    };

@endphp


{{-- Search engines: price range of the plans shown on this page. --}}
@push('seo')
    @include('components.schema-offers', ['name' => 'Business Hosting', 'prices' => array_column($plans, 'monthly')])
@endpush

@section('content')

<div class="cmbiz">


    {{-- =====================================================
         01. HERO SECTION
         ===================================================== --}}

    <section class="cmbiz-hero"
             aria-labelledby="cmbiz-hero-title">

        <div class="cmbiz-container">

            

            <div class="cmbiz-hero-grid">

                {{-- LEFT: HERO CONTENT --}}

                <div class="cmbiz-hero-copy">

                    <span class="cmbiz-pill">

                        <i class="fa-solid fa-briefcase"
                           aria-hidden="true"></i>

                        Business Hosting

                    </span>

                    <h1 id="cmbiz-hero-title">

                        Reliable business hosting for

                        <span>growing websites.</span>

                    </h1>

                    <p class="cmbiz-hero-description">

                        High-performance business hosting with
                        speed, security and scalability —
                        built for businesses in India.

                    </p>

                    <div class="cmbiz-hero-actions">

                        <a href="#business-plans"
                           class="cmbiz-btn cmbiz-btn-primary">

                            Explore Plans

                            <i class="fa-solid fa-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                        <a href="{{ route('contact') }}"
                           class="cmbiz-btn cmbiz-btn-outline">

                            <i class="fa-solid fa-headset"
                               aria-hidden="true"></i>

                            Talk to an Expert

                        </a>

                    </div>

                    <div class="cmbiz-hero-highlights">

                        @foreach ($heroHighlights as $item)

                            <div class="cmbiz-highlight">

                                <i class="{{ $item['icon'] }}"
                                   aria-hidden="true"></i>

                                <div>
                                    <strong>{{ $item['title'] }}</strong>
                                    <small>{{ $item['text'] }}</small>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>


                {{-- RIGHT: BUSINESS DASHBOARD --}}

                <div class="cmbiz-hero-visual">

                    @if (file_exists(public_path($heroImage)))

                        <div class="cmbiz-hero-art">

                            <img
                                src="{{ asset($heroImage) }}"
                                {!! \App\Support\ImageSize::attr(public_path($heroImage)) !!}
                                alt="Business hosting dashboard and server infrastructure illustration"
                                fetchpriority="high"
                                decoding="async">

                            <div class="cmbiz-floating-card cmbiz-float-security">

                                <i class="fa-solid fa-circle-check"
                                   aria-hidden="true"></i>

                                <div>
                                    <strong>Secure Hosting</strong>
                                    <small>Protected infrastructure</small>
                                </div>

                            </div>

                            <div class="cmbiz-floating-card cmbiz-float-scale">

                                <i class="fa-solid fa-chart-simple"
                                   aria-hidden="true"></i>

                                <strong>Scalable</strong>

                            </div>

                            <div class="cmbiz-floating-card cmbiz-float-ready">

                                <i class="fa-solid fa-briefcase"
                                   aria-hidden="true"></i>

                                <strong>Business Ready</strong>

                            </div>

                        </div>

                    @endif

                </div>

            </div>


            {{-- TRUST STRIP --}}

            <div class="cmbiz-trust-strip">

                @foreach ($trustItems as $item)

                    <div class="cmbiz-trust-item">

                        <i class="{{ $item['icon'] }}"
                           aria-hidden="true"></i>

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
         02. BUSINESS HOSTING PRICING
         ===================================================== --}}

    <section class="cmbiz-section cmbiz-pricing"
             id="business-plans"
             aria-labelledby="cmbiz-pricing-title"
             data-pricing
             data-default="yearly"
             data-format="inr">

        <div class="cmbiz-container">

            <header class="cmbiz-heading cmbiz-center">

                <h2 id="cmbiz-pricing-title">

                    Choose the right business hosting plan.

                </h2>

                <p>

                    Powerful, secure and scalable hosting plans
                    for businesses of all sizes.

                </p>

            </header>


            {{-- EXISTING SHARED BILLING TOGGLE --}}

            <div class="cmbiz-billing-wrapper">

                <div class="cmbiz-billing-toggle"
                     role="group"
                     aria-label="Business hosting billing period">

                    <button
                        type="button"
                        class="cmbiz-billing-option"
                        data-billing-option="monthly"
                        aria-pressed="false">

                        Monthly

                    </button>

                    <button
                        type="button"
                        class="cmbiz-billing-option is-active"
                        data-billing-option="yearly"
                        aria-pressed="true">

                        Yearly

                    </button>

                    <span class="cmbiz-saving-badge">

                        Save with yearly billing

                    </span>

                </div>

            </div>


            {{-- PRICING CARDS --}}

            <div class="cmbiz-plan-grid">

                @foreach ($plans as $plan)

                    @php

                        $yearlyTotal = round(
                            $plan['yearly'] * 12,
                            2
                        );

                        $planFeatures = [
                            $plan['websites'],
                            $plan['storage'] . ' NVMe SSD Storage',
                            $plan['bandwidth'] . ' Monthly Bandwidth',
                            'Free SSL Certificate',
                            'Daily Backups',
                        ];

                        if ($plan['email']) {
                            $planFeatures[] = $plan['email'];
                        }

                    @endphp

                    <article
                        class="cmbiz-plan-card cmbiz-plan-{{ $plan['key'] }} cm-scene-card"

                        data-plan-card="{{ $plan['key'] }}"
                        data-monthly="{{ $plan['monthly'] }}"
                        data-yearly="{{ $plan['yearly'] }}"
                        data-yearly-total="{{ $yearlyTotal }}"
                        data-monthly-url="{{ $checkoutUrl($plan, 'monthly') }}"
                        data-yearly-url="{{ $checkoutUrl($plan, 'yearly') }}">
                        @include('components.card-scene', ['scene' => \App\Support\CardScene::plan(null, $plan['name']), 'place' => 'top'])

                        {{-- COLOURED TOP RIBBON --}}

                        <div class="cmbiz-plan-ribbon
                            {{ empty($plan['ribbon']) ? 'is-empty' : '' }}">

                            {{ $plan['ribbon'] }}

                        </div>


                        <div class="cmbiz-plan-body">

                            <div class="cmbiz-plan-header">

                                <div class="cmbiz-plan-title">

                                    <span class="cmbiz-plan-icon">

                                        <i class="{{ $plan['icon'] }}"
                                           aria-hidden="true"></i>

                                    </span>

                                    <h3>{{ $plan['name'] }}</h3>

                                </div>

                                <p>{{ $plan['description'] }}</p>

                            </div>


                            {{-- PRICE --}}

                            <div class="cmbiz-plan-price">

                                <strong data-plan-price>
                                    ₹{{ number_format($plan['yearly']) }}
                                </strong>

                                <span>/month</span>

                            </div>


                            {{-- BILLING LABEL --}}

                            <div class="cmbiz-plan-billing-row">

                                <span
                                    class="cmbiz-billing-label is-yearly"
                                    data-plan-billing>

                                    Billed ₹{{ number_format($yearlyTotal) }} yearly

                                </span>

                            </div>


                            {{-- CTA BUTTON --}}

                            <a href="{{ $checkoutUrl($plan, 'yearly') }}"
                               class="cmbiz-btn cmbiz-btn-primary cmbiz-plan-button"
                               data-plan-checkout>

                                Choose {{ $plan['name'] }}

                                <i class="fa-solid fa-arrow-right"
                                   aria-hidden="true"></i>

                            </a>


                            <div class="cmbiz-plan-divider"></div>


                            {{-- PLAN FEATURES --}}

                            <h4 class="cmbiz-plan-feature-heading">

                                Top Features

                            </h4>

                            <ul class="cmbiz-plan-features">

                                @foreach ($planFeatures as $feature)

                                    <li>

                                        <span class="cmbiz-plan-check">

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


            <p class="cmbiz-pricing-note">

                <i class="fa-solid fa-circle-info"
                   aria-hidden="true"></i>

                Taxes and billing terms are confirmed at checkout.

            </p>

            <span
                class="cmbiz-sr-only"
                data-billing-announce
                data-text-monthly="Monthly billing selected. Prices updated."
                data-text-yearly="Yearly billing selected. Prices updated."
                aria-live="polite">
            </span>

        </div>

    </section>


    {{-- =====================================================
         03. BUILT FOR GROWING BUSINESSES
         ===================================================== --}}

    <section class="cmbiz-section cmbiz-benefits"
             aria-labelledby="cmbiz-benefits-title">

        <div class="cmbiz-container">

            <div class="cmbiz-benefits-panel">

                {{-- LEFT: CONTENT AND DASHBOARD IMAGE --}}

                <div class="cmbiz-benefits-intro">

                    <span class="cmbiz-pill">

                        Built for Growing Businesses

                    </span>

                    <h2 id="cmbiz-benefits-title">

                        Everything your business
                        needs to grow online.

                    </h2>

                    <p>

                        A complete hosting platform that delivers
                        performance, security and the flexibility
                        to scale with your business.

                    </p>

                    <ul class="cmbiz-benefits-checks">

                        @foreach ([
                            'Business-focused hosting',
                            'Optimized for performance',
                            'Built to scale with you',
                        ] as $item)

                            <li>

                                <i class="fa-solid fa-check"
                                   aria-hidden="true"></i>

                                {{ $item }}

                            </li>

                        @endforeach

                    </ul>

                    <div class="cmbiz-benefits-art">

                        @if (file_exists(public_path($featuresImage)))

                            <img
                                src="{{ asset($featuresImage) }}"
                                {!! \App\Support\ImageSize::attr(public_path($featuresImage)) !!}
                                alt="Business website hosting management dashboard"
                                loading="lazy"
                                decoding="async">

                        @endif

                    </div>

                </div>


                {{-- RIGHT: SIX HORIZONTAL FEATURE CARDS --}}

                <div class="cmbiz-feature-grid">

                    @foreach ($features as $feature)

                        <article class="cmbiz-feature-card cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($feature['icon'], $feature['title'])])

                            <span class="cmbiz-feature-icon">

                                <i class="{{ $feature['icon'] }}"
                                   aria-hidden="true"></i>

                            </span>

                            <div>

                                <h3>{{ $feature['title'] }}</h3>

                                <p>{{ $feature['text'] }}</p>

                            </div>

                        </article>

                    @endforeach

                </div>

            </div>

        </div>

    </section>


    {{-- =====================================================
         04. LAUNCH IN THREE SIMPLE STEPS
         ===================================================== --}}

    <section class="cmbiz-section cmbiz-launch"
             aria-labelledby="cmbiz-launch-title">

        <div class="cmbiz-container">

            <header class="cmbiz-heading cmbiz-center">

                <h2 id="cmbiz-launch-title">

                    Launch in 3 simple steps.

                </h2>

                <p>

                    Getting your business website online
                    doesn't have to be complicated.

                </p>

            </header>

            <ol class="cmbiz-launch-grid">

                @foreach ($launchSteps as $step)

                    <li class="cmbiz-step cm-scene-card">
                        @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($step['icon'], $step['title'], 'rocket')])

                        <span class="cmbiz-step-number">

                            {{ $loop->iteration }}

                        </span>

                        <span class="cmbiz-step-icon">

                            <i class="{{ $step['icon'] }}"
                               aria-hidden="true"></i>

                        </span>

                        <div class="cmbiz-step-copy">

                            <h3>{{ $step['title'] }}</h3>

                            <p>{{ $step['text'] }}</p>

                        </div>

                        @unless ($loop->last)

                            <span class="cmbiz-step-arrow"
                                  aria-hidden="true">

                                <i class="fa-solid fa-arrow-right"></i>

                            </span>

                        @endunless

                    </li>

                @endforeach

            </ol>

        </div>

    </section>


    {{-- =====================================================
         05. BUSINESS USE CASES
         ===================================================== --}}

    <section class="cmbiz-section cmbiz-usecases"
             aria-labelledby="cmbiz-usecases-title">

        <div class="cmbiz-container">

            <header class="cmbiz-heading cmbiz-center">

                <h2 id="cmbiz-usecases-title">

                    Perfect for every type of business.

                </h2>

                <p>

                    Flexible, reliable hosting designed for
                    different businesses and teams.

                </p>

            </header>

            <div class="cmbiz-usecase-grid">

                @foreach ($useCases as $case)

                    <article class="cmbiz-usecase-card cm-scene-card">
                        @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($case['icon'], $case['title'])])

                        <span class="cmbiz-usecase-icon">

                            <i class="{{ $case['icon'] }}"
                               aria-hidden="true"></i>

                        </span>

                        <div>

                            <h3>{{ $case['title'] }}</h3>

                            <p>{{ $case['text'] }}</p>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>


    {{-- =====================================================
         06. CUSTOMER TRUST & ASSISTANCE
         ===================================================== --}}

    <section class="cmbiz-section cmbiz-proof"
             aria-labelledby="cmbiz-proof-title">

        <div class="cmbiz-container">

            <div class="cmbiz-proof-grid">

                <div class="cmbiz-proof-main">

                    <div class="cmbiz-proof-copy">

                        <span class="cmbiz-pill">

                            Your Hosting Partner

                        </span>

                        <h2 id="cmbiz-proof-title">

                            Built for growing businesses in India.

                        </h2>

                        <p>

                            Focus on running your business while
                            we help you manage your hosting.

                        </p>

                    </div>


                    {{-- VERIFIED STATS, IF AVAILABLE --}}

                    <div class="cmbiz-proof-stats">

                        @if (!empty($trustStats))

                            @foreach ($trustStats as $stat)

                                <div class="cmbiz-stat">

                                    <i class="{{ $stat['icon'] }}"
                                       aria-hidden="true"></i>

                                    <strong>{{ $stat['value'] }}</strong>

                                    <small>{{ $stat['label'] }}</small>

                                </div>

                            @endforeach

                        @else

                            {{-- No invented statistics --}}

                            <div class="cmbiz-stat">

                                <i class="fa-solid fa-bolt"
                                   aria-hidden="true"></i>

                                <strong>NVMe</strong>

                                <small>Fast storage</small>

                            </div>

                            <div class="cmbiz-stat">

                                <i class="fa-solid fa-shield-halved"
                                   aria-hidden="true"></i>

                                <strong>SSL</strong>

                                <small>Website security</small>

                            </div>

                            <div class="cmbiz-stat">

                                <i class="fa-solid fa-headset"
                                   aria-hidden="true"></i>

                                <strong>Expert</strong>

                                <small>Technical support</small>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- CUSTOMER REVIEW OR SUPPORT CARD --}}

                @if (!empty($testimonial))

                    <figure class="cmbiz-review-card">

                        <i class="fa-solid fa-quote-left cmbiz-quote"
                           aria-hidden="true"></i>

                        <blockquote>

                            {{ $testimonial['quote'] }}

                        </blockquote>

                        <figcaption class="cmbiz-review-author">

                            <span class="cmbiz-review-avatar">

                                <i class="fa-solid fa-user"
                                   aria-hidden="true"></i>

                            </span>

                            <div>

                                <strong>{{ $testimonial['name'] }}</strong>

                                <small>{{ $testimonial['role'] ?? '' }}</small>

                            </div>

                        </figcaption>

                    </figure>

                @else

                    <div class="cmbiz-advice-card cm-scene-card">
                        @include('components.card-scene', ['scene' => 'support'])

                        <span class="cmbiz-advice-icon">

                            <i class="fa-solid fa-headset"
                               aria-hidden="true"></i>

                        </span>

                        <h3>Not sure which plan to choose?</h3>

                        <p>

                            Tell us about your business.
                            Our team can help you choose
                            the right hosting plan.

                        </p>

                        <a href="{{ route('contact') }}">

                            Talk to a Hosting Expert

                            <i class="fa-solid fa-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                    </div>

                @endif

            </div>

        </div>

    </section>


    {{-- =====================================================
         07. EXISTING FAQ COMPONENT
         ===================================================== --}}

    @include('components.faq')


    {{-- =====================================================
         08. FINAL CTA
         ===================================================== --}}

    <section class="cmbiz-final-section">

        <div class="cmbiz-container">

            <div class="cmbiz-final-cta">

                <div class="cmbiz-final-icon">

                    <i class="fa-solid fa-cloud"
                       aria-hidden="true"></i>

                </div>

                <div class="cmbiz-final-copy">

                    <h2>

                        Launch your business website with CloudMate.

                    </h2>

                    <p>

                        Get fast, secure and scalable hosting
                        designed for businesses across India.

                    </p>

                </div>

                <a href="#business-plans"
                   class="cmbiz-btn cmbiz-btn-white">

                    Explore Business Hosting

                    <i class="fa-solid fa-arrow-right"
                       aria-hidden="true"></i>

                </a>

            </div>

        </div>

    </section>

</div>

@endsection