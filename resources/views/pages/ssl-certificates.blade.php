@extends('layouts.app')

@section('title', 'SSL Certificates India | DV, OV, EV & Wildcard SSL | CloudMate')
@section('meta_description', 'Buy SSL certificates in India from CloudMate. Comodo, Sectigo, DigiCert, GeoTrust and Thawte DV, Wildcard, OV and EV SSL from ₹723.94/year with expert support.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
@endpush

@push('scripts')
    {{-- Filters, search and sorting for the "All certificates" table --}}
    <script src="{{ \App\Support\Asset::url('assets/js/ssl-catalogue.js') }}" defer></script>
@endpush

@php
    // Certificates and prices: config/cloudmate.php ('ssl_catalogue' and 'ssl'). Page copy: config/pages.php ('ssl').
    // Prices are ₹ per year including 18% GST, as on the CloudMate store.
    $catalogue = config('cloudmate.ssl_catalogue');
    $copy = config('pages.ssl');
    $storeUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/index.php/store/';

    // Always two decimals, as on the CloudMate store (₹723.94, ₹3,861.00), so price columns line up.
    $inr = static fn (float $amount): string => '₹' . number_format($amount, 2);

    // Every certificate once, with its tab group: [name, price, from?, path, brand, validation, coverage, group]
    $allCertificates = collect($catalogue)
        ->flatMap(fn (array $group, string $key) => array_map(fn (array $row) => [...$row, $key], $group['certificates']))
        ->values();
    $byPath = $allCertificates->keyBy(3);

    // Featured cards: add the product's name, price and order link from the catalogue.
    $certificates = array_map(fn (array $cert): array => $cert + [
        'name' => $byPath[$cert['product']][0],
        'price' => $byPath[$cert['product']][1],
        'url' => $storeUrl . $cert['product'],
    ], config('cloudmate.ssl'));

    $validationNames = ['DV' => 'Domain validated', 'OV' => 'Organisation validated', 'EV' => 'Extended validation'];
    $issuedIn = ['DV' => 'In minutes', 'OV' => '1–3 business days', 'EV' => '3–7 business days'];
    $typeNames = ['standard' => 'Standard', 'wildcard' => 'Wildcard', 'business' => 'Business', 'extended' => 'Extended'];
    $brands = $allCertificates->pluck(4)->unique()->sort()->values();
    $popularPaths = array_column(config('cloudmate.ssl'), 'product');
    $visibleRows = 8; // the rest appear with "View all"
@endphp

{{-- Search engines: price range of every certificate on this page. --}}
@push('seo')
    @include('components.schema-offers', ['name' => 'SSL Certificates', 'prices' => $byPath->pluck(1)->all()])
@endpush

@section('content')
    <div class="cmds">

        {{-- 01. HERO --}}
        <section class="cmds-hero" aria-labelledby="cmds-ssl-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">SSL Certificates</span>

                        <h1 id="cmds-ssl-title">Secure every visit. <span>Earn your customers' trust.</span></h1>

                        <p class="cmds-hero-description">
                            Encrypt every connection to your website with a trusted SSL certificate. Show the padlock,
                            protect customer data and give your search rankings a boost.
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
                            <a href="#cmds-certificates" class="cmds-btn cmds-btn-primary">
                                View SSL Certificates <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('contact') }}"
                                class="cmds-btn cmds-btn-outline">Talk to an Expert</a>
                        </div>
                    </div>

                    {{-- Illustration: a browser showing a valid certificate (HTML/CSS, no image) --}}
                    {{-- Hero image: public/assets/images/ssl-hero.webp; the HTML/CSS illustration is the fallback --}}
                    <div class="cmds-hero-visual" @if (! file_exists(public_path('assets/images/ssl-hero.webp'))) aria-hidden="true" @endif>
                        @if (file_exists(public_path('assets/images/ssl-hero.webp')))
                            <img src="{{ asset('assets/images/ssl-hero.webp') }}?v={{ filemtime(public_path('assets/images/ssl-hero.webp')) }}" {!! \App\Support\ImageSize::attr(public_path('assets/images/ssl-hero.webp')) !!}
                                 class="cmds-hero-img cmds-hero-img-wide" alt="SSL manager dashboard showing encrypted website traffic and active SSL certificates" fetchpriority="high" decoding="async">
                        @else
                        <div class="cmds-browser">
                            <div class="cmds-browser-bar">
                                <div class="cmds-browser-dots"><span></span><span></span><span></span></div>
                                <div class="cmds-browser-url"><i class="fa-solid fa-lock"></i><b>https://</b>yourbusiness.in</div>
                            </div>
                            <div class="cmds-browser-body">
                                <div class="cmds-cert">
                                    <div class="cmds-cert-head">
                                        <span class="cmds-cert-badge"><i class="fa-solid fa-shield-halved"></i></span>
                                        <div>
                                            <strong>Connection is secure</strong>
                                            <small>Certificate is valid</small>
                                        </div>
                                    </div>
                                    <dl>
                                        <div><dt>Issued to</dt><dd>yourbusiness.in</dd></div>
                                        <div><dt>Encryption</dt><dd>256-bit TLS</dd></div>
                                        <div><dt>Validation</dt><dd>Organisation (OV)</dd></div>
                                        <div><dt>Status</dt><dd>Trusted</dd></div>
                                    </dl>
                                </div>
                                <div class="cmds-browser-lines"><span></span><span></span><span></span></div>
                            </div>
                        </div>
                        <div class="cmds-float cmds-float-top"><i class="fa-solid fa-circle-check"></i> Secured by SSL</div>
                        <div class="cmds-float cmds-float-bottom"><i class="fa-solid fa-lock"></i> 256-bit encryption</div>
                        @endif
                    </div>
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

        {{-- 02. WHY SSL MATTERS --}}
        <section class="cmds-section" aria-labelledby="cmds-why-ssl-title">
            <div class="cmds-container">
                <div class="cmds-importance">
                    {{-- Illustration: the same site with and without SSL (HTML/CSS) --}}
                    <div class="cmds-compare-visual" aria-hidden="true">
                        <div class="cmds-compare-card is-unsafe">
                            <span class="cmds-compare-tag"><i class="fa-solid fa-xmark"></i> Without SSL</span>
                            <div class="cmds-mini-browser">
                                <div class="cmds-mini-url is-unsafe"><i class="fa-solid fa-triangle-exclamation"></i>
                                    <b>Not secure</b><span>http://yourbusiness.in</span></div>
                                <div class="cmds-mini-warning">
                                    <i class="fa-solid fa-shield-halved"></i>
                                    <div>
                                        <strong>Your connection is not private</strong>
                                        <small>Attackers might be trying to steal your information.</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cmds-compare-card is-safe">
                            <span class="cmds-compare-tag"><i class="fa-solid fa-check"></i> With SSL</span>
                            <div class="cmds-mini-browser">
                                <div class="cmds-mini-url is-safe"><i class="fa-solid fa-lock"></i>
                                    <b>https://</b><span>yourbusiness.in</span></div>
                                <div class="cmds-mini-form">
                                    <span><i class="fa-solid fa-user"></i> Your name</span>
                                    <span><i class="fa-solid fa-credit-card"></i> •••• •••• •••• 4242</span>
                                    <em><i class="fa-solid fa-lock"></i> Encrypted and safe to submit</em>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cmds-importance-copy">
                        <header class="cmds-heading">
                            <span class="cmds-eyebrow">Why SSL matters</span>
                            <h2 id="cmds-why-ssl-title">Without SSL, browsers warn your visitors away.</h2>
                            <p>Chrome, Safari and Edge mark websites without SSL as "Not secure". An SSL certificate removes
                                that warning and protects everything your visitors send you.</p>
                        </header>

                        <ol class="cmds-reasons">
                            @foreach ($copy['benefits'] as [$icon, $title, $text])
                                <li>
                                    <span class="cmds-reason-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                                    <div>
                                        <h3>{{ $title }}</h3>
                                        <p>{{ $text }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        {{-- 03. FREE SSL WITH HOSTING --}}
        <section class="cmds-section cmds-section-flush cmds-section-tight" aria-labelledby="cmds-free-ssl-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-gift" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmds-free-ssl-title">Free SSL is included with our hosting</h2>
                        <p>Shared and WordPress hosting plans come with a free SSL certificate. Choose a paid certificate
                            below for wildcard cover or business validation.</p>
                    </div>
                    <div class="cmds-callout-links">
                        <a href="{{ route('shared-hosting') }}" class="cmds-btn cmds-btn-white">Shared Hosting</a>
                        <a href="{{ route('wordpress-hosting') }}" class="cmds-btn cmds-btn-white">WordPress Hosting</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 04. FEATURED CERTIFICATES --}}
        <section class="cmds-section" id="cmds-certificates" aria-labelledby="cmds-certificates-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">SSL Certificates</span>
                    <h2 id="cmds-certificates-title">Choose the right SSL certificate.</h2>
                    <p>Our most popular certificate of each type. Need something else? Compare all
                        <a href="#cmds-all-certificates" class="cmds-text-link">{{ $byPath->count() }} certificates</a> below.</p>
                </header>

                <div class="cmds-plan-grid">
                    @foreach ($certificates as $cert)
                        <article @class(['cm-scene-card', 'cmds-plan-card', 'cmds-plan-' . $cert['key'], 'is-popular' => $cert['popular']])>
                            @include('components.card-scene', ['scene' => 'lock', 'place' => 'top'])
                            <div class="cmds-plan-ribbon {{ $cert['ribbon'] === '' ? 'is-empty' : '' }}">{{ $cert['ribbon'] }}</div>

                            <div class="cmds-plan-body">
                                <div class="cmds-plan-header">
                                    <div class="cmds-plan-title">
                                        <span class="cmds-plan-icon"><i class="{{ $cert['icon'] }}" aria-hidden="true"></i></span>
                                        <h3>{{ $cert['name'] }}</h3>
                                    </div>
                                    <p>{{ $cert['description'] }}</p>
                                </div>

                                <div class="cmds-price">
                                    <strong>{{ $inr($cert['price']) }}</strong>
                                    <span>/year</span>
                                </div>

                                <span class="cmds-validation-tag">
                                    {{ $cert['validation'] }} · {{ $validationNames[$cert['validation']] }}
                                </span>

                                <a href="{{ $cert['url'] }}" class="cmds-btn cmds-btn-primary cmds-plan-button">
                                    Order Now <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>

                                <div class="cmds-plan-divider"></div>

                                <ul class="cmds-plan-features">
                                    <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                                        Secures {{ strtolower($cert['covers']) }}</li>
                                    <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                                        Issued {{ strtolower($cert['issued']) }}</li>
                                    @if ($cert['company'])
                                        <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                                            Company name in certificate</li>
                                    @endif
                                    @foreach ($copy['common_features'] as $feature)
                                        <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                                            {{ $feature }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="cmds-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Prices are per year and include 18% GST for Indian customers.
                </p>
            </div>
        </section>

        {{-- Signature section (redesign; shown only while the page has a theme in config/theme.php) --}}
        @if (config('theme.pages.ssl-certificates'))
            @include('components.sig-ssl-finder')
        @endif

        {{-- 05. ALL CERTIFICATES (filters: assets/js/ssl-catalogue.js, same pattern as the dedicated server table) --}}
        <section class="cmds-section cmds-tint" id="cmds-all-certificates" aria-labelledby="cmds-all-title">
            <div class="cmds-container" data-ssl-catalogue>
                <header class="cmds-heading">
                    <span class="cmds-eyebrow">All certificates</span>
                    <h2 id="cmds-all-title">Compare all {{ $byPath->count() }} SSL certificates.</h2>
                    <p>Trusted brands including Comodo, Sectigo, DigiCert, GeoTrust and Thawte. Filter by type, brand
                        and budget to find the right one.</p>
                </header>

                {{-- Filters --}}
                <div class="cmds-filter-bar">
                    <div class="cmds-type-tabs" role="group" aria-label="Certificate type">
                        <button type="button" class="is-active" data-ssl-type="all" aria-pressed="true">All</button>
                        @foreach ($catalogue as $key => $group)
                            <button type="button" data-ssl-type="{{ $key }}" aria-pressed="false">{{ $group['label'] }}</button>
                        @endforeach
                    </div>

                    <div class="cmds-filter">
                        <label for="cmds-ssl-brand">Brand</label>
                        <select id="cmds-ssl-brand">
                            <option value="all">All brands</option>
                            @foreach ($brands as $brand)
                                <option value="{{ strtolower($brand) }}">{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cmds-filter">
                        <label for="cmds-ssl-budget">Budget per year</label>
                        <select id="cmds-ssl-budget">
                            <option value="0">Any price</option>
                            <option value="2000">Up to ₹2,000</option>
                            <option value="10000">Up to ₹10,000</option>
                            <option value="25000">Up to ₹25,000</option>
                            <option value="50000">Up to ₹50,000</option>
                        </select>
                    </div>

                    <div class="cmds-filter-search">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="cmds-ssl-search" placeholder="Search certificate or brand..."
                            aria-label="Search SSL certificates" autocomplete="off">
                    </div>
                </div>

                {{-- Results toolbar --}}
                <div class="cmds-results-bar">
                    <span id="cmds-ssl-count" role="status" aria-live="polite">{{ $byPath->count() }} SSL certificates</span>

                    <div class="cmds-results-actions">
                        <button type="button" id="cmds-ssl-reset" class="cmds-reset">
                            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset Filters
                        </button>
                        <select id="cmds-ssl-sort" aria-label="Sort certificates">
                            <option value="default">Recommended</option>
                            <option value="price-asc">Price: Low to High</option>
                            <option value="price-desc">Price: High to Low</option>
                        </select>
                    </div>
                </div>

                {{-- Table --}}
                <div class="cmds-ssl-table-wrap" role="region" aria-label="All SSL certificates" tabindex="0">
                    <table class="cmds-ssl-table">
                        <thead>
                            <tr>
                                <th scope="col">Certificate</th>
                                <th scope="col">Validation</th>
                                <th scope="col">Secures</th>
                                <th scope="col">Issued in</th>
                                <th scope="col">Price per year</th>
                                <th scope="col"><span class="cmds-sr-only">Order</span></th>
                            </tr>
                        </thead>

                        <tbody id="cmds-ssl-list">
                            @foreach ($allCertificates as [$name, $price, $from, $path, $brand, $validation, $coverage, $group])
                                <tr class="cmds-ssl-row" data-group="{{ $group }}" data-brand="{{ strtolower($brand) }}"
                                    data-price="{{ $price }}" data-order="{{ $loop->index }}"
                                    data-search="{{ strtolower("{$name} {$brand} {$validation} {$coverage}") }}"
                                    @if ($loop->index >= $visibleRows) hidden @endif>
                                    <th scope="row">
                                        <div class="cmds-ssl-main">
                                            <span class="cmds-brand-tile cmds-brand-{{ strtolower($brand) }}">{{ $brand }}</span>
                                            <div class="cmds-ssl-name">
                                                <strong>{{ $name }}</strong>
                                                @if (in_array($path, $popularPaths, true))
                                                    <small class="cmds-popular-tag"><i class="fa-solid fa-star" aria-hidden="true"></i> Most popular</small>
                                                @else
                                                    <small>{{ $catalogue[$group]['label'] }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </th>
                                    <td><span class="cmds-validation-badge is-{{ strtolower($validation) }}">{{ $validation }}</span></td>
                                    <td><span class="cmds-spec">{{ $coverage }}</span></td>
                                    <td><span class="cmds-spec">{{ $issuedIn[$validation] }}</span></td>
                                    <td>
                                        <div class="cmds-row-price">
                                            @if ($from)<small>From</small>@endif
                                            <strong>{{ $inr($price) }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ $storeUrl . $path }}" class="cmds-order-btn" aria-label="Order {{ $name }}">
                                            Order <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            {{-- No matching results --}}
                            <tr id="cmds-ssl-empty" hidden>
                                <td colspan="6">
                                    <div class="cmds-empty">
                                        <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                        <h3>No matching certificates found.</h3>
                                        <p>Try a different type, brand or budget.</p>
                                        <button type="button" id="cmds-ssl-empty-reset" class="cmds-btn cmds-btn-primary">Reset Filters</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="cmds-table-footer">
                    <p class="cmds-table-note">
                        <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                        Prices are per year and include 18% GST for Indian customers.
                    </p>

                    <button type="button" id="cmds-ssl-more" class="cmds-show-more" aria-expanded="false"
                        aria-controls="cmds-ssl-list" data-visible="{{ $visibleRows }}">
                        <span>View all {{ $byPath->count() }} certificates</span>
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- 06. VALIDATION LEVELS: bento grid (same layout as the WordPress page) --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmds-levels-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Validation levels</span>
                    <h2 id="cmds-levels-title">Which type of SSL do you need?</h2>
                    <p>Every certificate gives the same strong encryption. The difference is how much the certificate
                        authority checks about you before it is issued.</p>
                </header>

                <div class="cmds-bento-grid">
                    @foreach ($copy['validation_bento'] as $card)
                        <article class="cmds-bento-card cmds-bento-{{ $loop->iteration }} cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $card['label'] . ' ' . $card['title'], 'lock'), 'place' => 'top'])
                            <div class="cmds-bento-content">
                                <span class="cmds-bento-number">{{ $card['label'] }}</span>
                                <h3>{{ $card['title'] }}</h3>
                                <p>{{ $card['text'] }}</p>

                                <ul class="cmds-bento-list">
                                    @foreach ($card['points'] as $point)
                                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $point }}</li>
                                    @endforeach
                                </ul>

                                {{-- Type buttons open the matching tab in "All certificates" (ssl-catalogue.js) --}}
                                @if ($card['type'])
                                    <a href="#cmds-all-certificates" class="cmds-bento-btn" data-ssl-jump="{{ $card['type'] }}">
                                        {{ $card['cta'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                @else
                                    <a href="{{ route('contact') }}"
                                        class="cmds-bento-btn">{{ $card['cta'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                @endif
                            </div>

                            {{-- Card artwork: public/assets/images/ssl-bento-{dv|ov|ev|expert}.webp, otherwise HTML/CSS --}}
                            @php $bentoImage = 'assets/images/ssl-bento-' . ['dv', 'ov', 'ev', 'expert'][$loop->index] . '.webp'; @endphp
                            <div class="cmds-bento-art" aria-hidden="true">
                                @if (file_exists(public_path($bentoImage)))
                                    <img src="{{ asset($bentoImage) }}" {!! \App\Support\ImageSize::attr(public_path($bentoImage)) !!}
                                         class="cmds-bento-img" alt="" loading="lazy" decoding="async">
                                @else
                                @switch($card['slug'])
                                    @case('dv')
                                        <div class="cmds-art-dns">
                                            <div class="cmds-art-dv-url"><i class="fa-solid fa-lock"></i><b>https://</b>yourblog.in</div>
                                            <div class="cmds-art-dv-steps">
                                                <span><i class="fa-solid fa-circle-check"></i> Order placed</span>
                                                <span><i class="fa-solid fa-circle-check"></i> Domain ownership confirmed</span>
                                                <span><i class="fa-solid fa-circle-check"></i> Certificate issued</span>
                                            </div>
                                            <div class="cmds-art-dns-status"><i class="fa-solid fa-bolt"></i> Done in minutes</div>
                                        </div>
                                        @break
                                    @case('ov')
                                        <div class="cmds-art-cert">
                                            <div class="cmds-art-cert-head"><i class="fa-solid fa-certificate"></i> Certificate details</div>
                                            <dl>
                                                <div><dt>Issued to</dt><dd>yourbusiness.in</dd></div>
                                                <div><dt>Organisation</dt><dd>Your Business Pvt Ltd</dd></div>
                                                <div><dt>Country</dt><dd>India</dd></div>
                                            </dl>
                                            <span class="cmds-art-lock-chip"><i class="fa-solid fa-building-circle-check"></i> Business verified</span>
                                        </div>
                                        @break
                                    @case('ev')
                                        <div class="cmds-art-renew">
                                            <div class="cmds-art-renew-head">Assurance level <span class="cmds-art-meter"><i></i><i></i><i></i></span></div>
                                            <strong><i class="fa-solid fa-shield-halved"></i> Highest assurance</strong>
                                        </div>
                                        @break
                                    @case('help')
                                        <div class="cmds-art-mail">
                                            <span><i class="fa-solid fa-comment"></i> Which SSL do I need for my store?</span>
                                            <span class="is-reply"><i class="fa-solid fa-headset"></i> An OV or EV certificate. We'll set it up.</span>
                                        </div>
                                        @break
                                @endswitch
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 07. HOW IT WORKS --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmds-steps-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">How it works</span>
                    <h2 id="cmds-steps-title">From order to padlock in four steps.</h2>
                </header>

                <ol class="cmds-steps cmds-steps-cards">
                    @foreach ($copy['steps'] as [$icon, $title, $text])
                        <li class="cmds-step cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'lock')])
                            <span class="cmds-step-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 08. COMPARISON --}}
        <section class="cmds-section cmds-compare-section" aria-labelledby="cmds-compare-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Compare</span>
                    <h2 id="cmds-compare-title">Compare SSL certificate types at a glance.</h2>
                    <p>Our most popular certificate of each type, side by side. Every one gives the same 256-bit encryption.</p>
                </header>

                <div class="cmds-table-scroll" role="region" aria-label="SSL certificate comparison" tabindex="0">
                    <table class="cmds-table">
                        <thead>
                            <tr>
                                <th scope="col" class="cmds-table-corner">
                                    <span>Features</span>
                                    <small>Prices per year, incl. GST</small>
                                </th>
                                @foreach ($certificates as $cert)
                                    <th scope="col" @class(['cmds-table-plan', 'cmds-plan-' . $cert['key'], 'cmds-recommended' => $cert['popular']])>
                                        @if ($cert['popular'])
                                            <span class="cmds-table-ribbon"><i class="fa-solid fa-star" aria-hidden="true"></i> Most popular</span>
                                        @endif
                                        <span class="cmds-table-plan-icon"><i class="{{ $cert['icon'] }}" aria-hidden="true"></i></span>
                                        <span class="cmds-table-plan-name">{{ $typeNames[$cert['key']] }} SSL</span>
                                        <span class="cmds-table-price">{{ $inr($cert['price']) }}<small>/year</small></span>
                                        <a href="{{ $cert['url'] }}" class="cmds-table-order">
                                            Order now <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($copy['comparison_rows'] as [$icon, $label, $field])
                                <tr>
                                    <th scope="row">
                                        <span class="cmds-table-feature"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span>
                                    </th>
                                    @foreach ($certificates as $cert)
                                        @php $value = $field === true ? true : $cert[$field]; @endphp
                                        <td @class(['cmds-recommended' => $cert['popular']])>
                                            @if ($value === true)
                                                <i class="fa-solid fa-circle-check cmds-table-check" role="img" aria-label="Included"></i>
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

                <div class="cmds-compare-footer">
                    <p><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Need a different brand or multi-domain cover?</p>
                    <a href="#cmds-all-certificates" class="cmds-compare-link">
                        See all {{ $allCertificates->count() }} certificates <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        {{-- 09. FAQ --}}
        @include('components.faq')

        {{-- 10. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Not sure which certificate you need?</h2>
                        <p>Tell us about your website and our team will recommend the right SSL and help you install it.</p>
                    </div>
                    <a href="{{ route('contact') }}"
                        class="cmds-btn cmds-btn-white">Talk to an Expert <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
