@extends('layouts.app')

@section('title', 'Domain Name Registration India | .com, .in, .net | CloudMate')
@section('meta_description', 'Search and register your domain with CloudMate. .com, .in, .net, .org and more from ₹376.66/year, with free DNS management, domain lock and auto-renewal.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/ssl-domains.css') }}">
@endpush

@php
    // Extensions and prices: config/cloudmate.php ('domains'). Page copy: config/pages.php ('domains').
    // Each extension: [extension, description, starting price per year, popular?]
    $domains = config('cloudmate.domains');
    $copy = config('pages.domains');

    // ₹1,043.12, ₹910 (whole rupees without decimals)
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);

    // Searches and transfers run in the CloudMate client area (billing system),
    // using the same cart links as the live www.cloudmate.in/domains page.
    $cartUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/cart.php';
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

                <form class="cmds-search" action="{{ $cartUrl }}?a=add&amp;domain=register" method="post" role="search">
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

        {{-- 02. POPULAR EXTENSIONS --}}
        <section class="cmds-section" aria-labelledby="cmds-extensions-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Popular extensions</span>
                    <h2 id="cmds-extensions-title">Choose the right extension for your brand.</h2>
                    <p>Go global with .com or show customers you are local with .in.</p>
                </header>

                <div class="cmds-tld-grid">
                    @foreach ($domains as [$tld, $description, $price, $popular])
                        <article @class(['cmds-tld', 'is-popular' => $popular])>
                            @if ($popular)
                                <span class="cmds-tld-badge">POPULAR</span>
                            @endif
                            <h3>{{ $tld }}</h3>
                            <p>{{ $description }}</p>
                            <div class="cmds-price">
                                <strong>{{ $inr($price) }}</strong>
                                <span>/year</span>
                            </div>
                            <a href="#cmds-domain-search" @class(['cmds-btn', 'cmds-btn-primary' => $popular, 'cmds-btn-outline' => ! $popular])>
                                Search {{ $tld }}
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 03. PRICE TABLE --}}
        <section class="cmds-section cmds-tint" id="cmds-domain-pricing" aria-labelledby="cmds-pricing-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Domain pricing</span>
                    <h2 id="cmds-pricing-title">Simple, transparent domain prices.</h2>
                    <p>Starting prices per year for every extension we offer.</p>
                </header>

                <div class="cmds-table-scroll" role="region" aria-label="Domain prices" tabindex="0">
                    <table class="cmds-table cmds-domain-table">
                        <thead>
                            <tr>
                                <th scope="col">Extension</th>
                                <th scope="col" class="cmds-col-desc">Best for</th>
                                <th scope="col">Starting at</th>
                                <th scope="col"><span class="cmds-sr-only">Action</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($domains as [$tld, $description, $price])
                                <tr>
                                    <th scope="row"><span class="cmds-table-tld">{{ $tld }}</span></th>
                                    <td class="cmds-table-text cmds-col-desc">{{ $description }}</td>
                                    <td><strong>{{ $inr($price) }}</strong>/yr</td>
                                    <td><a href="#cmds-domain-search" class="cmds-table-link">Register {{ $tld }}</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="cmds-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Starting prices per year. Final pricing for your domain and term is shown at checkout.
                </p>
            </div>
        </section>

        {{-- 04. WHY CLOUDMATE --}}
        <section class="cmds-section" aria-labelledby="cmds-why-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Why CloudMate</span>
                    <h2 id="cmds-why-title">Everything you need to manage your domain.</h2>
                    <p>Register once and keep full control of your domain, DNS and renewals from one dashboard.</p>
                </header>

                <div class="cmds-feature-grid">
                    @foreach ($copy['features'] as [$icon, $title, $text])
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
                                <li class="cmds-step">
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
