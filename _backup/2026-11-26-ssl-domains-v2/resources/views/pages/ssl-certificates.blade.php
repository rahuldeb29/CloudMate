@extends('layouts.app')

@section('title', 'SSL Certificates India | DV, OV, EV & Wildcard SSL | CloudMate')
@section('meta_description', 'Buy SSL certificates in India from CloudMate. Comodo, Sectigo, DigiCert, GeoTrust and Thawte DV, Wildcard, OV and EV SSL from ₹723.94/year with expert support.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/ssl-domains.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/tabs.js') }}" defer></script>
@endpush

@php
    // Certificates and prices: config/cloudmate.php ('ssl_catalogue' and 'ssl'). Page copy: config/pages.php ('ssl').
    // Prices are ₹ per year including 18% GST, as on the CloudMate store.
    $catalogue = config('cloudmate.ssl_catalogue');
    $copy = config('pages.ssl');
    $storeUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/index.php/store/';

    // Always two decimals, as on the CloudMate store (₹723.94, ₹3,861.00), so price columns line up.
    $inr = static fn (float $amount): string => '₹' . number_format($amount, 2);

    // Store path => [name, price, "from" price?, path]
    $byPath = collect($catalogue)->flatMap(fn (array $group) => $group['certificates'])->keyBy(3);

    // Featured cards: add the product's name, price and order link from the catalogue.
    $certificates = array_map(fn (array $cert): array => $cert + [
        'name' => $byPath[$cert['product']][0],
        'price' => $byPath[$cert['product']][1],
        'url' => $storeUrl . $cert['product'],
    ], config('cloudmate.ssl'));

    $validationNames = ['DV' => 'Domain validated', 'OV' => 'Organisation validated', 'EV' => 'Extended validation'];
@endphp

