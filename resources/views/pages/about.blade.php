@extends('layouts.app')

{{--
| PAGE: About Us
| URL:  /about-us   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Company details ...... config/cloudmate.php "company"
|   Section text ......... config/pages.php "about"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'About CloudMate | Web Hosting, Servers & Cloud Since 2020')
@section('meta_description', 'CloudMate, part of LHY Technologies, has provided reliable, scalable and secure web hosting, dedicated servers, KVM VPS, cloud and domains to businesses since 2020.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@php
    // Page copy: config/pages.php ('about'). Company details: config/cloudmate.php ('company').
    $copy = config('pages.about');
    $company = config('cloudmate.company');
@endphp

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO (no trust strip on this page) --}}
        <section class="cmds-hero cmco-hero" aria-labelledby="cmco-about-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">About CloudMate</span>

                        <h1 id="cmco-about-title">Reliable hosting <span>for every business.</span></h1>

                        <p class="cmds-hero-description">
                            Since {{ $company['since'] }}, CloudMate has provided reliable, scalable and secure internet
                            solutions for individuals and businesses of all sizes, from a first website to dedicated
                            servers and public cloud.
                        </p>

                        <div class="cmds-hero-actions">
                            <a href="#cmco-services" class="cmds-btn cmds-btn-primary">
                                Explore Our Services <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </a>
                            <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-outline">Contact Us</a>
                        </div>
                    </div>

                    {{-- Illustration: company profile card (HTML/CSS, no image) --}}
                    {{-- Hero image: public/assets/images/about-hero.webp; the HTML/CSS illustration is the fallback --}}
                    <div class="cmds-hero-visual" @if (! file_exists(public_path('assets/images/about-hero.webp'))) aria-hidden="true" @endif>
                        @if (file_exists(public_path('assets/images/about-hero.webp')))
                            <img src="{{ asset('assets/images/about-hero.webp') }}" {!! \App\Support\ImageSize::attr(public_path('assets/images/about-hero.webp')) !!}
                                 class="cmds-hero-img" alt="CloudMate: a support agent, server racks and an online store. Since 2020, Jaipur, India" fetchpriority="high" decoding="async">
                        @else
                        <div class="cmco-profile">
                            <div class="cmco-profile-head">
                                <span class="cmco-profile-logo"><i class="fa-solid fa-cloud"></i></span>
                                <div>
                                    <strong>CloudMate.in</strong>
                                    <small>Part of {{ $company['parent'] }}</small>
                                </div>
                            </div>
                            <div class="cmco-profile-services">
                                <span><i class="fa-solid fa-server"></i> Web Hosting</span>
                                <span><i class="fa-solid fa-hard-drive"></i> Dedicated Servers</span>
                                <span><i class="fa-solid fa-layer-group"></i> KVM VPS</span>
                                <span><i class="fa-solid fa-cloud"></i> Public Cloud</span>
                                <span><i class="fa-solid fa-bolt"></i> CDN</span>
                                <span><i class="fa-solid fa-globe"></i> Domains &amp; SSL</span>
                            </div>
                            <div class="cmco-profile-foot">
                                <span><i class="fa-solid fa-location-dot"></i>Jaipur, India</span>
                                <span><i class="fa-solid fa-circle-check"></i>Serving since {{ $company['since'] }}</span>
                            </div>
                        </div>
                        <div class="cmds-float cmds-float-top"><i class="fa-solid fa-headset"></i> 24x7 ticket support</div>
                        <div class="cmds-float cmds-float-bottom"><i class="fa-solid fa-shield-halved"></i> Secure by design</div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- 02. WHO WE ARE --}}
        <section class="cmds-section" aria-labelledby="cmco-overview-title">
            <div class="cmds-container">
                <div class="cmco-overview">
                    <div>
                        <header class="cmds-heading">
                            <span class="cmds-eyebrow">Who we are</span>
                            <h2 id="cmco-overview-title">A cloud provider built on reliability.</h2>
                        </header>

                        <div class="cmco-prose">
                            <p>
                                CloudMate is a cloud provider offering <strong>web hosting, dedicated servers, KVM-based
                                virtual machines, an OpenStack-based public cloud and a content delivery network</strong>.
                            </p>
                            <p>
                                Since {{ $company['since'] }}, CloudMate.in, a wholly owned subsidiary of
                                {{ $company['parent'] }}, has delivered reliable, scalable and secure internet solutions to
                                individuals and businesses of every size.
                            </p>
                            <p>
                                We take pride in three things: strong performance and reliability, next-generation
                                application security, and responsive customer service around the clock.
                            </p>
                        </div>
                    </div>

                    <div class="cmco-stats">
                        @foreach ($copy['stats'] as [$value, $label])
                            <div class="cmco-stat cm-scene-card">
                                @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $value . ' ' . $label, 'pin')])
                                <strong>{{ $value }}</strong>
                                <span>{{ $label }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- 03. WHAT WE DO: bento grid --}}
        <section class="cmds-section cmds-bento-section" id="cmco-services" aria-labelledby="cmco-services-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-cubes" aria-hidden="true"></i> What we do</span>
                    <h2 id="cmco-services-title">Everything your business needs online.</h2>
                    <p>Hosting, servers, cloud, domains and security from one provider, backed by one support team.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 04. VALUES --}}
        <section class="cmds-section" aria-labelledby="cmco-values-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">What we stand for</span>
                    <h2 id="cmco-values-title">The principles behind every service.</h2>
                </header>

                <div class="cmds-feature-grid cmds-feature-grid-4">
                    @foreach ($copy['values'] as [$icon, $title, $text])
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

        {{-- 05. PARENT COMPANY --}}
        <section class="cmds-section cmds-section-flush" aria-labelledby="cmco-parent-title">
            <div class="cmds-container">
                <div class="cmco-parent">
                    <span class="cmco-parent-icon"><i class="fa-solid fa-building" aria-hidden="true"></i></span>
                    <div>
                        <span class="cmds-eyebrow">Our parent company</span>
                        <h2 id="cmco-parent-title">Part of {{ $company['parent'] }}.</h2>
                        <p>CloudMate.in is a wholly owned subsidiary of {{ $company['parent'] }}. CloudMate is a registered
                            trademark of {{ $company['parent'] }}.</p>
                    </div>
                    <div class="cmco-parent-links">
                        <a href="{{ $company['parent_url'] }}" class="cmco-ghost-btn is-solid" target="_blank" rel="noopener">
                            Visit {{ $company['parent'] }} <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                        <a href="{{ $company['careers_url'] }}" class="cmco-ghost-btn" target="_blank" rel="noopener">Careers</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- 06. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-handshake" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Let's build something reliable together.</h2>
                        <p>Tell us what you're building and our team will help you choose the right hosting, server or cloud plan.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-white">Contact Us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
