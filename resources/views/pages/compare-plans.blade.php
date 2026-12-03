@extends('layouts.app')

{{--
| PAGE: Compare Plans
| URL:  /compare-plans   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   All plans ............ config/cloudmate.php "plans"
|   Section text ......... config/pages.php "compare"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
| Script:  public/assets/js/plan-finder.js ("What are you building?" finder)
--}}

@section('title', 'Compare Hosting Plans | Shared, Cloud, VPS, Dedicated | CloudMate')
@section('meta_description', 'Compare CloudMate shared, WordPress, cloud, VPS, dedicated and reseller hosting side by side. See starting prices, resources and control, and find the right plan.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@push('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/plan-finder.js') }}" defer></script>
@endpush

@php
    // Copy: config/pages.php ('compare'). Starting prices come from each page's plans in config/cloudmate.php.
    $copy = config('pages.compare');
    $plans = config('cloudmate.plans');
    $number = static fn ($value): float => (float) str_replace(',', '', (string) $value);

    $prices = [
        'shared' => min(array_map(fn ($plan) => $number($plan['price']), $plans['shared'])),
        'wordpress' => min(array_map(fn ($plan) => $number($plan['price']), $plans['wordpress'])),
        'cloud' => min(array_column($plans['cloud'], 'monthly')),
        'vps' => min(array_column($plans['vps'], 'price')),
        'dedicated' => min(array_column($plans['dedicated'], 7)),
        'reseller' => min(array_column($plans['reseller'], 'monthly')),
    ];

    // ₹70.80, ₹149, ₹6,500 (decimals only when there are paise)
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);
@endphp

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO + PLAN FINDER --}}
        <section class="cmds-hero cmds-hero-centered cmco-hero" aria-labelledby="cmco-compare-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Compare Plans</span>

                <h1 id="cmco-compare-title">Find the right hosting <span>for what you're building.</span></h1>

                <p class="cmds-hero-description">
                    Shared, WordPress, cloud, VPS, dedicated or reseller hosting? Compare them side by side, or tell us what
                    you're building and we'll point you to the right one.
                </p>

                <div class="cmco-finder" data-plan-finder>
                    <p class="cmco-finder-label">What are you building?</p>
                    <div class="cmco-topics">
                        @foreach ($copy['finder'] as [$icon, $label, $type])
                            <button type="button" class="cmco-topic" data-finder="{{ $type }}">
                                <i class="{{ $icon }}" aria-hidden="true"></i> {{ $label }}
                            </button>
                        @endforeach
                    </div>
                    <p class="cmco-finder-result" id="cmco-finder-result" aria-live="polite" hidden></p>
                    <div class="cmco-finder-card" id="cmco-finder-card" hidden></div>
                </div>
            </div>
        </section>

        {{-- 02. HOSTING TYPES --}}
        <section class="cmds-section" id="cmco-types" aria-labelledby="cmco-types-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Hosting types</span>
                    <h2 id="cmco-types-title">Six ways to host with CloudMate.</h2>
                    <p>From a first blog to a fleet of servers, every plan is backed by 24/7 support from our team.</p>
                </header>

                <div class="cmco-type-grid">
                    @foreach ($copy['types'] as $key => $type)
                        <article class="cmco-type-card cm-scene-card" id="cmco-type-{{ $key }}" data-type="{{ $key }}"
                            data-name="{{ $type['name'] }}" data-price="{{ $inr($prices[$key]) }}" data-url="{{ route($type['route']) }}">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($type['icon'], $type['name'], 'website'), 'place' => 'top'])
                            <span class="cmco-type-match"><i class="fa-solid fa-star" aria-hidden="true"></i> Recommended for you</span>
                            <div class="cmco-type-head">
                                <span class="cmco-link-icon"><i class="{{ $type['icon'] }}" aria-hidden="true"></i></span>
                                <div>
                                    <h3>{{ $type['name'] }}</h3>
                                    <small>{{ $type['best_for'] }}</small>
                                </div>
                            </div>
                            <p>{{ $type['summary'] }}</p>
                            <div class="cmco-type-foot">
                                <span class="cmco-type-price"><small>Starting at</small><strong>{{ $inr($prices[$key]) }}</strong><em>/mo</em></span>
                                <a href="{{ route($type['route']) }}" class="cmds-btn cmds-btn-outline">View Plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 03. SIDE-BY-SIDE TABLE (dark band, same style as the SSL comparison) --}}
        <section class="cmds-section cmds-compare-section" aria-labelledby="cmco-table-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Side by side</span>
                    <h2 id="cmco-table-title">Compare hosting types at a glance.</h2>
                    <p>Starting prices are per month. See each page for every plan and billing option.</p>
                </header>

                <div class="cmds-table-scroll" role="region" aria-label="Hosting type comparison" tabindex="0">
                    <table class="cmds-table cmco-table-wide">
                        <thead>
                            <tr>
                                <th scope="col" class="cmds-table-corner">
                                    <span>Features</span>
                                    <small>Prices per month</small>
                                </th>
                                @foreach ($copy['types'] as $key => $type)
                                    <th scope="col" class="cmds-table-plan">
                                        <span class="cmds-table-plan-icon"><i class="{{ $type['icon'] }}" aria-hidden="true"></i></span>
                                        <span class="cmds-table-plan-name">{{ $type['name'] }}</span>
                                        <span class="cmds-table-price">{{ $inr($prices[$key]) }}<small>/mo</small></span>
                                        <a href="{{ route($type['route']) }}" class="cmds-table-order">View plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (array_slice($copy['rows'], 1) as [$icon, $label, $field])
                                <tr>
                                    <th scope="row"><span class="cmds-table-feature"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span></th>
                                    @foreach ($copy['types'] as $type)
                                        <td>{{ $type[$field] }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr>
                                <th scope="row"><span class="cmds-table-feature"><i class="fa-solid fa-headset" aria-hidden="true"></i>24/7 support</span></th>
                                @foreach ($copy['types'] as $type)
                                    <td><i class="fa-solid fa-circle-check cmds-table-check" role="img" aria-label="Included"></i></td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- 04. WHICH IS RIGHT FOR YOU: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-guide-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-compass" aria-hidden="true"></i> Choosing a plan</span>
                    <h2 id="cmco-guide-title">Which hosting is right for you?</h2>
                    <p>Start where you are today. You can move to a bigger plan or a different type of hosting as you grow.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 05. FAQ --}}
        @include('components.faq')

        {{-- 06. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-compass" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Still not sure which plan fits?</h2>
                        <p>Tell us about your website or project and our team will recommend the right plan.</p>
                    </div>
                    <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-white">Talk to an Expert <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
