@extends('layouts.app')

{{--
| PAGE: Cloud Servers
| URL:  /cloud-servers   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Plans and prices ..... config/cloudmate.php "cloud_servers"
|   Section text ......... config/pages.php "cloud_servers"
|   Server builder ....... components/sig-cloud-builder.blade.php
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|   Plan cards ........... components/plan-card.blade.php (styles: assets/css/plan-card.css)
|   Google price data .... components/schema-offers.blade.php (structured data, not visible)
|   Number strip ......... components/stat-strip.blade.php (works out its numbers from config)
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Cloud Servers India | NVMe, 1 Gbps, DDoS Protected | CloudMate')
@section('meta_description', 'High-performance unmanaged cloud servers from ₹944/month: NVMe SSD, DDR4 RAM, a guaranteed 1 Gbps port, 20 TB traffic, free IPv6 and DDoS protection.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@php
    // Plans and specs: config/cloudmate.php ('cloud_servers', from www.cloudmate.in/cloud). Copy: config/pages.php ('cloud_servers').
    $servers = config('cloudmate.cloud_servers');
    $copy = config('pages.cloud_servers');
    $cartUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/cart.php?a=add&pid=';
    $inr = static fn (float $amount): string => '₹' . number_format($amount, 2);
    $accents = ['default', 'wildcard', 'business', 'extended'];
@endphp

@push('seo')
    @include('components.schema-offers', ['name' => 'Cloud Servers', 'prices' => array_column($servers['plans'], 'price')])
@endpush

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO --}}
        <section class="cmds-hero cmco-hero" aria-labelledby="cmco-cs-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">Cloud Servers</span>

                        <h1 id="cmco-cs-title">Cloud servers <span>with full control.</span></h1>

                        <p class="cmds-hero-description">
                            High-performance, unmanaged cloud instances with NVMe SSD storage, DDR4 memory and a guaranteed
                            1 Gbps port. From {{ $inr(min(array_column($servers['plans'], 'price'))) }}/month.
                        </p>

                        <div class="cmds-hero-highlights">
                            @foreach ($copy['hero_highlights'] as [$icon, $title, $text])
                                <div class="cmds-highlight">
                                    <span class="cmds-highlight-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                                    <div><strong>{{ $title }}</strong><small>{{ $text }}</small></div>
                                </div>
                            @endforeach
                        </div>

                        <div class="cmds-hero-actions">
                            <a href="#cmco-cs-plans" class="cmds-btn cmds-btn-primary">
                                View Cloud Servers <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('compare-plans') }}" class="cmds-btn cmds-btn-outline">Compare Plans</a>
                        </div>
                    </div>

                    {{-- Illustration: a running cloud instance (HTML/CSS, no image) --}}
                    {{-- Hero image: public/assets/images/cs-hero.webp; the HTML/CSS illustration is the fallback --}}
                    <div class="cmds-hero-visual" @if (! file_exists(public_path('assets/images/cs-hero.webp'))) aria-hidden="true" @endif>
                        @if (file_exists(public_path('assets/images/cs-hero.webp')))
                            <img src="{{ asset('assets/images/cs-hero.webp') }}" {!! \App\Support\ImageSize::attr(public_path('assets/images/cs-hero.webp')) !!}
                                 class="cmds-hero-img" alt="Cloud server control panel with network and CPU graphs, your servers and an SSH session (sample data)" fetchpriority="high" decoding="async">
                        @else
                        <div class="cmco-profile">
                            <div class="cmco-profile-head">
                                <span class="cmco-profile-logo"><i class="fa-solid fa-server"></i></span>
                                <div>
                                    <strong>CS-3 Instance</strong>
                                    <small>High Performance Instance</small>
                                </div>
                            </div>
                            <div class="cmco-profile-services">
                                <span><i class="fa-solid fa-microchip"></i> 4 vCore @ 2.4 GHz</span>
                                <span><i class="fa-solid fa-memory"></i> 8 GB DDR4</span>
                                <span><i class="fa-solid fa-hard-drive"></i> 160 GB NVMe</span>
                                <span><i class="fa-solid fa-network-wired"></i> 1 Gbps port</span>
                                <span><i class="fa-solid fa-right-left"></i> 20 TB traffic</span>
                                <span><i class="fa-solid fa-globe"></i> Free IPv6</span>
                            </div>
                            <div class="cmco-profile-foot">
                                <span><i class="fa-solid fa-circle"></i>Running</span>
                                <span><i class="fa-solid fa-shield-halved"></i>DDoS protected</span>
                            </div>
                        </div>
                        <div class="cmds-float cmds-float-top"><i class="fa-solid fa-circle-check"></i> {{ $servers['uptime'] }} uptime guarantee</div>
                        <div class="cmds-float cmds-float-bottom"><i class="fa-solid fa-bolt"></i> 1.5 GB/s NVMe</div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- At a glance (redesign, components/stat-strip.blade.php) --}}
        @include('components.stat-strip')

        {{-- 02. PLANS --}}
        <section class="cmds-section" id="cmco-cs-plans" aria-labelledby="cmco-cs-plans-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Cloud server plans</span>
                    <h2 id="cmco-cs-plans-title">Choose your cloud server.</h2>
                    <p>Every plan is a high-performance instance with the same fast network and protection. Pick the CPU, memory and storage you need.</p>
                </header>

                <div class="cm-plan-grid" style="--plan-cols: {{ min(count($servers['plans']), 4) }}">
                    @foreach ($servers['plans'] as $plan)
                        @include('components.plan-card', [
                            'name' => $plan['name'],
                            'icon' => 'fa-solid fa-server',
                            'description' => 'High Performance Instance with ' . $plan['ram'] . ' RAM and ' . $plan['storage'] . '.',
                            'price' => $inr($plan['price']),
                            'period' => '/month',
                            'tag' => 'Unmanaged · Full control',
                            'url' => $cartUrl . $plan['pid'],
                            'accent' => $accents[$loop->index] ?? 'default',
                            'features' => [
                                $plan['cpu'],
                                $plan['ram'] . ' RAM',
                                $plan['storage'],
                                '1 Gbps port, 20 TB traffic',
                                '1 IPv4 + free IPv6',
                                'DDoS protection',
                            ],
                        ])
                    @endforeach
                </div>

                <p class="cmds-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Prices are per month and include 18% GST for Indian customers.
                </p>
            </div>
        </section>

        {{-- Signature section (redesign; shown only while the page has a theme in config/theme.php) --}}
        @if (config('theme.pages.cloud-servers'))
            @include('components.sig-cloud-builder')
        @endif

        {{-- 03. INCLUDED WITH EVERY SERVER --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmco-cs-included-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Included with every server</span>
                    <h2 id="cmco-cs-included-title">The same fast platform on every plan.</h2>
                </header>

                <div class="cmco-spec-grid">
                    @foreach ($servers['included'] as [$icon, $value, $label])
                        <div class="cmco-spec cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $label . ' ' . $value, 'server')])
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <strong>{{ $value }}</strong>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 04. WHY CLOUDMATE CLOUD SERVERS: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-cs-why-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-cloud" aria-hidden="true"></i> Why CloudMate Cloud</span>
                    <h2 id="cmco-cs-why-title">Built for speed, traffic and uptime.</h2>
                    <p>Fast hardware, a generous network and protection come standard, backed by a {{ $servers['uptime'] }} uptime guarantee.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 05. NOT SURE --}}
        <section class="cmds-section" aria-labelledby="cmco-cs-compare-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmco-cs-compare-title">Cloud server, VPS or dedicated?</h2>
                        <p>Compare every type of CloudMate hosting side by side, or explore our other server options.</p>
                    </div>
                    <div class="cmds-callout-links">
                        <a href="{{ route('compare-plans') }}" class="cmds-btn cmds-btn-primary">Compare Plans</a>
                        <a href="{{ route('vps-hosting') }}" class="cmds-btn cmds-btn-outline">VPS Hosting</a>
                        <a href="{{ route('dedicated-server') }}" class="cmds-btn cmds-btn-outline">Dedicated Servers</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 06. FAQ --}}
        @include('components.faq')

        {{-- 07. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-cloud" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Deploy your cloud server today.</h2>
                        <p>NVMe storage, a 1 Gbps port and DDoS protection, from {{ $inr(min(array_column($servers['plans'], 'price'))) }}/month.</p>
                    </div>
                    <a href="#cmco-cs-plans" class="cmds-btn cmds-btn-white">View Plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
