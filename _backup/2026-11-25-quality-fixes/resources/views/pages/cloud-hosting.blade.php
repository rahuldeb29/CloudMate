@extends('layouts.app')

@section('title', 'Cloud Hosting India | Scalable Cloud Infrastructure | CloudMate')

@section('meta_description', 'Flexible cloud hosting for businesses, websites and applications. Explore CloudMate cloud hosting plans built for performance and scalability.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/cloud-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ asset('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    /*
    |--------------------------------------------------------------------------
    | CLOUD HOSTING PLANS
    |--------------------------------------------------------------------------
    | Example pricing and specifications.
    | Replace with actual CloudMate product information.
    */

    $cloudPlans = config('cloudmate.plans.cloud');

    $heroHighlights = [
        [
            'icon' => 'fa-solid fa-bolt',
            'title' => 'NVMe Performance',
            'text' => 'High-speed storage',
        ],
        [
            'icon' => 'fa-solid fa-layer-group',
            'title' => 'Scalable Resources',
            'text' => 'Grow without limits',
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'title' => 'Secure Infrastructure',
            'text' => 'Built for reliability',
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => '24/7 Support',
            'text' => 'Real human assistance',
        ],
    ];

    $trustPoints = [
        ['icon' => 'fa-solid fa-cloud', 'text' => 'Flexible Infrastructure'],
        ['icon' => 'fa-solid fa-bolt', 'text' => 'High Performance'],
        ['icon' => 'fa-solid fa-shield-halved', 'text' => 'Secure & Reliable'],
        ['icon' => 'fa-solid fa-headset', 'text' => 'India-based Support'],
    ];

    $cloudResources = [
        [
            'key' => 'cpu',
            'label' => 'Processor',
            'icon' => 'fa-solid fa-microchip',
            'min' => 2,
            'max' => 16,
            'step' => 2,
            'default' => 4,
            'unit' => 'vCPU',
        ],
        [
            'key' => 'ram',
            'label' => 'Memory',
            'icon' => 'fa-solid fa-memory',
            'min' => 4,
            'max' => 32,
            'step' => 4,
            'default' => 8,
            'unit' => 'GB',
        ],
        [
            'key' => 'storage',
            'label' => 'NVMe SSD Storage',
            'icon' => 'fa-solid fa-database',
            'min' => 60,
            'max' => 480,
            'step' => 60,
            'default' => 120,
            'unit' => 'GB',
        ],
        [
            'key' => 'bandwidth',
            'label' => 'Bandwidth',
            'icon' => 'fa-solid fa-network-wired',
            'min' => 2,
            'max' => 16,
            'step' => 2,
            'default' => 4,
            'unit' => 'TB',
        ],
    ];

    $cloudFeatures = [
        [
            'icon' => 'fa-solid fa-layer-group',
            'title' => 'Flexible Resources',
            'text' => 'Choose computing resources based on your workload.',
        ],
        [
            'icon' => 'fa-solid fa-bolt',
            'title' => 'NVMe SSD Storage',
            'text' => 'Fast storage for responsive websites and applications.',
        ],
        [
            'icon' => 'fa-solid fa-network-wired',
            'title' => 'Cloud Networking',
            'text' => 'Connectivity designed for growing applications.',
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'title' => 'Infrastructure Security',
            'text' => 'Security controls to help protect your workloads.',
        ],
    ];

    $useCases = [
        [
            'icon' => 'fa-solid fa-cart-shopping',
            'title' => 'E-commerce Stores',
            'text' => 'Keep your online store responsive as customer demand grows.',
        ],
        [
            'icon' => 'fa-solid fa-code',
            'title' => 'SaaS Applications',
            'text' => 'Deploy and scale modern software applications.',
        ],
        [
            'icon' => 'fa-solid fa-building',
            'title' => 'Business Websites',
            'text' => 'Host business-critical websites and digital services.',
        ],
        [
            'icon' => 'fa-solid fa-users',
            'title' => 'Developers & Agencies',
            'text' => 'Build, test and manage multiple client projects.',
        ],
    ];

    $bentoCards = [
        [
            'key' => 'performance',
            'number' => '01',
            'category' => 'CLOUD PERFORMANCE',
            'title' => 'Performance that keeps up with your business.',
            'description' => 'Give your applications the computing power they need with fast storage and flexible resources.',
            'features' => [
                'NVMe SSD storage',
                'Flexible CPU and RAM',
                'High-speed connectivity',
            ],
            'image' => 'assets/images/cloud-performance.webp',
            'button' => 'Explore Cloud Plans',
            'url' => '#cloud-plans',
        ],
        [
            'key' => 'security',
            'number' => '02',
            'category' => 'SECURITY & RELIABILITY',
            'title' => 'Secure infrastructure. Greater confidence.',
            'description' => 'Protect your business applications with infrastructure-level security and recovery options.',
            'features' => [
                'Network security',
                'Firewall controls',
                'Backup and recovery options',
            ],
            'image' => 'assets/images/cloud-security.webp',
            'button' => 'Explore Features',
            'url' => '#cloud-infrastructure',
        ],
        [
            'key' => 'scalability',
            'number' => '03',
            'category' => 'BUILT TO SCALE',
            'title' => 'Grow on your terms.',
            'description' => 'Choose more resources as your website, application or business grows.',
            'features' => [
                'Flexible resource allocation',
                'Custom configurations',
                'Room for growing workloads',
            ],
            'image' => 'assets/images/cloud-scalability.webp',
            'button' => 'Configure Your Cloud',
            'url' => '#cloud-configurator',
        ],
        [
            'key' => 'support',
            'number' => '04',
            'category' => 'EXPERT SUPPORT',
            'title' => 'Real people. Real solutions.',
            'description' => 'Get assistance from our technical team when you need help with your cloud hosting.',
            'features' => [
                'Technical assistance',
                'Migration guidance',
                'India-based support',
            ],
            'image' => 'assets/images/cloud-support.webp',
            'button' => 'Talk to an Expert',
            'url' => 'mailto:support@cloudmate.in',
        ],
    ];

    $comparisonRows = [
        ['icon' => 'fa-solid fa-microchip', 'label' => 'vCPU', 'key' => 'cpu', 'unit' => ' vCPU'],
        ['icon' => 'fa-solid fa-memory', 'label' => 'RAM', 'key' => 'ram', 'unit' => ' GB'],
        ['icon' => 'fa-solid fa-database', 'label' => 'NVMe SSD Storage', 'key' => 'storage', 'unit' => ' GB'],
        ['icon' => 'fa-solid fa-network-wired', 'label' => 'Bandwidth', 'key' => 'bandwidth', 'unit' => ' TB'],
    ];

    $checkoutUrl = static function ($plan, $billing = 'monthly') {
        return config(
            'cloudmate.cloud_checkout_urls.' . $plan['key'] . '.' . $billing
        ) ?: 'mailto:support@cloudmate.in?subject=' .
            rawurlencode($plan['name'] . ' - ' . ucfirst($billing) . ' enquiry');
    };
@endphp

@section('content')

<div class="cmcloud" data-pricing data-format="inr">

    {{-- =====================================================
         01. HERO SECTION
         ===================================================== --}}

    <section class="cmcloud-hero">

        <div class="cmcloud-container">

            

            <div class="cmcloud-hero-grid">

                <div class="cmcloud-hero-copy">

                    <span class="cmcloud-eyebrow cmcloud-pill">
                        <span class="cmcloud-status-dot"></span>
                        Cloud Infrastructure for Indian Businesses
                    </span>

                    <h1>
                        Powerful cloud hosting.
                        <span>Built to grow with you.</span>
                    </h1>

                    <p class="cmcloud-hero-description">
                        Run your websites, applications and business
                        workloads on flexible cloud infrastructure
                        designed for performance, security and growth.
                    </p>

                    <div class="cmcloud-hero-highlights">

                        @foreach ($heroHighlights as $item)

                            <div class="cmcloud-highlight">

                                <div class="cmcloud-highlight-icon">
                                    <i class="{{ $item['icon'] }}"
                                       aria-hidden="true"></i>
                                </div>

                                <div>
                                    <strong>{{ $item['title'] }}</strong>
                                    <small>{{ $item['text'] }}</small>
                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="cmcloud-hero-actions">

                        <a href="#cloud-plans"
                           class="cmcloud-btn cmcloud-btn-primary">
                            Explore Cloud Plans
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <a href="mailto:support@cloudmate.in"
                           class="cmcloud-btn cmcloud-btn-outline">
                            Talk to an Expert
                        </a>

                    </div>

                </div>

                {{-- HERO IMAGE --}}

                <div class="cmcloud-hero-visual">

                    {{-- Uses cloud-hero.webp once it's added; until then the shared server illustration --}}
                    @php($cloudHero = collect(['cloud-hero.webp', 'server-stack.webp'])->first(fn ($f) => file_exists(public_path('assets/images/' . $f))))

                    @if ($cloudHero)

                        <img
                            src="{{ asset('assets/images/' . $cloudHero) }}"
                            alt="CloudMate cloud infrastructure dashboard"
                            fetchpriority="high"
                            decoding="async">

                    @endif

                </div>

            </div>

            {{-- TRUST STRIP --}}

            <div class="cmcloud-trust-strip">

                @foreach ($trustPoints as $point)

                    <div class="cmcloud-trust-item">

                        <i class="{{ $point['icon'] }}"
                           aria-hidden="true"></i>

                        <span>{{ $point['text'] }}</span>

                    </div>

                @endforeach

            </div>

        </div>

    </section>


    {{-- =====================================================
         02. PRICING SECTION
         ===================================================== --}}

    <section class="cmcloud-section cmcloud-pricing"
             id="cloud-plans">

        <div class="cmcloud-container">

            <header class="cmcloud-heading cmcloud-center">

                <span class="cmcloud-eyebrow">
                    Cloud Hosting Plans
                </span>

                <h2>The right cloud for every stage of growth.</h2>

                <p>
                    Flexible hosting plans for websites, businesses
                    and demanding applications.
                </p>

            </header>

            {{-- MONTHLY / YEARLY TOGGLE --}}

            <div class="cmcloud-billing-wrap">

                <div class="cmcloud-billing"
                     role="group"
                     aria-label="Cloud plan billing">

                    <button type="button"
                            class="is-active"
                            data-billing-option="monthly"
                            aria-pressed="true">
                        Monthly
                    </button>

                    <button type="button"
                            data-billing-option="yearly"
                            aria-pressed="false">
                        Yearly
                    </button>

                    <span class="cmcloud-saving">
                        Example: Save 20%
                    </span>

                </div>

            </div>

            <div class="cmcloud-plan-grid">

                @foreach ($cloudPlans as $plan)

                    <article
                        class="cmcloud-plan cmcloud-plan-{{ $plan['key'] }}"
                        data-plan-card="{{ $plan['key'] }}"
                        data-monthly="{{ $plan['monthly'] }}"
                        data-yearly="{{ round($plan['monthly'] * 0.8, 2) }}"
                        data-monthly-url="{{ $checkoutUrl($plan, 'monthly') }}"
                        data-yearly-url="{{ $checkoutUrl($plan, 'yearly') }}">

                        <div class="cmcloud-plan-ribbon
                            {{ empty($plan['ribbon']) ? 'is-empty' : '' }}">

                            {{ $plan['ribbon'] }}

                        </div>

                        <div class="cmcloud-plan-body">

                            <div class="cmcloud-plan-header">

                                <div class="cmcloud-plan-title">

                                    <span class="cmcloud-plan-icon">

                                        <i class="{{ $plan['icon'] }}"
                                           aria-hidden="true"></i>

                                    </span>

                                    <h3>{{ $plan['name'] }}</h3>

                                </div>

                                <p>{{ $plan['description'] }}</p>

                            </div>

                            <div class="cmcloud-plan-price">

                                <strong data-plan-price>
                                    ₹{{ number_format($plan['monthly']) }}
                                </strong>

                                <span>/month</span>

                            </div>

                            <span class="cmcloud-billing-label"
                                  data-plan-billing>
                                Billed Monthly
                            </span>

                            <a href="{{ $checkoutUrl($plan) }}"
                               class="cmcloud-btn cmcloud-btn-primary cmcloud-plan-button"
                               data-plan-checkout>

                                Choose {{ str_replace('Cloud ', '', $plan['name']) }}

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                            <div class="cmcloud-divider"></div>

                            <h4>Top Features</h4>

                            <ul class="cmcloud-check-list">

                                @foreach ([
                                    $plan['cpu'] . ' vCPU',
                                    $plan['ram'] . ' GB RAM',
                                    $plan['storage'] . ' GB NVMe SSD Storage',
                                    $plan['bandwidth'] . ' TB Bandwidth',
                                ] as $feature)

                                    <li>
                                        <span class="cmcloud-check">
                                            <i class="fa-solid fa-check"></i>
                                        </span>

                                        {{ $feature }}
                                    </li>

                                @endforeach

                            </ul>

                        </div>

                    </article>

                @endforeach

            </div>

            <p class="cmcloud-price-note">
                <i class="fa-solid fa-circle-info"></i>
                Illustrative plans and pricing. Final specifications,
                taxes and billing terms are confirmed before purchase.
            </p>

            <span class="cmcloud-sr-only"
                  data-billing-announce
                  data-text-monthly="Monthly billing selected. Cloud hosting prices updated."
                  data-text-yearly="Yearly billing selected. Cloud hosting prices updated."
                  aria-live="polite"></span>

        </div>

    </section>


  

    {{-- =====================================================
         04. CLOUD INFRASTRUCTURE
         ===================================================== --}}

    <section class="cmcloud-section cmcloud-infrastructure"
             id="cloud-infrastructure">

        <div class="cmcloud-container">

            <div class="cmcloud-infrastructure-grid">

                <div class="cmcloud-infrastructure-art">

                    @if (file_exists(public_path('assets/images/cloud-infrastructure.webp')))

                        <img
                            src="{{ asset('assets/images/cloud-infrastructure.webp') }}"
                            alt="Cloud computing infrastructure and network architecture"
                            loading="lazy"
                            decoding="async">

                    @endif

                </div>

                <div class="cmcloud-infrastructure-copy">

                    <header class="cmcloud-heading">

                        <span class="cmcloud-eyebrow">
                            Intelligent Cloud Infrastructure
                        </span>

                        <h2>
                            More flexibility.
                            <br>
                            More possibilities.
                        </h2>

                        <p>
                            Modern cloud infrastructure designed to
                            support evolving business requirements
                            and demanding digital workloads.
                        </p>

                    </header>

                    <div class="cmcloud-feature-grid">

                        @foreach ($cloudFeatures as $feature)

                            <article class="cmcloud-feature">

                                <span class="cmcloud-feature-icon">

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

        </div>

    </section>


    {{-- =====================================================
         05. BUSINESS USE CASES
         ===================================================== --}}

    <section class="cmcloud-section cmcloud-usecases">

        <div class="cmcloud-container">

            <header class="cmcloud-heading cmcloud-center">

                <span class="cmcloud-eyebrow">
                    Built for Every Business
                </span>

                <h2>One cloud. Endless possibilities.</h2>

                <p>
                    From your first business website to your next
                    enterprise application.
                </p>

            </header>

            <div class="cmcloud-usecase-grid">

                @foreach ($useCases as $case)

                    <article class="cmcloud-usecase">

                        <span class="cmcloud-usecase-icon">

                            <i class="{{ $case['icon'] }}"
                               aria-hidden="true"></i>

                        </span>

                        <h3>{{ $case['title'] }}</h3>

                        <p>{{ $case['text'] }}</p>

                        <a href="#cloud-plans">
                            Explore Plans
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </article>

                @endforeach

            </div>

        </div>

    </section>


    {{-- =====================================================
         06. WHY CLOUDMATE — BENTO GRID
         ===================================================== --}}

    <section class="cmcloud-section cmcloud-benefits">

        <div class="cmcloud-container">

            <header class="cmcloud-heading cmcloud-center">

                <span class="cmcloud-eyebrow cmcloud-pill">
                    Why CloudMate Cloud Hosting
                </span>

                <h2>Everything your business needs to grow.</h2>

                <p>
                    Performance, flexibility, security and expert
                    support — together in one cloud hosting platform.
                </p>

            </header>

            <div class="cmcloud-bento-grid">

                @foreach ($bentoCards as $card)

                    <article class="cmcloud-bento cmcloud-bento-{{ $card['key'] }}">

                        <div class="cmcloud-bento-copy">

                            <span class="cmcloud-bento-category">
                                {{ $card['number'] }} / {{ $card['category'] }}
                            </span>

                            <h3>{{ $card['title'] }}</h3>

                            <p>{{ $card['description'] }}</p>

                            <ul>

                                @foreach ($card['features'] as $feature)

                                    <li>
                                        <i class="fa-solid fa-check"></i>
                                        {{ $feature }}
                                    </li>

                                @endforeach

                            </ul>

                            <a href="{{ $card['url'] }}"
                               class="cmcloud-bento-button">

                                {{ $card['button'] }}

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>

                        <div class="cmcloud-bento-art">

                            @if (file_exists(public_path($card['image'])))

                                <img
                                    src="{{ asset($card['image']) }}"
                                    alt=""
                                    loading="lazy"
                                    decoding="async">

                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>


    {{-- =====================================================
         07. COMPARE PLANS
         ===================================================== --}}

    <section class="cmcloud-section cmcloud-compare"
             id="cloud-compare">

        <div class="cmcloud-container">

            <header class="cmcloud-heading cmcloud-center">

                <span class="cmcloud-eyebrow cmcloud-pill">
                    Compare Hosting Plans
                </span>

                <h2>Find the right cloud for your business.</h2>

                <p>
                    Compare computing resources and select a cloud
                    hosting plan that suits your workload.
                </p>

            </header>

            <div class="cmcloud-table-wrap"
                 role="region"
                 aria-label="Cloud hosting plan comparison"
                 tabindex="0">

                <table class="cmcloud-table">

                    <colgroup>
                        <col class="cmcloud-col-feature">
                        <col span="4" class="cmcloud-col-plan">
                    </colgroup>

                    <thead>

                        <tr>

                            <th scope="col">Core Features</th>

                            @foreach ($cloudPlans as $plan)

                                <th scope="col"
                                    class="{{ $plan['key'] === 'business'
                                        ? 'is-recommended' : '' }}">

                                    <div class="cmcloud-table-plan">

                                        @if ($plan['key'] === 'business')

                                            <span class="cmcloud-table-badge">
                                                Recommended
                                            </span>

                                        @endif

                                        <strong>{{ $plan['name'] }}</strong>

                                        <small>
                                            {{ $plan['description'] }}
                                        </small>

                                    </div>

                                </th>

                            @endforeach

                        </tr>

                    </thead>

                    <tbody>

                        <tr class="cmcloud-table-price-row">

                            <th scope="row">Starting Price</th>

                            @foreach ($cloudPlans as $plan)

                                <td class="{{ $plan['key'] === 'business'
                                        ? 'is-recommended' : '' }}">

                                    <div class="cmcloud-table-price">

                                        <strong data-compare-price="{{ $plan['key'] }}">
                                            ₹{{ number_format($plan['monthly']) }}
                                        </strong>

                                        <span>/mo</span>

                                    </div>

                                    <small data-billing-text data-text-monthly="Monthly billing"
                                           data-text-yearly="Billed yearly">
                                        Monthly billing
                                    </small>

                                </td>

                            @endforeach

                        </tr>

                        @foreach ($comparisonRows as $row)

                            <tr>

                                <th scope="row">

                                    <div class="cmcloud-table-feature">

                                        <i class="{{ $row['icon'] }}"
                                           aria-hidden="true"></i>

                                        {{ $row['label'] }}

                                    </div>

                                </th>

                                @foreach ($cloudPlans as $plan)

                                    <td class="{{ $plan['key'] === 'business'
                                        ? 'is-recommended' : '' }}">

                                        {{ $plan[$row['key']] . $row['unit'] }}

                                    </td>

                                @endforeach

                            </tr>

                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>

                            <th scope="row">
                                Ready to get started?
                            </th>

                            @foreach ($cloudPlans as $plan)

                                <td class="{{ $plan['key'] === 'business'
                                    ? 'is-recommended' : '' }}">

                                    <a href="{{ $checkoutUrl($plan) }}"
                                       class="cmcloud-table-button
                                       {{ $plan['key'] === 'business'
                                           ? 'is-primary' : '' }}"
                                       data-compare-checkout="{{ $plan['key'] }}">

                                        Choose Plan

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>

                                </td>

                            @endforeach

                        </tr>

                    </tfoot>

                </table>

            </div>

            <p class="cmcloud-mobile-table-note">
                Swipe horizontally to compare all plans.
            </p>

            {{-- SUPPORT STRIP --}}

            <div class="cmcloud-help-strip">

                <div class="cmcloud-help-icon">
                    <i class="fa-solid fa-headset"></i>
                </div>

                <div class="cmcloud-help-copy">

                    <h3>Need help choosing your cloud?</h3>

                    <p>
                        Tell us about your requirements and our team
                        will help you find the right configuration.
                    </p>

                </div>

                <a href="mailto:support@cloudmate.in"
                   class="cmcloud-btn cmcloud-btn-primary">

                    Talk to Our Team

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </section>


    {{-- =====================================================
         08. EXISTING FAQ
         ===================================================== --}}

    @include('components.faq')


    {{-- =====================================================
         09. FINAL CTA
         ===================================================== --}}

    <section class="cmcloud-final-section">

        <div class="cmcloud-container">

            <div class="cmcloud-final-cta">

                <div class="cmcloud-final-icon">

                    <i class="fa-solid fa-cloud"></i>

                </div>

                <div class="cmcloud-final-copy">

                    <h2>Take your business to the cloud.</h2>

                    <p>
                        Build, deploy and grow with CloudMate's
                        flexible cloud hosting solutions.
                    </p>

                </div>

                <a href="#cloud-plans"
                   class="cmcloud-btn cmcloud-btn-white">

                    Get Started with Cloud

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </section>

</div>

@endsection