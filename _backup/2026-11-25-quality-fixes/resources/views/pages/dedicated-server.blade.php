@extends('layouts.app')

@section('title', 'Dedicated Server India | Bare Metal Hosting | CloudMate')
@section('meta_description', 'Explore dedicated bare metal servers in India with Intel and AMD processors, exclusive hardware resources and expert technical support from CloudMate.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/dedicated-server.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/dedicated-server.js') }}" defer></script>
@endpush

@php
    // Server list format is described in config/cloudmate.php
    $servers = config('cloudmate.plans.dedicated');

    // [icon, title, text]
    $trustItems = [
        ['fa-microchip', 'Dedicated Resources', '100% exclusive hardware'],
        ['fa-bolt', 'High-Speed Network', 'Up to 1 Gbps connectivity'],
        ['fa-shield-halved', 'Secure Infrastructure', 'DDoS protection & isolation'],
        ['fa-headset', '24/7 Expert Support', 'Always here to help'],
    ];

    // [icon, title, text, colour theme]
    $features = [
        ['fa-microchip', 'Bare Metal Performance', 'Run demanding applications on exclusive hardware resources.', 'blue'],
        ['fa-shield-halved', 'Security & Reliability', 'Full root access, DDoS protection and isolated infrastructure.', 'green'],
        ['fa-network-wired', 'High-Speed Connectivity', 'Enterprise-grade networking with flexible traffic options.', 'purple'],
        ['fa-headset', 'Expert Support', 'Get help from our technical team whenever you need it.', 'sky'],
    ];

    // [icon, title]
    $useCases = [
        ['fa-building', 'Enterprise Applications'],
        ['fa-window-maximize', 'High-Traffic Websites'],
        ['fa-database', 'Databases & Analytics'],
        ['fa-gamepad', 'Gaming Servers'],
        ['fa-code', 'Software & SaaS'],
        ['fa-layer-group', 'Virtualization & Lab Environments'],
    ];

    // [icon, feature, VPS, cloud, dedicated]
    $comparison = [
        ['fa-microchip', 'Hardware', 'Virtual machine', 'Cloud instance', 'Physical server'],
        ['fa-layer-group', 'Resource allocation', 'Allocated virtual resources', 'Flexible virtual resources', 'Exclusive hardware'],
        ['fa-shield-halved', 'Hardware isolation', 'Virtual isolation', 'Virtual isolation', 'Physical isolation'],
        ['fa-terminal', 'Administrative access', 'Root access', 'Depends on service', 'Full root access'],
        ['fa-sliders', 'Scaling', 'Plan upgrades', 'Flexible cloud scaling', 'Hardware upgrades'],
        ['fa-briefcase', 'Best suited for', 'Growing websites', 'Variable workloads', 'Demanding workloads'],
    ];

    $infraChecks = [
        'Enterprise-grade hardware',
        'High-speed networking',
        'Redundant power & cooling',
        'India-based infrastructure',
    ];

    $heroChecks = ['Exclusive Resources', 'Full Root Access', 'Enterprise Hardware'];

    // Check optional images once, instead of once per table row.
    $hasImage = static fn(string $file): bool => file_exists(public_path("assets/images/{$file}"));
    // First file that exists, so a page-specific image can be dropped in later and take over from the fallback.
    $firstImage = static fn(string ...$files): ?string => collect($files)->first($hasImage);
    $heroImage = $firstImage('dedi-hero.webp', 'cloudmate-server.webp');
    $brandLogos = ['intel' => $hasImage('intel-logo.svg'), 'amd' => $hasImage('amd-logo.svg')];

    // Falls back to an email enquiry until real order URLs are configured.
    $checkoutUrl = static fn(string $id): string =>
        config("cloudmate.dedicated_checkout_urls.{$id}")
        ?: 'mailto:support@cloudmate.in?subject=' . rawurlencode("Dedicated Server Enquiry - {$id}");
@endphp

