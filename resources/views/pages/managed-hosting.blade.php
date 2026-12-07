@extends('layouts.app')

{{--
| PAGE: Managed Hosting
| URL: /managed-hosting (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
| Server cards ......... built from config/cloudmate.php "plans.vps", "plans.dedicated", "cloud_servers"
| Section text ......... config/pages.php "managed_hosting"
|
| Shared sections used here:
| Bento card grid ...... components/bento-grid.blade.php
| Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
| FAQ section .......... components/faq.blade.php, questions in config/faq.php
| Plan cards ........... components/plan-card.blade.php (styles: assets/css/plan-card.css)
|
| Styles: public/assets/css/company.css, ssl-domains.css, managed-hosting.css (+ tokens.css and styles.css on every
page)
| Theme: accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Managed Hosting India | Managed VPS & Servers | CloudMate')
@section('meta_description', 'Fully managed VPS, cloud and dedicated servers from CloudMate. We handle setup, security, updates, monitoring, backups and free migration, with 24x7 expert support.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/managed-hosting.css') }}">
@endpush

@php
    // Built from the shared .cmds components (same design as Cloud Servers, Compare Plans and Help Center).
    // Copy: config/pages.php ('managed_hosting'). Server prices and stats: config/cloudmate.php.
    $copy = config('pages.managed_hosting');
    $company = config('cloudmate.company');
    $trustpilot = config('cloudmate.trustpilot');
    $uptime = config('cloudmate.cloud_servers.uptime');
    $inr = static fn(float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);

    // Starting server prices, read from the same config as the server pages.
    $servers = [
        [
            'name' => 'Managed VPS',
            'icon' => 'fa-solid fa-server',
            'description' => 'Dedicated resources at a lower cost, for growing websites, stores and web apps.',
            'price' => min(array_column(config('cloudmate.plans.vps'), 'price')),
            'features' => ['1 to 8 vCPU', 'NVMe SSD storage', 'Easy upgrades as you grow', 'Setup, security and updates', 'Monitoring and backups'],
            'route' => 'vps-hosting',
            'accent' => 'default',
            'ribbon' => 'RECOMMENDED',
        ],
        [
            'name' => 'Managed Cloud Server',
            'icon' => 'fa-solid fa-cloud',
            'description' => 'High-performance cloud instances with a fast network, managed by our team.',
            'price' => min(array_column(config('cloudmate.cloud_servers.plans'), 'price')),
            'features' => ['NVMe SSD and DDR4 RAM', '1 Gbps port, 20 TB traffic', 'DDoS protection', 'Setup, security and updates', 'Monitoring and backups'],
            'route' => 'cloud-servers',
            'accent' => 'business',
            'ribbon' => '',
        ],
        [
            'name' => 'Managed Dedicated',
            'icon' => 'fa-solid fa-microchip',
            'description' => 'A whole physical server for high-traffic sites and demanding workloads.',
            'price' => min(array_column(config('cloudmate.plans.dedicated'), 7)),
            'features' => ['Intel Xeon or AMD Ryzen / EPYC', 'No shared resources', 'Hosted in India', 'Setup, security and updates', 'Monitoring and backups'],
            'route' => 'dedicated-server',
            'accent' => 'extended',
            'ribbon' => '',
        ],
    ];

    // Optional hero image: add public/assets/images/managed-hero.webp and it replaces the illustration.
    $heroImage = 'assets/images/managed-hero.webp';
@endphp

@section('content')
    <div class="cmds cmco cmmh">

        {{-- 01. HERO --}}
        <section class="cmds-hero cmco-hero" aria-labelledby="cmmh-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">Managed Hosting</span>

                        <h1 id="cmmh-title">Your server, <span>managed by experts.</span></h1>

                        <p class="cmds-hero-description">
                            All the power of a VPS, cloud or dedicated server, without the server admin work. We set it up,
                            secure it, keep it updated and watch it around the clock. Servers from
                            {{ $inr(min(array_column($servers, 'price'))) }}/month.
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
                            <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-primary">
                                Get a Free Quote <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a href="#cmmh-servers" class="cmds-btn cmds-btn-outline">Choose a Server</a>
                        </div>
                    </div>

                    <div class="cmds-hero-visual" @if (!file_exists(public_path($heroImage))) aria-hidden="true" @endif>
                        @if (file_exists(public_path($heroImage)))
                            <img src="{{ asset($heroImage) }}" {!! \App\Support\ImageSize::attr(public_path($heroImage)) !!}
                                alt="CloudMate team managing a customer server" fetchpriority="high" decoding="async">
                        @else
                            {{-- Illustration: a managed server's completed tasks (HTML/CSS, same card as Cloud Servers) --}}
                            <div class="cmco-profile">
                                <div class="cmco-profile-head">
                                    <span class="cmco-profile-logo"><i class="fa-solid fa-user-gear"></i></span>
                                    <div>
                                        <strong>Managed VPS</strong>
                                        <small>Looked after by the CloudMate team</small>
                                    </div>
                                </div>
                                <div class="cmco-profile-services">
                                    @foreach ($copy['hero_tasks'] as [$icon, $text])
                                        <span><i class="{{ $icon }}"></i> {{ $text }}</span>
                                    @endforeach
                                </div>
                                <div class="cmco-profile-foot">
                                    <span><i class="fa-solid fa-circle"></i>All systems healthy</span>
                                    <span><i class="fa-solid fa-eye"></i>Monitored 24x7</span>
                                </div>
                            </div>
                            <div class="cmds-float cmds-float-top"><i class="fa-solid fa-circle-check"></i> {{ $uptime }} uptime
                                guarantee</div>
                            <div class="cmds-float cmds-float-bottom"><i class="fa-solid fa-headset"></i> Experts on call</div>
                        @endif
                    </div>
                </div>

                <div class="cmds-trust-strip">
                    <div class="cmds-trust-item"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i><span>Hosting
                            businesses since {{ $company['since'] }}</span></div>
                    <div class="cmds-trust-item"><i class="fa-solid fa-ticket" aria-hidden="true"></i><span>Ticket support
                            {{ $company['ticket_hours'] }}</span></div>
                    <div class="cmds-trust-item"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i><span>Free website
                            migration</span></div>
                    <a class="cmds-trust-item" href="{{ $trustpilot['url'] }}" target="_blank" rel="noopener"><i
                            class="fa-solid fa-star" aria-hidden="true"></i><span>Rated {{ $trustpilot['rating'] }} on
                            Trustpilot</span></a>
                </div>
            </div>
        </section>

        {{-- 02. WHO IT'S FOR --}}
        <section class="cmds-section" aria-labelledby="cmmh-for-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Who it's for</span>
                    <h2 id="cmmh-for-title">A server team, without hiring one.</h2>
                    <p>If your website or app has outgrown shared hosting but you don't want to run a server yourself,
                        managed hosting is for you.</p>
                </header>

                <div class="cmds-feature-grid cmds-feature-grid-4">
                    @foreach ($copy['audiences'] as [$icon, $title, $text])
                        <article class="cmds-feature cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title)])
                            <i class="{{ $icon }}" aria-hidden="true"></i>
                            <div>
                                <h3>{{ $title }}</h3>
                                <p>{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 03. WHAT WE MANAGE: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmmh-manage-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-user-gear" aria-hidden="true"></i> What we take
                        care of</span>
                    <h2 id="cmmh-manage-title">Everything a server admin would do. Done for you.</h2>
                    <p>Setup, security, monitoring and backups, handled by the CloudMate team so you can focus on your
                        business.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 04. CHOOSE A SERVER --}}
        <section class="cmds-section cmds-tint" id="cmmh-servers" aria-labelledby="cmmh-servers-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Choose your server</span>
                    <h2 id="cmmh-servers-title">Pick a server. We'll manage it.</h2>
                    <p>Start with the server that fits your workload. Management is added on top and quoted for what you
                        run.</p>
                </header>

                <div class="cm-plan-grid" style="--plan-cols: {{ min(count($servers), 4) }}">
                    @foreach ($servers as $server)
                        @include('components.plan-card', [
                            'name' => $server['name'],
                            'icon' => $server['icon'],
                            'description' => $server['description'],
                            'price' => $inr($server['price']),
                            'period' => '/month',
                            'tag' => 'Server price · management quoted',
                            'url' => route('contact'),
                            'cta' => 'Get a Quote',
                            'accent' => $server['accent'],
                            'ribbon' => $server['ribbon'],
                            'features' => $server['features'],
                        ])
                    @endforeach
                </div>

                <p class="cmds-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Starting server prices per month. Your quote covers the server and the management you need.
                    See all plans for <a href="{{ route('vps-hosting') }}" class="cmds-text-link">VPS</a>,
                    <a href="{{ route('cloud-servers') }}" class="cmds-text-link">cloud servers</a> and
                    <a href="{{ route('dedicated-server') }}" class="cmds-text-link">dedicated servers</a>.
                </p>
            </div>
        </section>

        {{-- 05. MANAGED VS UNMANAGED (same table as Compare Plans) --}}
        <section class="cmds-section" id="cmmh-compare" aria-labelledby="cmmh-compare-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Managed vs unmanaged</span>
                    <h2 id="cmmh-compare-title">See what changes when we manage it.</h2>
                    <p>With an unmanaged server you get the hardware and network. With managed hosting, our team looks after
                        everything on it too.</p>
                </header>

                <div class="cmds-table-scroll cmmh-table" role="region" aria-label="Managed and unmanaged hosting compared"
                    tabindex="0">
                    <table class="cmds-table">
                        <thead>
                            <tr>
                                <th scope="col" class="cmds-table-corner">
                                    <span>What's included</span>
                                    <small>Same server, two ways to run it</small>
                                </th>
                                <th scope="col" class="cmds-table-plan">
                                    <span class="cmds-table-plan-icon"><i class="fa-solid fa-terminal"
                                            aria-hidden="true"></i></span>
                                    <span class="cmds-table-plan-name">Unmanaged</span>
                                    <small>You run the server</small>
                                </th>
                                <th scope="col" class="cmds-table-plan cmds-recommended">
                                    <span class="cmds-table-plan-icon"><i class="fa-solid fa-user-gear"
                                            aria-hidden="true"></i></span>
                                    <span class="cmds-table-plan-name">Managed</span>
                                    <small>We run it for you</small>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($copy['compare'] as [$icon, $task, $unmanaged, $managed])
                                <tr>
                                    <th scope="row"><span class="cmds-table-feature"><i class="{{ $icon }}"
                                                aria-hidden="true"></i>{{ $task }}</span></th>
                                    @foreach ([$unmanaged, $managed] as $value)
                                        <td @class(['cmds-recommended' => $loop->last])>
                                            @if ($value === true)
                                                <i class="fa-solid fa-circle-check cmds-table-check" role="img"
                                                    aria-label="Included"></i>
                                            @elseif ($value === false)
                                                <i class="fa-solid fa-minus cmds-table-minus" role="img" aria-label="Not included"></i>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- 06. HOW IT WORKS (same step cards as Help Center) --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmmh-steps-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">How it works</span>
                    <h2 id="cmmh-steps-title">From first message to fully managed.</h2>
                    <p>Moving to managed hosting takes four simple steps, and our team does the heavy lifting.</p>
                </header>

                <ol class="cmds-steps cmds-steps-cards cmmh-steps">
                    @foreach ($copy['steps'] as [$icon, $title, $text])
                        <li class="cmds-step cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'checklist')])
                            <span class="cmds-step-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 07. TALK TO US --}}
        <section class="cmds-section" aria-labelledby="cmmh-talk-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmmh-talk-title">Not sure what you need?</h2>
                        <p>Tell us about your websites and traffic. We'll recommend the right server and send a clear quote,
                            with no obligation.</p>
                    </div>
                    <div class="cmds-callout-links">
                        <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-primary">Talk to an Expert</a>
                        <a href="tel:+919461043473" class="cmds-btn cmds-btn-outline"><i class="fa-solid fa-phone"
                                aria-hidden="true"></i> +91 94610 43473</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 08. FAQ --}}
        @include('components.faq')

        {{-- 09. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-user-gear" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Hand over the server work.</h2>
                        <p>Get a managed VPS, cloud or dedicated server, set up and looked after by the CloudMate team.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-white">Get a Free Quote <i
                            class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection