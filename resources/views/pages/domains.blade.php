@extends('layouts.app')

{{--
| PAGE: Domains
| URL:  /domains   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Extension prices ..... config/cloudmate.php "domains"
|   Section text ......... config/pages.php "domains"
|   Search box ........... posts to the client area (config/cloudmate.php "client_area_url")
|   Price marquee ........ components/sig-tld-marquee.blade.php
|
| Shared sections used here:
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|   Google price data .... components/schema-offers.blade.php (structured data, not visible)
|   Number strip ......... components/stat-strip.blade.php (works out its numbers from config)
|
| Styles:  public/assets/css/ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Domain Name Registration India | .com, .in, .net | CloudMate')
@section('meta_description', 'Search and register your domain with CloudMate. .com, .in, .net, .org and more from ₹376.66/year, with free DNS management, domain lock and auto-renewal.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
@endpush

@php
    // Extensions and prices: config/cloudmate.php ('domains'). Page copy: config/pages.php ('domains').
    // Each extension: [extension, description, starting price per year, popular?, type]
    $domains = config('cloudmate.domains');
    $copy = config('pages.domains');

    // ₹1,043.12, ₹910 (whole rupees without decimals, as on the live site)
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);

    // Popular extensions get the large cards; the rest get compact ones.
    $featured = array_values(array_filter($domains, fn (array $domain) => $domain[3]));
    $others = array_values(array_filter($domains, fn (array $domain) => ! $domain[3]));

    // Searches and transfers run in the CloudMate client area (billing system),
    // using the same cart links as the live www.cloudmate.in/domains page.
    $cartUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/cart.php';
    $registerUrl = $cartUrl . '?a=add&domain=register';
@endphp

{{-- Search engines: registration price range of the extensions on this page. --}}
@push('seo')
    @include('components.schema-offers', ['name' => 'Domain Registration', 'prices' => array_column($domains, 2)])
@endpush

@section('content')
    <div class="cmds">

        {{-- 01. HERO + DOMAIN SEARCH --}}
        <section class="cmds-hero cmds-hero-centered" id="cmds-domain-search" aria-labelledby="cmds-domains-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Domain Names</span>

                <h1 id="cmds-domains-title">Find the perfect domain <span>for your business.</span></h1>

                <p class="cmds-hero-description">
                    Search for your name, check availability instantly and register it in minutes. Get a .com, .in or
                    .net that customers remember.
                </p>

                <form class="cmds-search" action="{{ $registerUrl }}" method="post" role="search">
                    <label class="cmds-sr-only" for="cmds-domain-input">Enter the domain name you want</label>
                    <div class="cmds-search-field">
                        <i class="fa-solid fa-globe" aria-hidden="true"></i>
                        <input type="text" id="cmds-domain-input" name="query" placeholder="Find your domain, e.g. yourbusiness.in"
                            autocomplete="off" spellcheck="false" autocapitalize="none" required>
                    </div>
                    <button type="submit" class="cmds-btn cmds-btn-primary">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Search Domain
                    </button>
                </form>

                <div class="cmds-pills" aria-label="Popular domain prices">
                    @foreach ($domains as [$tld, , $price])
                        <span class="cmds-pill"><strong>{{ $tld }}</strong><span>{{ $inr($price) }}/yr</span></span>
                    @endforeach
                </div>

                <div class="cmds-trust-strip">
                    @foreach ($copy['trust_points'] as [$icon, $text])
                        <div class="cmds-trust-item"><i class="{{ $icon }}" aria-hidden="true"></i><span>{{ $text }}</span></div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- At a glance (redesign, components/stat-strip.blade.php) --}}
        @include('components.stat-strip')

        {{-- Signature section (redesign; shown only while the page has a theme in config/theme.php) --}}
        @if (config('theme.pages.domains'))
            @include('components.sig-tld-marquee')
        @endif

        {{-- 02. POPULAR EXTENSIONS: two large cards, then compact cards --}}
        <section class="cmds-section" aria-labelledby="cmds-extensions-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Popular extensions</span>
                    <h2 id="cmds-extensions-title">Choose the right extension for your brand.</h2>
                    <p>Go global with .com or show customers you are local with .in.</p>
                </header>

                <div class="cmds-tld-featured">
                    @foreach ($featured as $index => [$tld, $description, $price, , $type])
                        <article class="cmds-tld-hero cmds-tld-hero-{{ $index + 1 }} cm-scene-card">
                            @include('components.card-scene', ['scene' => 'domain', 'place' => 'top'])
                            <div class="cmds-tld-hero-copy">
                                <span class="cmds-tld-hero-label">
                                    <i class="fa-solid fa-star" aria-hidden="true"></i>
                                    {{ $index === 0 ? 'Most popular worldwide' : 'Most popular in India' }}
                                </span>
                                <h3>{{ $tld }}</h3>
                                <p>{{ $description }}</p>
                                <div class="cmds-tld-hero-price">
                                    <small>Starting at</small>
                                    <strong>{{ $inr($price) }}</strong><span>/year</span>
                                </div>
                                <a href="#cmds-domain-search" class="cmds-tld-hero-btn">
                                    Search {{ $tld }} domains <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                            {{-- Decorative: example addresses with this extension --}}
                            <div class="cmds-tld-hero-art" aria-hidden="true">
                                <span><i class="fa-solid fa-circle-check"></i><em>yourbrand<b>{{ $tld }}</b></em></span>
                                <span><i class="fa-solid fa-circle-check"></i><em>mystore<b>{{ $tld }}</b></em></span>
                                <span><i class="fa-solid fa-circle-check"></i><em>getstarted<b>{{ $tld }}</b></em></span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="cmds-tld-grid">
                    @foreach ($others as [$tld, $description, $price, , $type])
                        <article class="cmds-tld cm-scene-card">
                            @include('components.card-scene', ['scene' => 'domain'])
                            <div class="cmds-tld-top">
                                <h3>{{ $tld }}</h3>
                                <span class="cmds-type-badge is-{{ strtolower($type) }}">{{ $type }}</span>
                            </div>
                            <p>{{ $description }}</p>
                            <div class="cmds-tld-bottom">
                                <div class="cmds-tld-price">
                                    <small>From</small>
                                    <strong>{{ $inr($price) }}</strong><span>/yr</span>
                                </div>
                                <a href="#cmds-domain-search" class="cmds-tld-link" aria-label="Search {{ $tld }} domains">
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 03. PRICE TABLE (same style as the dedicated server table) --}}
        <section class="cmds-section cmds-tint" id="cmds-domain-pricing" aria-labelledby="cmds-pricing-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Domain pricing</span>
                    <h2 id="cmds-pricing-title">Simple, transparent domain prices.</h2>
                    <p>Starting prices per year for every extension we offer.</p>
                </header>

                <div class="cmds-ssl-table-wrap" role="region" aria-label="Domain prices" tabindex="0">
                    <table class="cmds-ssl-table cmds-domain-table">
                        <thead>
                            <tr>
                                <th scope="col">Extension</th>
                                <th scope="col" class="cmds-col-desc">Best for</th>
                                <th scope="col">Type</th>
                                <th scope="col">Starting at</th>
                                <th scope="col"><span class="cmds-sr-only">Register</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($domains as [$tld, $description, $price, $popular, $type])
                                <tr class="cmds-ssl-row">
                                    <th scope="row">
                                        <div class="cmds-ssl-main">
                                            <span class="cmds-tld-tile">{{ $tld }}</span>
                                            <div class="cmds-ssl-name">
                                                <strong>{{ $tld }} domain</strong>
                                                @if ($popular)
                                                    <small class="cmds-popular-tag"><i class="fa-solid fa-star" aria-hidden="true"></i> Popular</small>
                                                @else
                                                    <small>{{ $type }} extension</small>
                                                @endif
                                            </div>
                                        </div>
                                    </th>
                                    <td class="cmds-col-desc"><span class="cmds-desc">{{ $description }}</span></td>
                                    <td><span class="cmds-type-badge is-{{ strtolower($type) }}">{{ $type }}</span></td>
                                    <td>
                                        <div class="cmds-row-price">
                                            <strong>{{ $inr($price) }}</strong><small>/yr</small>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="#cmds-domain-search" class="cmds-order-btn" aria-label="Register a {{ $tld }} domain">
                                            Register <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="cmds-table-footer">
                    <p class="cmds-table-note">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        Starting prices per year. Final pricing for your domain and term is shown at checkout.
                    </p>
                    <a href="#cmds-domain-transfer" class="cmds-show-more">
                        <span>Transfer a domain</span> <i class="fa-solid fa-right-left" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        {{-- 04. WHY CLOUDMATE: bento grid (same layout as the WordPress page) --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmds-why-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-globe" aria-hidden="true"></i> Why CloudMate Domains</span>
                    <h2 id="cmds-why-title">Everything you need to manage your domain.</h2>
                    <p>Free DNS management, domain lock, auto-renewal and email forwarding come with every registration,
                        all managed from one simple dashboard.</p>
                </header>

                <div class="cmds-bento-grid">
                    @foreach ($copy['bento'] as $card)
                        <article class="cmds-bento-card cmds-bento-{{ $loop->iteration }} cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $card['label'] . ' ' . $card['title'], 'domain'), 'place' => 'top'])
                            <div class="cmds-bento-content">
                                <span class="cmds-bento-number">{{ $card['label'] }}</span>
                                <h3>{{ $card['title'] }}</h3>
                                <p>{{ $card['text'] }}</p>

                                <ul class="cmds-bento-list">
                                    @foreach ($card['points'] as $point)
                                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $point }}</li>
                                    @endforeach
                                </ul>

                                <a href="{{ $card['href'] }}" class="cmds-bento-btn">{{ $card['cta'] }}
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            </div>

                            {{-- Card artwork (HTML/CSS) --}}
                            <div class="cmds-bento-art" aria-hidden="true">
                                @switch($card['slug'])
                                    @case('dns')
                                        <div class="cmds-art-dns">
                                            <div class="cmds-art-dns-head"><i class="fa-solid fa-globe"></i> yourbusiness.in <em>DNS records</em></div>
                                            @foreach ([['A', '@', '103.21.58.12'], ['CNAME', 'www', 'yourbusiness.in'], ['MX', '@', 'mail.yourbusiness.in'], ['TXT', '@', 'v=spf1 include:…']] as [$recordType, $host, $value])
                                                <div class="cmds-art-dns-row"><b>{{ $recordType }}</b><span>{{ $host }}</span><code>{{ $value }}</code></div>
                                            @endforeach
                                            <div class="cmds-art-dns-status"><i class="fa-solid fa-circle-check"></i> All records active</div>
                                        </div>
                                        @break
                                    @case('lock')
                                        <div class="cmds-art-lock">
                                            <span class="cmds-art-lock-ring"></span>
                                            <span class="cmds-art-lock-icon"><i class="fa-solid fa-lock"></i></span>
                                            <span class="cmds-art-lock-chip"><i class="fa-solid fa-shield-halved"></i> Transfer lock: ON</span>
                                        </div>
                                        @break
                                    @case('renew')
                                        <div class="cmds-art-renew">
                                            <div class="cmds-art-renew-head">Auto-renew <span class="cmds-art-toggle"></span></div>
                                            <strong><i class="fa-solid fa-rotate"></i> Renews automatically</strong>
                                        </div>
                                        @break
                                    @case('email')
                                        <div class="cmds-art-mail">
                                            <span><i class="fa-solid fa-envelope"></i> hello@yourbusiness.in</span>
                                            <i class="fa-solid fa-arrow-down cmds-art-mail-arrow"></i>
                                            <span><i class="fa-solid fa-inbox"></i> you@gmail.com</span>
                                        </div>
                                        @break
                                @endswitch
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 05. TRANSFER --}}
        <section class="cmds-section cmds-tint" id="cmds-domain-transfer" aria-labelledby="cmds-transfer-title">
            <div class="cmds-container">
                <div class="cmds-split">
                    <div>
                        <header class="cmds-heading">
                            <span class="cmds-eyebrow">Domain transfer</span>
                            <h2 id="cmds-transfer-title">Move your domain to CloudMate.</h2>
                            <p>Bring your existing domain and manage it alongside your hosting, email and SSL in one
                                place, with help from our team at every step.</p>
                        </header>

                        <ul class="cmds-checklist">
                            <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span> Your website and email keep running</li>
                            <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span> Free DNS management after transfer</li>
                            <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span> Step-by-step help from our support team</li>
                        </ul>
                    </div>

                    <div class="cmds-panel">
                        <h3>Transfer in three steps</h3>

                        <ol class="cmds-steps">
                            @foreach ($copy['transfer_steps'] as [$title, $text])
                                <li class="cmds-step cm-scene-card">
                                    @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $title, 'migrate')])
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $text }}</p>
                                </li>
                            @endforeach
                        </ol>

                        <form class="cmds-search cmds-search-compact" action="{{ $cartUrl }}" method="get">
                            <input type="hidden" name="a" value="add">
                            <input type="hidden" name="domain" value="transfer">
                            <label class="cmds-sr-only" for="cmds-transfer-input">Domain to transfer</label>
                            <div class="cmds-search-field">
                                <i class="fa-solid fa-right-left" aria-hidden="true"></i>
                                <input type="text" id="cmds-transfer-input" name="query" placeholder="yourdomain.com"
                                    autocomplete="off" spellcheck="false" autocapitalize="none" required>
                            </div>
                            <button type="submit" class="cmds-btn cmds-btn-primary">Transfer</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        {{-- 06. NAMING TIPS --}}
        <section class="cmds-section" aria-labelledby="cmds-tips-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Tips</span>
                    <h2 id="cmds-tips-title">How to choose a great domain name.</h2>
                    <p>Your domain is often the first thing customers see. These tips help you pick one that works.</p>
                </header>

                <div class="cmds-feature-grid">
                    @foreach ($copy['tips'] as [$icon, $title, $text])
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

        {{-- 07. DOMAIN + HOSTING --}}
        <section class="cmds-section cmds-section-flush" aria-labelledby="cmds-hosting-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-server" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmds-hosting-title">Got your domain? Put it online.</h2>
                        <p>Pair your domain with fast hosting and a free SSL certificate to launch your website today.</p>
                    </div>
                    <div class="cmds-callout-links">
                        <a href="{{ route('shared-hosting') }}" class="cmds-btn cmds-btn-white">Shared Hosting</a>
                        <a href="{{ route('wordpress-hosting') }}" class="cmds-btn cmds-btn-white">WordPress Hosting</a>
                        <a href="{{ route('ssl-certificates') }}" class="cmds-btn cmds-btn-white">SSL Certificates</a>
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
                    <div class="cmds-final-art"><i class="fa-solid fa-globe" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Your perfect domain is waiting.</h2>
                        <p>Search now and register it in minutes, or ask our team for help choosing the right name.</p>
                    </div>
                    <a href="#cmds-domain-search" class="cmds-btn cmds-btn-white">Search Domains <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