{{-- Search engines: price range of the certificates shown on this page. --}}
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
                            <a href="mailto:{{ config('cloudmate.support_email') }}?subject={{ rawurlencode('SSL Certificate Advice') }}"
                                class="cmds-btn cmds-btn-outline">Talk to an Expert</a>
                        </div>
                    </div>

                    {{-- Illustration: a browser showing a valid certificate (HTML/CSS, no image) --}}
                    <div class="cmds-hero-visual" aria-hidden="true">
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
                    </div>
                </div>

                <div class="cmds-trust-strip">
                    @foreach ($copy['trust_points'] as [$icon, $text])
                        <div class="cmds-trust-item"><i class="{{ $icon }}" aria-hidden="true"></i><span>{{ $text }}</span></div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 02. FREE SSL WITH HOSTING --}}
        <section class="cmds-section cmds-section-flush" aria-labelledby="cmds-free-ssl-title">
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

        {{-- 03. CERTIFICATES --}}
        <section class="cmds-section" id="cmds-certificates" aria-labelledby="cmds-certificates-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">SSL Certificates</span>
                    <h2 id="cmds-certificates-title">Choose the right SSL certificate.</h2>
                    <p>Our most popular certificate of each type. Need something else? Browse all
                        <a href="#cmds-all-certificates" class="cmds-text-link">{{ $byPath->count() }} certificates</a> below.</p>
                </header>

                <div class="cmds-plan-grid">
                    @foreach ($certificates as $cert)
                        <article class="cmds-plan-card cmds-plan-{{ $cert['key'] }}">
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

        {{-- 04. ALL CERTIFICATES (tabs: assets/js/tabs.js; without JavaScript every group is shown) --}}
        <section class="cmds-section cmds-section-flush" id="cmds-all-certificates" aria-labelledby="cmds-all-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">All certificates</span>
                    <h2 id="cmds-all-title">Every SSL certificate we offer.</h2>
                    <p>Trusted brands including Comodo, Sectigo, DigiCert, GeoTrust and Thawte.</p>
                </header>

                <div class="cmds-catalogue" data-tabs>
                    <div class="cmds-tabs" role="tablist" aria-label="Certificate types">
                        @foreach ($catalogue as $key => $group)
                            <button type="button" class="cmds-tab {{ $loop->first ? 'is-active' : '' }}" role="tab"
                                id="cmds-tab-{{ $key }}" aria-controls="cmds-panel-{{ $key }}"
                                aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-tab="{{ $key }}">
                                {{ $group['label'] }} <span>{{ count($group['certificates']) }}</span>
                            </button>
                        @endforeach
                    </div>

                    @foreach ($catalogue as $key => $group)
                        <div class="cmds-table-scroll cmds-tab-panel" role="tabpanel" id="cmds-panel-{{ $key }}"
                            aria-labelledby="cmds-tab-{{ $key }}" data-tab-panel="{{ $key }}" tabindex="0">
                            <table class="cmds-table cmds-catalogue-table">
                                <caption class="cmds-sr-only">{{ $group['label'] }} SSL certificates</caption>
                                <thead>
                                    <tr>
                                        <th scope="col">Certificate</th>
                                        <th scope="col">Price per year</th>
                                        <th scope="col"><span class="cmds-sr-only">Order</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($group['certificates'] as [$name, $price, $from, $path])
                                        <tr>
                                            <th scope="row">{{ $name }}</th>
                                            <td>@if ($from)<small>From</small> @endif<strong>{{ $inr($price) }}</strong></td>
                                            <td><a href="{{ $storeUrl . $path }}" class="cmds-table-link">Order Now</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>

                <p class="cmds-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Prices are per year and include 18% GST for Indian customers.
                </p>
            </div>
        </section>

        {{-- 05. VALIDATION LEVELS --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmds-levels-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Validation levels</span>
                    <h2 id="cmds-levels-title">Which type of SSL do you need?</h2>
                    <p>Every certificate gives the same strong encryption. The difference is how much the certificate
                        authority checks about you before it is issued.</p>
                </header>

                <div class="cmds-level-grid">
                    @foreach ($copy['validation_levels'] as [$code, $name, $icon, $text, $issued, $checks, $bestFor])
                        <article class="cmds-level">
                            <div class="cmds-level-head">
                                <span class="cmds-level-code">{{ $code }}</span>
                                <h3>{{ $name }}</h3>
                            </div>
                            <p>{{ $text }}</p>
                            <dl>
                                <div><dt>Issued in</dt><dd>{{ $issued }}</dd></div>
                                <div><dt>What is checked</dt><dd>{{ $checks }}</dd></div>
                                <div><dt>Best for</dt><dd>{{ $bestFor }}</dd></div>
                            </dl>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 06. HOW IT WORKS --}}
        <section class="cmds-section" aria-labelledby="cmds-steps-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">How it works</span>
                    <h2 id="cmds-steps-title">From order to padlock in four steps.</h2>
                </header>

                <ol class="cmds-steps">
                    @foreach ($copy['steps'] as [$title, $text])
                        <li class="cmds-step">
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 07. BENEFITS --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmds-benefits-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Why SSL matters</span>
                    <h2 id="cmds-benefits-title">More than a padlock.</h2>
                    <p>An SSL certificate protects your visitors, your reputation and your search rankings.</p>
                </header>

                <div class="cmds-feature-grid cmds-feature-grid-4">
                    @foreach ($copy['benefits'] as [$icon, $title, $text])
                        <article class="cmds-feature">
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

        {{-- 08. COMPARISON --}}
        <section class="cmds-section" aria-labelledby="cmds-compare-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Compare</span>
                    <h2 id="cmds-compare-title">Compare SSL certificates at a glance.</h2>
                </header>

                <div class="cmds-table-scroll" role="region" aria-label="SSL certificate comparison" tabindex="0">
                    <table class="cmds-table">
                        <thead>
                            <tr>
                                <th scope="col">Features</th>
                                @foreach ($certificates as $cert)
                                    <th scope="col" @class(['cmds-recommended' => $cert['popular']])>
                                        {{ $cert['name'] }}
                                        <small>{{ $inr($cert['price']) }}/year</small>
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
                    <a href="mailto:{{ config('cloudmate.support_email') }}?subject={{ rawurlencode('SSL Certificate Advice') }}"
                        class="cmds-btn cmds-btn-white">Talk to an Expert <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
