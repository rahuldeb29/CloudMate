@extends('layouts.app')

{{--
| VPS India, Windows Hosting and Colocation share this page. Everything shown comes from
| config/products.php, by $product (set on the route). Same design as Cloud Servers.
--}}
@php
    $page = config('products.' . $product);
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);
    $accents = ['default', 'wildcard', 'business', 'extended'];
    [$calloutTitle, $calloutText, $calloutLinks] = $page['callout'];
    [$finalIcon, $finalTitle, $finalText] = $page['final'];
@endphp

@section('title', $page['title'])
@section('meta_description', $page['description'])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/company.css') }}">
@endpush

@push('seo')
    @include('components.schema-offers', ['name' => $page['name'], 'prices' => array_column($page['plans'], 'price')])
@endpush

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO --}}
        <section class="cmds-hero cmco-hero" aria-labelledby="cmco-product-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">{{ $page['name'] }}</span>

                        <h1 id="cmco-product-title">{{ $page['heading'][0] }} <span>{{ $page['heading'][1] }}</span></h1>

                        <p class="cmds-hero-description">{{ $page['intro'] }}</p>

                        <div class="cmds-hero-highlights">
                            @foreach ($page['highlights'] as [$icon, $title, $text])
                                <div class="cmds-highlight">
                                    <span class="cmds-highlight-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                                    <div><strong>{{ $title }}</strong><small>{{ $text }}</small></div>
                                </div>
                            @endforeach
                        </div>

                        <div class="cmds-hero-actions">
                            <a href="#cmco-product-plans" class="cmds-btn cmds-btn-primary">View Plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-outline">Talk to an Expert</a>
                        </div>
                    </div>

                    {{-- Illustration (HTML/CSS, no image) --}}
                    <div class="cmds-hero-visual" aria-hidden="true">
                        <div class="cmco-profile">
                            <div class="cmco-profile-head">
                                <span class="cmco-profile-logo"><i class="{{ $page['art']['icon'] }}"></i></span>
                                <div>
                                    <strong>{{ $page['art']['name'] }}</strong>
                                    <small>{{ $page['art']['text'] }}</small>
                                </div>
                            </div>
                            <div class="cmco-profile-services">
                                @foreach ($page['art']['specs'] as [$icon, $text])
                                    <span><i class="{{ $icon }}"></i> {{ $text }}</span>
                                @endforeach
                            </div>
                            <div class="cmco-profile-foot">
                                @foreach ($page['art']['foot'] as [$icon, $text])
                                    <span><i class="{{ $icon }}"></i>{{ $text }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 02. PLANS --}}
        <section class="cmds-section" id="cmco-product-plans" aria-labelledby="cmco-product-plans-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">{{ $page['plans_eyebrow'] }}</span>
                    <h2 id="cmco-product-plans-title">{{ $page['plans_heading'] }}</h2>
                    <p>{{ $page['plans_text'] }}</p>
                </header>

                <div @class(['cmds-plan-grid', 'cmco-plan-grid-3' => count($page['plans']) === 3])>
                    @foreach ($page['plans'] as $plan)
                        @include('components.plan-card', [
                            'name' => $plan['name'],
                            'icon' => $plan['icon'],
                            'description' => $plan['text'],
                            'price' => $inr($plan['price']),
                            'period' => $plan['period'] ?? '/month',
                            'tag' => $plan['tag'],
                            'url' => $plan['url'] ?? route('contact'),
                            'cta' => $plan['cta'] ?? 'Order Now',
                            'accent' => $accents[$loop->index % 4],
                            'features' => $plan['features'],
                        ])
                    @endforeach
                </div>

                <p class="cmds-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> {{ $page['note'] }}</p>
            </div>
        </section>

        {{-- 03. INCLUDED / OPTIONS --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmco-product-specs-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">What you get</span>
                    <h2 id="cmco-product-specs-title">{{ $page['specs_heading'] }}</h2>
                </header>

                <div class="cmco-spec-grid">
                    @foreach ($page['specs'] as [$icon, $value, $label])
                        <div class="cmco-spec">
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <strong>{{ $value }}</strong>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 04. ALTERNATIVES --}}
        <section class="cmds-section" aria-labelledby="cmco-product-other-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-scale-balanced" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmco-product-other-title">{{ $calloutTitle }}</h2>
                        <p>{{ $calloutText }}</p>
                    </div>
                    <div class="cmds-callout-links">
                        @foreach ($calloutLinks as [$label, $name])
                            <a href="{{ route($name) }}" class="cmds-btn {{ $loop->first ? 'cmds-btn-primary' : 'cmds-btn-outline' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- 05. FAQ --}}
        @include('components.faq')

        {{-- 06. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="{{ $finalIcon }}" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>{{ $finalTitle }}</h2>
                        <p>{{ $finalText }}</p>
                    </div>
                    <a href="#cmco-product-plans" class="cmds-btn cmds-btn-white">View Plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