@section('content')
    <div class="cmdedi">

        {{-- 01. HERO --}}
        <section class="cmdedi-hero">
            <div class="cmdedi-container">


                <div class="cmdedi-hero-grid">
                    <div class="cmdedi-hero-copy">
                        <span class="cmdedi-pill cmdedi-hero-pill">
                            <span class="cmdedi-status-dot"></span>
                            Dedicated Servers
                        </span>

                        <h1>
                            Dedicated power.
                            <span>Uncompromising performance.</span>
                        </h1>

                        <p class="cmdedi-hero-description">
                            Enterprise-grade bare metal servers with exclusive hardware resources,
                            high performance and complete control for demanding applications and
                            high-traffic workloads.
                        </p>

                        <div class="cmdedi-hero-actions">
                            <a href="#dedi-plans" class="cmdedi-btn cmdedi-btn-primary">
                                Explore Servers <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="mailto:support@cloudmate.in" class="cmdedi-btn cmdedi-btn-outline">
                                <i class="fa-solid fa-headset"></i> Talk to an Expert
                            </a>
                        </div>

                        <div class="cmdedi-hero-checks">
                            @foreach ($heroChecks as $check)
                                <span><i class="fa-solid fa-check"></i> {{ $check }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="cmdedi-hero-visual">
                        @if ($heroImage)
                            <img src="{{ asset('assets/images/' . $heroImage) }}"
                                alt="Enterprise-grade dedicated bare metal server hardware" fetchpriority="high"
                                decoding="async">
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- 02. TRUST STRIP --}}
        <div class="cmdedi-trust-section">
            <div class="cmdedi-container">
                <div class="cmdedi-trust-strip">
                    @foreach ($trustItems as [$icon, $title, $text])
                        <div class="cmdedi-trust-item">
                            <span class="cmdedi-trust-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                            <div>
                                <strong>{{ $title }}</strong>
                                <small>{{ $text }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 03. PRICING --}}
        <section class="cmdedi-section cmdedi-pricing" id="dedi-plans">
            <div class="cmdedi-container">

                <header class="cmdedi-heading cmdedi-center">
                    <span class="cmdedi-pill">Dedicated Server Plans</span>
                    <h2>Choose the right dedicated server for your business.</h2>
                    <p>Compare our bare metal server configurations and find the perfect fit for your workload.</p>
                </header>

                {{-- Filters --}}
                <div class="cmdedi-filter-bar">

                    <div class="cmdedi-brand-tabs" role="group" aria-label="Processor brand">
                        @foreach (['all' => 'All Servers', 'intel' => 'Intel', 'amd' => 'AMD Ryzen & EPYC'] as $value => $label)
                            <button type="button" @class(['is-active' => $loop->first]) data-dedi-brand="{{ $value }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <div class="cmdedi-filter">
                        <label for="dedi-ram">Minimum RAM</label>
                        <select id="dedi-ram">
                            <option value="0">All Memory</option>
                            <option value="32">32 GB+</option>
                            <option value="64">64 GB+</option>
                            <option value="128">128 GB+</option>
                        </select>
                    </div>

                    <div class="cmdedi-filter">
                        <label for="dedi-storage">Storage Type</label>
                        <select id="dedi-storage">
                            <option value="all">All Storage</option>
                            <option value="sata">SATA SSD</option>
                            <option value="nvme">NVMe SSD</option>
                        </select>
                    </div>

                    <div class="cmdedi-filter">
                        <label for="dedi-budget">Monthly Budget</label>
                        <select id="dedi-budget">
                            <option value="0">Any Price</option>
                            <option value="10000">Up to ₹10,000</option>
                            <option value="20000">Up to ₹20,000</option>
                            <option value="35000">Up to ₹35,000</option>
                            <option value="55000">Up to ₹55,000</option>
                        </select>
                    </div>

                    <div class="cmdedi-search">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="dedi-search" placeholder="Search processor or server..."
                            aria-label="Search dedicated servers" autocomplete="off">
                    </div>
                </div>

                {{-- Results toolbar --}}
                <div class="cmdedi-results-bar">
                    <span id="dedi-result-count" role="status" aria-live="polite">
                        {{ count($servers) }} server configurations
                    </span>

                    <div class="cmdedi-results-actions">
                        <button type="button" id="dedi-reset" class="cmdedi-reset">
                            <i class="fa-solid fa-rotate-left"></i> Reset Filters
                        </button>

                        <select id="dedi-sort" aria-label="Sort servers">
                            <option value="default">Default Order</option>
                            <option value="price-asc">Price: Low to High</option>
                            <option value="price-desc">Price: High to Low</option>
                            <option value="ram-desc">Highest RAM</option>
                            <option value="cores-desc">Most CPU Cores</option>
                        </select>
                    </div>
                </div>

                {{-- Pricing table --}}
                <div class="cmdedi-table-wrap" role="region" aria-label="Dedicated server plans" tabindex="0">
                    <table class="cmdedi-server-table">
                        <thead>
                            <tr>
                                @foreach (['Server & Processor', 'Cores / Threads', 'Memory', 'Storage', 'Network', 'Location', 'Monthly Price', 'Order'] as $heading)
                                    <th scope="col">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody id="dedi-server-list">
                            @foreach ($servers as [$id, $processor, $cpuSpecs, $ram, $storage, $storageType, $brand, $price])
                                @php
                                    [$cores, $clock] = explode(' @ ', $cpuSpecs, 2);
                                    $storageSize = preg_replace('/ (SATA|NVMe) SSD$/', '', $storage);
                                @endphp

                                <tr class="cmdedi-server-row" data-brand="{{ $brand }}" data-ram="{{ $ram }}"
                                    data-storage="{{ $storageType }}" data-price="{{ $price }}"
                                    data-cores="{{ (int) $cpuSpecs }}" data-order="{{ $loop->index }}"
                                    data-search="{{ "{$id} {$processor} {$cpuSpecs} {$ram} GB {$storage} {$brand}" }}">

                                    <th scope="row">
                                        <div class="cmdedi-server-main">
                                            <span class="cmdedi-brand-logo cmdedi-brand-{{ $brand }}">
                                                @if ($brandLogos[$brand])
                                                    <img src="{{ asset("assets/images/{$brand}-logo.svg") }}"
                                                        alt="{{ strtoupper($brand) }}" loading="lazy">
                                                @else
                                                    {{ $brand === 'intel' ? 'intel' : 'AMD' }}
                                                @endif
                                            </span>

                                            <div class="cmdedi-server-name">
                                                <strong>{{ $id }}</strong>
                                                <small>{{ $processor }}</small>
                                            </div>
                                        </div>
                                    </th>

                                    <td>
                                        <strong class="cmdedi-spec-title">{{ $cores }}</strong>
                                        <small class="cmdedi-spec-subtitle">@ {{ $clock }}</small>
                                    </td>

                                    <td>
                                        <strong class="cmdedi-spec-title">{{ $ram }} GB</strong>
                                        <small class="cmdedi-spec-subtitle">RAM</small>
                                    </td>

                                    <td>
                                        <strong class="cmdedi-spec-title">{{ $storageSize }}</strong>
                                        <small
                                            class="cmdedi-spec-subtitle">{{ $storageType === 'nvme' ? 'NVMe SSD' : 'SATA SSD' }}</small>
                                    </td>

                                    <td>
                                        <strong class="cmdedi-spec-title">1 Gbps</strong>
                                        <small class="cmdedi-spec-subtitle">Unlimited Traffic</small>
                                    </td>

                                    <td>
                                        <span class="cmdedi-location">
                                            <i class="fa-solid fa-location-dot"></i> India
                                        </span>
                                    </td>

                                    <td>
                                        <div class="cmdedi-price">
                                            <strong>₹{{ number_format($price) }}</strong>
                                            <small>/mo</small>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="{{ $checkoutUrl($id) }}" class="cmdedi-order-btn"
                                            aria-label="Enquire about {{ $id }}">
                                            Enquire <i class="fa-solid fa-arrow-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            {{-- No matching results --}}
                            <tr id="dedi-empty-state" hidden>
                                <td colspan="8">
                                    <div class="cmdedi-empty">
                                        <i class="fa-solid fa-server"></i>
                                        <h3>No matching servers found.</h3>
                                        <p>Try adjusting your filters or searching for another processor.</p>
                                        <button type="button" id="dedi-empty-reset" class="cmdedi-btn cmdedi-btn-primary">
                                            Reset Filters
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="cmdedi-table-footer">
                    <p class="cmdedi-price-note">
                        <i class="fa-solid fa-circle-info"></i>
                        Final pricing, applicable taxes and server availability are confirmed before purchase.
                    </p>

                    <button type="button" id="dedi-show-more" class="cmdedi-show-more" aria-expanded="false"
                        aria-controls="dedi-server-list" hidden>
                        <span>View All Servers</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- 04. FEATURE CARDS --}}
        <section class="cmdedi-features-section">
            <div class="cmdedi-container">
                <div class="cmdedi-feature-grid">
                    @foreach ($features as [$icon, $title, $text, $theme])
                        <article class="cmdedi-feature cmdedi-feature-{{ $theme }}">
                            <span class="cmdedi-feature-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                            <div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 05. USE CASES --}}
        <section class="cmdedi-section cmdedi-usecases">
            <div class="cmdedi-container">
                <header class="cmdedi-heading cmdedi-center">
                    <span class="cmdedi-pill">Use Cases</span>
                    <h2>Built for a wide range of demanding workloads.</h2>
                </header>

                <div class="cmdedi-usecase-grid">
                    @foreach ($useCases as [$icon, $title])
                        <article class="cmdedi-usecase">
                            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                            <h3>{{ $title }}</h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 06. INFRASTRUCTURE --}}
        <section class="cmdedi-infrastructure" id="dedi-infrastructure">
            <div class="cmdedi-container">
                <div class="cmdedi-infrastructure-grid">

                    <div class="cmdedi-infrastructure-copy">
                        <span class="cmdedi-pill">Our Infrastructure</span>
                        <h2>A reliable infrastructure for your business-critical workloads.</h2>
                        <p>
                            Our dedicated servers are built around enterprise-grade hardware,
                            high-speed connectivity and reliable infrastructure for demanding
                            business applications.
                        </p>

                        <div class="cmdedi-infrastructure-checks">
                            @foreach ($infraChecks as $check)
                                <span><i class="fa-solid fa-check"></i> {{ $check }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="cmdedi-infrastructure-visual">
                        @if ($hasImage('dedi-infrastructure.webp'))
                            <img src="{{ asset('assets/images/dedi-infrastructure.webp') }}"
                                alt="Enterprise server racks inside a data centre" loading="lazy" decoding="async">
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- 07. COMPARISON --}}
        <section class="cmdedi-section cmdedi-comparison">
            <div class="cmdedi-container">
                <header class="cmdedi-heading cmdedi-center">
                    <span class="cmdedi-pill">Comparison</span>
                    <h2>Dedicated Server vs VPS vs Cloud Hosting</h2>
                    <p>See how dedicated servers compare with VPS and cloud hosting.</p>
                </header>

                <div class="cmdedi-compare-wrap" role="region" aria-label="Hosting comparison" tabindex="0">
                    <table class="cmdedi-compare-table">
                        <thead>
                            <tr>
                                <th scope="col">Feature</th>
                                <th scope="col">VPS Hosting</th>
                                <th scope="col">Cloud Hosting</th>
                                <th scope="col" class="cmdedi-recommended">Dedicated Server</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($comparison as [$icon, $feature, $vps, $cloud, $dedicated])
                                <tr>
                                    <th scope="row">
                                        <span class="cmdedi-compare-feature">
                                            <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                                            {{ $feature }}
                                        </span>
                                    </th>
                                    <td>{{ $vps }}</td>
                                    <td>{{ $cloud }}</td>
                                    <td class="cmdedi-recommended">{{ $dedicated }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- 08. FAQ --}}
        @include('components.faq')

        {{-- 09. FINAL CTA --}}
        <section class="cmdedi-final-section">
            <div class="cmdedi-container">
                <div class="cmdedi-final-cta">
                    <div class="cmdedi-final-icon"><i class="fa-solid fa-server"></i></div>

                    <div class="cmdedi-final-copy">
                        <h2>Ready to deploy your dedicated server?</h2>
                        <p>Get enterprise-grade hardware, high performance and expert support from CloudMate.</p>
                    </div>

                    <a href="mailto:support@cloudmate.in" class="cmdedi-btn cmdedi-btn-white">
                        Talk to an Expert <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

    </div>
@endsection