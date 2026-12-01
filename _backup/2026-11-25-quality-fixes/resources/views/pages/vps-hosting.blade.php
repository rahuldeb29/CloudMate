@extends('layouts.app')

@section('title', 'VPS Hosting India | High Performance Virtual Servers | CloudMate')

@section('meta_description', 'Powerful VPS hosting for Indian businesses, developers and growing applications. Explore scalable virtual servers with NVMe SSD storage and full root access.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/vps-hosting.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle + custom VPS estimator (reads the data-* hooks below). --}}
    <script src="{{ asset('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    // ── Page data ────────────────────────────────────────────────────────────────
    // Everything you are likely to edit lives here; the markup below only loops over it.

    // Illustrative plans: confirm pricing and specs before publishing.
    // 'price' = monthly, 'yearly_price' = per-month rate when billed yearly.
    $plans = config('cloudmate.plans.vps');

    // Checkout link per plan and billing period. Falls back to an enquiry email until
    // cloudmate.vps_checkout_urls.{plan}.{monthly|yearly} is configured.
    $checkoutUrl = fn(array $plan, string $billing): string => config('cloudmate.vps_checkout_urls.' . $plan['key'] . '.' . $billing)
        ?: 'mailto:support@cloudmate.in?subject=' . rawurlencode($plan['name'] . ' - ' . ucfirst($billing) . ' enquiry');

    $plans = array_map(fn(array $plan): array => $plan + [
        'monthly_url' => $checkoutUrl($plan, 'monthly'),
        'yearly_url' => $checkoutUrl($plan, 'yearly'),
        'features' => [$plan['cpu'], $plan['ram'] . ' RAM', $plan['storage'] . ' NVMe SSD Storage', $plan['bandwidth'] . ' Bandwidth', 'Full Root Access'],
    ], $plans);

    // Renders an image only when the file exists; the layout simply collapses without it.
    $image = fn(string $file, string $alt, bool $priority = false): string => file_exists(public_path('assets/images/' . $file))
        ? '<img src="' . e(asset('assets/images/' . rawurlencode($file))) . '" alt="' . e($alt) . '"' . ($priority ? ' fetchpriority="high"' : ' loading="lazy"') . ' decoding="async">'
        : '';

    $heroHighlights = [
        ['cpu', 'NVMe SSD', 'Blazing-fast storage'],
        ['sliders', 'Full Root Access', 'Complete control'],
        ['layers', 'Scalable Resources', 'Upgrade as you grow'],
        ['headset', '24/7 Support', 'Expert assistance'],
    ];

    $trustPoints = [['bolt', 'High Performance'], ['shield', 'Secure & Reliable'], ['scale', 'Flexible & Scalable'], ['headset', 'India-based Support']];

    $features = [
        ['bolt', 'NVMe SSD Storage', 'Ultra-fast storage designed for responsive applications and better performance.'],
        ['terminal', 'Full Root Access', 'Complete control to install, configure and run your own applications.'],
        ['shield', 'Built-in Security', 'Help protect your infrastructure with network-level security and firewall controls.'],
        ['layers', 'Scalable Resources', 'Upgrade CPU, RAM and storage as your business and workloads grow.'],
        ['database', 'Snapshots & Backups', 'Protect your important data and simplify recovery when needed.'],
        ['headset', 'Expert Support', 'Get assistance from our technical support team whenever you need it.'],
    ];

    $useCases = [
        ['laptop', 'Business Applications', 'Host internal tools, CRM platforms, databases and custom business applications.'],
        ['cart', 'E-commerce Websites', 'Give your online store the performance and control it needs to grow.'],
        ['code', 'Developers & Agencies', 'A flexible environment for development, staging and application deployment.'],
        ['users', 'Hosting Agencies', 'Run and manage multiple client projects on isolated virtual servers.'],
    ];

    // Comparison rows: [icon, label, plan field to show | true for "included"].
    $comparison = [
        ['cpu', 'vCPU', 'cpu'],
        ['memory', 'RAM', 'ram'],
        ['server', 'NVMe SSD Storage', 'storage'],
        ['network', 'Bandwidth', 'bandwidth'],
        ['terminal', 'Full Root Access', true],
        ['database', 'Snapshots & Backups', true],
        ['shield', 'DDoS Protection', true],
        ['headset', '24/7 Support', true],
    ];

    // Custom VPS configurator
    $configResources = [
        ['key' => 'cpu', 'label' => 'Processor', 'icon' => 'cpu', 'min' => 1, 'max' => 16, 'step' => 1, 'default' => 4, 'unit' => 'vCPU'],
        ['key' => 'ram', 'label' => 'Memory', 'icon' => 'memory', 'min' => 2, 'max' => 32, 'step' => 2, 'default' => 8, 'unit' => 'GB'],
        ['key' => 'storage', 'label' => 'NVMe SSD Storage', 'icon' => 'database', 'min' => 50, 'max' => 500, 'step' => 50, 'default' => 200, 'unit' => 'GB'],
        ['key' => 'bandwidth', 'label' => 'Bandwidth', 'icon' => 'scale', 'min' => 1, 'max' => 8, 'step' => 1, 'default' => 4, 'unit' => 'TB'],
    ];

    $configSystems = [
        ['Ubuntu', 'fa-brands fa-ubuntu', '#e95420'],
        ['Debian', 'fa-brands fa-linux', '#d70a53'],
        ['AlmaLinux', 'fa-brands fa-linux', '#1688d4'],
        ['Windows', 'fa-brands fa-windows', '#0878d4'],
    ];

    // Operating-system strip. Confirm the available options with CloudMate.
    $osLogos = [
        'Ubuntu' => '<circle cx="20" cy="20" r="19" fill="#e95420"/><circle cx="20" cy="20" r="10" fill="none" stroke="#fff" stroke-width="2.5"/><g fill="#fff" stroke="#e95420" stroke-width="2"><circle cx="8" cy="20" r="4"/><circle cx="26" cy="9" r="4"/><circle cx="26" cy="31" r="4"/></g>',
        'Debian' => '<path d="M27 28C12 35 5 16 16 8C30-1 39 18 28 23C18 29 12 17 21 13C29 10 31 20 24 20" fill="none" stroke="#d70a53" stroke-width="3" stroke-linecap="round"/>',
        'AlmaLinux' => '<g fill="none" stroke-width="5" stroke-linecap="round"><path d="M20 5c12 0 15 12 7 15" stroke="#eb4d4b"/><path d="M35 20c0 12-12 15-15 7" stroke="#f1b933"/><path d="M20 35C8 35 5 23 13 20" stroke="#1688d4"/><path d="M5 20C5 8 17 5 20 13" stroke="#36bda8"/></g>',
        'Rocky Linux' => '<circle cx="20" cy="20" r="19" fill="#10b981"/><path d="m6 29 16-17 13 13" fill="none" stroke="#fff" stroke-width="6" stroke-linejoin="round"/>',
        'Windows' => '<path d="M2 7 18 5v14H2ZM21 5 38 2v17H21ZM2 22h16v14L2 34ZM21 22h17v16l-17-2Z" fill="#0878d4"/>',
    ];

    // UI icons (24×24 grid), drawn once in the sprite and reused with <use>.
    $svgIcons = [
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'minus' => '<path d="M6 12h12"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7h.01"/>',
        'bolt' => '<path d="m13 2-9 12h7l-1 8 10-13h-7V2Z"/>',
        'layers' => '<path d="m12 3 10 5-10 5L2 8l10-5Z"/><path d="m2 12 10 5 10-5M2 16l10 5 10-5"/>',
        'cpu' => '<rect x="5" y="5" width="14" height="14" rx="2"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 2v3M15 2v3M9 19v3M15 19v3M2 9h3M2 15h3M19 9h3M19 15h3"/>',
        'memory' => '<rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 9v5M10 9v5M14 9v5M18 9v5M6 18v3M10 18v3M14 18v3M18 18v3"/>',
        'server' => '<rect x="3" y="3" width="18" height="7" rx="2"/><rect x="3" y="14" width="18" height="7" rx="2"/><path d="M7 6.5h.01M7 17.5h.01M11 6.5h6M11 17.5h6"/>',
        'database' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 4 18 4 18 0V5M3 12c0 4 18 4 18 0"/>',
        'shield' => '<path d="m12 2 9 4v6c0 5-4 8-9 10-5-2-9-5-9-10V6l9-4Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
        'sliders' => '<path d="M4 6h5m4 0h7M4 12h9m4 0h3M4 18h3m4 0h9"/><circle cx="11" cy="6" r="2"/><circle cx="15" cy="12" r="2"/><circle cx="9" cy="18" r="2"/>',
        'headset' => '<path d="M3 14v-3a9 9 0 0 1 18 0v3"/><rect x="2" y="12" width="5" height="7" rx="2"/><rect x="17" y="12" width="5" height="7" rx="2"/><path d="M19 19c0 3-4 3-7 3"/>',
        'scale' => '<path d="M8 3v18M4 7l4-4 4 4M16 21V3m-4 14 4 4 4-4"/>',
        'terminal' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="m7 9 3 3-3 3m6 0h4"/>',
        'code' => '<path d="m8 6-6 6 6 6m8-12 6 6-6 6M14 3l-4 18"/>',
        'laptop' => '<rect x="4" y="3" width="16" height="13" rx="2"/><path d="m4 16-2 5h20l-2-5"/>',
        'cart' => '<path d="M2 3h3l3 13h11l3-10H6"/><circle cx="9" cy="21" r="1"/><circle cx="18" cy="21" r="1"/>',
        'users' => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-3a7 7 0 0 1 14 0v3M16 3a4 4 0 0 1 0 8M22 21v-3a7 7 0 0 0-4-6"/>',
        'network' => '<rect x="9" y="2" width="6" height="6" rx="1"/><rect x="2" y="16" width="6" height="6" rx="1"/><rect x="16" y="16" width="6" height="6" rx="1"/><path d="M12 8v4M5 16v-4h14v4"/>',
    ];

    $icon = fn(string $name): string => '<svg class="cmvps-icon" aria-hidden="true" focusable="false"><use href="#cmvps-i-' . e($name) . '"/></svg>';
@endphp

@section('content')
    <div class="cmvps" data-pricing data-format="inr">

        <svg class="cmvps-sprite" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            @foreach ($svgIcons as $name => $paths)
                <symbol id="cmvps-i-{{ $name }}" viewBox="0 0 24 24">{!! $paths !!}</symbol>
            @endforeach
        </svg>

        {{-- ── Hero ── --}}
        <section class="cmvps-hero" aria-labelledby="cmvps-hero-title">
            <div class="cmvps-container">
                <div class="cmvps-hero-grid">
                    <div class="cmvps-hero-copy">
                        <span class="cmvps-eyebrow">VPS Hosting</span>

                        <h1 id="cmvps-hero-title">Powerful VPS hosting. <span>Complete control.</span></h1>

                        <p class="cmvps-hero-description">
                            Get dedicated virtual resources, full root access and the flexibility to run your applications
                            the way you want.
                        </p>

                        <div class="cmvps-hero-highlights">
                            @foreach ($heroHighlights as [$name, $title, $text])
                                <div class="cmvps-highlight">
                                    <span class="cmvps-highlight-icon">{!! $icon($name) !!}</span>
                                    <div><strong>{{ $title }}</strong><small>{{ $text }}</small></div>
                                </div>
                            @endforeach
                        </div>

                        <a href="#cmvps-plans" class="cmvps-btn cmvps-btn-primary cmvps-hero-cta">Deploy a VPS
                            {!! $icon('arrow') !!}</a>
                    </div>

                    <div class="cmvps-hero-visual">
                        {!! $image('vps-dashboard-hero.webp', 'CloudMate VPS server management dashboard', true) !!}</div>
                </div>

                <div class="cmvps-trust-strip">
                    @foreach ($trustPoints as [$name, $title])
                        <div class="cmvps-trust-item">{!! $icon($name) !!}<span>{{ $title }}</span></div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── Pricing ──
        pricing.js swaps prices and links using the data-* attributes on each card. --}}
        <section class="cmvps-section cmvps-pricing" id="cmvps-plans" aria-labelledby="cmvps-pricing-title">
            <div class="cmvps-container">
                <header class="cmvps-heading cmvps-heading-center">
                    <h2 id="cmvps-pricing-title">Choose the perfect VPS for your needs.</h2>
                    <p>High-performance virtual servers with dedicated resources and full control.</p>
                </header>

                <div class="cmvps-billing-wrapper">
                    <div class="cmvps-billing-toggle" role="group" aria-label="Billing period">
                        <button type="button" class="cmvps-billing-option is-active" data-billing-option="monthly"
                            aria-pressed="true">Monthly</button>
                        <button type="button" class="cmvps-billing-option" data-billing-option="yearly"
                            aria-pressed="false">Yearly</button>
                        <span class="cmvps-saving-badge">Save 20%</span>
                    </div>
                </div>

                <div class="cmvps-plan-grid">
                    @foreach ($plans as $plan)
                        <article
                            class="cmvps-plan-card cmvps-plan-{{ $plan['key'] }} {{ $plan['popular'] ? 'is-popular' : '' }}"
                            data-plan-card="{{ $plan['key'] }}" data-monthly="{{ $plan['price'] }}"
                            data-yearly="{{ $plan['yearly_price'] }}" data-monthly-url="{{ $plan['monthly_url'] }}"
                            data-yearly-url="{{ $plan['yearly_url'] }}">

                            <div class="cmvps-plan-ribbon {{ $plan['ribbon'] === '' ? 'is-empty' : '' }}">{{ $plan['ribbon'] }}
                            </div>

                            <div class="cmvps-plan-body">
                                <div class="cmvps-plan-header">
                                    <div class="cmvps-plan-title">
                                        <span class="cmvps-plan-icon">{!! $icon($plan['icon']) !!}</span>
                                        <h3>{{ $plan['name'] }}</h3>
                                    </div>
                                    <p>{{ $plan['description'] }}</p>
                                </div>

                                <div class="cmvps-price">
                                    <strong data-plan-price>₹{{ number_format($plan['price']) }}</strong>
                                    <span>/month</span>
                                </div>

                                <div class="cmvps-billing-label" data-plan-billing>Billed Monthly</div>

                                <a href="{{ $plan['monthly_url'] }}" class="cmvps-btn cmvps-btn-primary cmvps-plan-button"
                                    data-plan-checkout>
                                    Choose {{ str_replace('VPS ', '', $plan['name']) }} {!! $icon('arrow') !!}
                                </a>

                                <div class="cmvps-plan-divider"></div>

                                <h4 class="cmvps-plan-feature-heading">Top Features</h4>
                                <ul class="cmvps-plan-features">
                                    @foreach ($plan['features'] as $feature)
                                        <li><span class="cmvps-plan-check">{!! $icon('check') !!}</span><span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="cmvps-tax-note">
                    {!! $icon('info') !!}
                    <span>Illustrative plans and pricing. Final prices, taxes and billing terms are confirmed at
                        checkout.</span>
                </p>

                <span class="cmvps-sr-only" aria-live="polite" data-billing-announce
                    data-text-monthly="Monthly billing selected. All VPS prices updated."
                    data-text-yearly="Yearly billing selected. All VPS prices updated."></span>
            </div>
        </section>

        {{-- ── Custom VPS configurator ──
        pricing.js reads the data-config-* attributes; rates and enquiry text are in config/cloudmate.php. --}}
        @php $vpsConfigurator = config('cloudmate.configurators.vps'); @endphp
        <section class="cmvps-config-section" id="cmvps-custom" aria-labelledby="cmvps-config-title"
            data-configurator data-base-price="{{ $vpsConfigurator['base_price'] }}"
            data-rate-cpu="{{ $vpsConfigurator['cpu'] }}" data-rate-ram="{{ $vpsConfigurator['ram'] }}"
            data-rate-storage="{{ $vpsConfigurator['storage'] }}" data-rate-bandwidth="{{ $vpsConfigurator['bandwidth'] }}"
            data-yearly-discount="{{ $vpsConfigurator['yearly_discount'] }}"
            data-enquiry-email="{{ $vpsConfigurator['enquiry_email'] }}"
            data-enquiry-subject="{{ $vpsConfigurator['enquiry_subject'] }}"
            data-enquiry-lines="{{ json_encode($vpsConfigurator['enquiry_lines']) }}">
            <div class="cmvps-container">
                <div class="cmvps-config-layout">

                    {{-- Intro + image --}}
                    <div class="cmvps-config-intro">
                        <span class="cmvps-config-eyebrow">Custom VPS</span>
                        <h2 id="cmvps-config-title">Build your own VPS with exact resources.</h2>
                        <p>
                            Need a different configuration? Create a custom VPS tailored to your project requirements
                            with flexible resources, operating systems and billing options.
                        </p>
                        <div class="cmvps-config-art">
                            {!! $image('server-stack.webp', 'CloudMate custom virtual server infrastructure') !!}</div>
                    </div>

                    {{-- Resource sliders + operating system --}}
                    <div class="cmvps-config-controls">
                        <h3>Configure your VPS</h3>
                        <p class="cmvps-config-subtitle">Select the resources your application needs.</p>

                        <div class="cmvps-config-resources">
                            @foreach ($configResources as $resource)
                                <div class="cmvps-config-resource">
                                    <div class="cmvps-config-resource-header">
                                        <label for="cmvps-config-{{ $resource['key'] }}">
                                            <span class="cmvps-config-resource-icon">{!! $icon($resource['icon']) !!}</span>
                                            {{ $resource['label'] }}
                                        </label>

                                        <output class="cmvps-config-value" for="cmvps-config-{{ $resource['key'] }}"
                                            data-config-output="{{ $resource['key'] }}">
                                            {{ $resource['default'] }} {{ $resource['unit'] }}
                                        </output>
                                    </div>

                                    <div class="cmvps-config-slider-wrap">
                                        <input type="range" class="cmvps-config-slider" id="cmvps-config-{{ $resource['key'] }}"
                                            min="{{ $resource['min'] }}" max="{{ $resource['max'] }}"
                                            step="{{ $resource['step'] }}" value="{{ $resource['default'] }}"
                                            data-config-resource="{{ $resource['key'] }}" data-unit="{{ $resource['unit'] }}"
                                            style="--progress: {{ (($resource['default'] - $resource['min']) / ($resource['max'] - $resource['min'])) * 100 }}%;">

                                        <div class="cmvps-config-range-labels">
                                            <span>{{ $resource['min'] }} {{ $resource['unit'] }}</span>
                                            <span>{{ $resource['max'] }} {{ $resource['unit'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <fieldset class="cmvps-config-os">
                            <legend>Operating System</legend>

                            <div class="cmvps-config-os-grid">
                                @foreach ($configSystems as [$name, $faIcon, $color])
                                    <label class="cmvps-config-os-option">
                                        <input type="radio" name="cmvps-custom-os" value="{{ $name }}" data-config-os
                                            @checked($loop->first)>
                                        <span class="cmvps-config-os-card">
                                            <i class="{{ $faIcon }}" style="color: {{ $color }}" aria-hidden="true"></i>
                                            <strong>{{ $name }}</strong>
                                            <span class="cmvps-config-os-check">{!! $icon('check') !!}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>

                    {{-- Live price summary --}}
                    <aside class="cmvps-config-summary">
                        <h3>Estimated Price</h3>
                        <p class="cmvps-config-summary-description">Your selected VPS configuration.</p>

                        <div class="cmvps-config-billing" role="group" aria-label="Custom VPS billing period">
                            <button type="button" class="cmvps-config-billing-btn is-active" data-config-billing="monthly"
                                aria-pressed="true">Monthly</button>
                            <button type="button" class="cmvps-config-billing-btn" data-config-billing="yearly"
                                aria-pressed="false">Yearly</button>
                        </div>

                        <div class="cmvps-config-savings"><span>20% less with yearly billing (example)</span></div>

                        <div class="cmvps-config-price-area">
                            <div class="cmvps-config-price" aria-live="polite">
                                <strong id="cmvps-config-price" data-config-price>₹1,699</strong>
                                <span>/month</span>
                            </div>
                            <small id="cmvps-config-billing-note" data-config-note data-text-monthly="Estimated {total} billed monthly"
                                data-text-yearly="Estimated {total} billed yearly">Estimated monthly billing</small>
                        </div>

                        <div class="cmvps-config-divider"></div>

                        <ul class="cmvps-config-summary-list">
                            <li>{!! $icon('cpu') !!}<span data-config-summary="{cpu} vCPU">4 vCPU</span></li>
                            <li>{!! $icon('memory') !!}<span data-config-summary="{ram} GB RAM">8 GB RAM</span></li>
                            <li>{!! $icon('database') !!}<span data-config-summary="{storage} GB NVMe SSD">200 GB NVMe SSD</span></li>
                            <li>{!! $icon('network') !!}<span data-config-summary="{bandwidth} TB Bandwidth">4 TB Bandwidth</span></li>
                            <li>{!! $icon('terminal') !!}<span data-config-summary="{os}">Ubuntu</span></li>
                            <li>{!! $icon('check') !!}<span>Full Root Access</span></li>
                        </ul>

                        <a href="mailto:support@cloudmate.in?subject=Custom%20VPS%20Enquiry" class="cmvps-config-deploy"
                            id="cmvps-config-deploy" data-config-enquiry>
                            Request Custom VPS {!! $icon('arrow') !!}
                        </a>

                        <p class="cmvps-config-price-note">
                            Illustrative estimate. Final pricing, GST, OS licensing and resource availability are confirmed
                            before purchase.
                        </p>
                    </aside>
                </div>
            </div>
        </section>

        {{-- ── Operating systems ── --}}
        <section class="cmvps-os-section" aria-labelledby="cmvps-os-title">
            <div class="cmvps-container">
                <div class="cmvps-os-strip">
                    <div class="cmvps-os-heading">
                        <h2 id="cmvps-os-title">Choose your <span>Operating System</span></h2>
                    </div>

                    <div class="cmvps-os-grid">
                        @foreach ($osLogos as $name => $svg)
                            <div class="cmvps-os-item">
                                <span class="cmvps-os-logo"><svg viewBox="0 0 40 40"
                                        aria-hidden="true">{!! $svg !!}</svg></span>
                                <strong>{{ $name }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="cmvps-os-note">Operating system availability and licensing depend on your selected server
                    configuration.</p>
            </div>
        </section>

        {{-- ── Features ── --}}
        <section class="cmvps-section cmvps-features-section" aria-labelledby="cmvps-features-title">
            <div class="cmvps-container cmvps-features-grid">
                <div class="cmvps-features-visual">
                    {!! $image('server-stack.webp', 'High-performance CloudMate VPS infrastructure') !!}</div>

                <div class="cmvps-features-copy">
                    <header class="cmvps-heading">
                        <span class="cmvps-eyebrow">Everything You Need</span>
                        <h2 id="cmvps-features-title">Enterprise-grade features for your applications.</h2>
                        <p>A powerful, flexible and secure VPS platform built for performance and growth.</p>
                    </header>

                    <div class="cmvps-feature-card-grid">
                        @foreach ($features as [$name, $title, $text])
                            <article class="cmvps-feature-card">
                                <span class="cmvps-feature-icon">{!! $icon($name) !!}</span>
                                <div>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $text }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ── Use cases ── --}}
        <section class="cmvps-section cmvps-usecases" aria-labelledby="cmvps-usecases-title">
            <div class="cmvps-container">
                <header class="cmvps-heading cmvps-heading-center">
                    <h2 id="cmvps-usecases-title">Perfect for a wide range of use cases.</h2>
                    <p>Run anything from business websites to custom applications with confidence.</p>
                </header>

                <div class="cmvps-usecase-grid">
                    @foreach ($useCases as [$name, $title, $text])
                        <article class="cmvps-usecase">
                            <span class="cmvps-usecase-icon">{!! $icon($name) !!}</span>
                            <div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ── Plan comparison ── --}}
        <section class="cmvps-section cmvps-comparison" id="cmvps-compare" aria-labelledby="cmvps-compare-title">
            <div class="cmvps-container cmvps-comparison-layout">

                <header class="cmvps-heading cmvps-compare-intro">
                    <span class="cmvps-eyebrow">Compare Plans</span>
                    <h2 id="cmvps-compare-title">Compare VPS plans at a glance.</h2>
                    <p>See what's included in each VPS plan and choose the right one for your project.</p>
                    <a href="#cmvps-plans" class="cmvps-text-link">Explore VPS Plans {!! $icon('arrow') !!}</a>
                </header>

                <div class="cmvps-table-wrapper">
                    <div class="cmvps-table-scroll" role="region" aria-label="VPS plan comparison" tabindex="0">
                        <table class="cmvps-compare-table">
                            <colgroup>
                                <col class="cmvps-feature-column">
                                @foreach ($plans as $plan)
                                    <col class="cmvps-plan-column">
                                @endforeach
                            </colgroup>

                            <thead>
                                <tr>
                                    <th scope="col">Features</th>
                                    @foreach ($plans as $plan)
                                        <th scope="col" class="{{ $plan['popular'] ? 'cmvps-recommended-column' : '' }}">
                                            @if ($plan['popular'])<span class="cmvps-table-badge">Recommended</span>@endif
                                            <strong>{{ $plan['name'] }}</strong>
                                            <small
                                                data-compare-price="{{ $plan['key'] }}" data-suffix="/mo"
                                                data-title-monthly="Billed monthly"
                                                data-title-yearly="Monthly equivalent, billed yearly">₹{{ number_format($plan['price']) }}/mo</small>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($comparison as [$name, $label, $source])
                                    <tr>
                                        <th scope="row">
                                            <div class="cmvps-table-feature">{!! $icon($name) !!}<span>{{ $label }}</span></div>
                                        </th>
                                        @foreach ($plans as $plan)
                                            @php $value = is_string($source) ? $plan[$source] : $source; @endphp
                                            <td class="{{ $plan['popular'] ? 'cmvps-recommended-column' : '' }}">
                                                @if ($value === true)
                                                    <span class="cmvps-table-check" role="img"
                                                        aria-label="Included">{!! $icon('check') !!}</span>
                                                @elseif ($value === false)
                                                    <span class="cmvps-table-minus" role="img"
                                                        aria-label="Not included">{!! $icon('minus') !!}</span>
                                                @else
                                                    {{ $value }}
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th scope="row">Choose your plan</th>
                                    @foreach ($plans as $plan)
                                        <td class="{{ $plan['popular'] ? 'cmvps-recommended-column' : '' }}">
                                            <a href="{{ $plan['monthly_url'] }}"
                                                class="cmvps-table-button {{ $plan['popular'] ? 'is-primary' : '' }}"
                                                data-compare-checkout="{{ $plan['key'] }}">
                                                Get Started {!! $icon('arrow') !!}
                                            </a>
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <p class="cmvps-table-scroll-hint">Swipe horizontally to compare all plans.</p>
                </div>
            </div>
        </section>

        {{-- ── FAQ ── --}}
        @include('components.faq')

        {{-- ── Final call to action ── --}}
        <section class="cmvps-final-section">
            <div class="cmvps-container">
                <div class="cmvps-final-cta">
                    <div class="cmvps-final-art" aria-hidden="true">{!! $icon('layers') !!}</div>

                    <div class="cmvps-final-copy">
                        <h2>Deploy your next project with CloudMate.</h2>
                        <p>Powerful, secure and scalable VPS hosting for your next big idea.</p>
                    </div>

                    <a href="#cmvps-plans" class="cmvps-btn cmvps-btn-white">Get Started with VPS {!! $icon('arrow') !!}</a>
                </div>
            </div>
        </section>

    </div>
@endsection