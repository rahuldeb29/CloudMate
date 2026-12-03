@extends('layouts.app')

{{--
| PAGE: Reseller Plans (Master and Alpha)
| URL:  /reseller-plans   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Plans and prices ..... config/cloudmate.php "reseller_tiers"
|   Section text ......... config/pages.php "reseller_plans"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|   Plan cards ........... components/plan-card.blade.php (styles: assets/css/plan-card.css)
|   Google price data .... components/schema-offers.blade.php (structured data, not visible)
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Reseller Plans | Master & Alpha Reseller Hosting | CloudMate')
@section('meta_description', 'Start your own hosting business with CloudMate. Reseller, Master Reseller and Alpha Reseller plans with cPanel and WHM accounts, from ₹1,062/month, plus a free domain reseller programme.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@php
    // Plans: config/cloudmate.php ('reseller_tiers', from www.cloudmate.in/master-reseller and /alpha-reseller).
    // Copy: config/pages.php ('reseller_plans').
    $tiers = config('cloudmate.reseller_tiers');
    $copy = config('pages.reseller_plans');
    $cartUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/cart.php?a=add&pid=';
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);
    $allPlans = array_merge($tiers['master'], $tiers['alpha']);

    // Card feature list for one plan
    $features = static fn (array $plan): array => array_values(array_filter([
        $plan['cpanel'] . ' cPanel accounts',
        $plan['whm'] . ' WHM accounts',
        $plan['master_whm'] ? $plan['master_whm'] . ' Master WHM accounts' : null,
        'Unlimited websites',
        $plan['storage'] . ' storage',
        $plan['resources'] . ' CPU',
        'Unlimited mailboxes and MySQL',
    ]));
@endphp

@push('seo')
    @include('components.schema-offers', ['name' => 'Reseller Hosting Plans', 'prices' => array_column($allPlans, 'price')])
@endpush

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO --}}
        <section class="cmds-hero cmds-hero-centered cmco-hero" aria-labelledby="cmco-rp-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Reseller Plans</span>

                <h1 id="cmco-rp-title">Start your own <span>hosting business.</span></h1>

                <p class="cmds-hero-description">
                    Host your clients' websites, create your own resellers or sell domains. Pick the reseller tier that
                    matches the size of your business, and move up as you grow.
                </p>

                <div class="cmds-hero-actions">
                    <a href="#cmco-master" class="cmds-btn cmds-btn-primary">View Reseller Plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                    <a href="#cmco-rp-compare" class="cmds-btn cmds-btn-outline">Compare Plans</a>
                </div>
            </div>
        </section>

        {{-- 02. RESELLER TIERS: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-rp-tiers-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> Reseller programmes</span>
                    <h2 id="cmco-rp-tiers-title">Four ways to resell with CloudMate.</h2>
                    <p>From hosting your first client to running your own hosting brand.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 03. MASTER RESELLER PLANS --}}
        <section class="cmds-section" id="cmco-master" aria-labelledby="cmco-master-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Master Reseller</span>
                    <h2 id="cmco-master-title">Create and sell reseller accounts.</h2>
                    <p>WHM accounts let you set up your own resellers, each with their own cPanel clients.</p>
                </header>

                <div class="cm-plan-grid" style="--plan-cols: {{ min(count($tiers['master']), 4) }}">
                    @foreach ($tiers['master'] as $plan)
                        @include('components.plan-card', [
                            'name' => $plan['name'],
                            'icon' => str_contains($plan['name'], 'SSD') ? 'fa-solid fa-bolt' : 'fa-solid fa-hard-drive',
                            'description' => $plan['tagline'],
                            'price' => $inr($plan['price']),
                            'period' => '/month',
                            'tag' => 'Master Reseller · ' . (str_contains($plan['name'], 'SSD') ? 'SSD' : 'HDD'),
                            'url' => $cartUrl . $plan['pid'],
                            'accent' => str_contains($plan['name'], 'SSD') ? 'wildcard' : 'default',
                            'features' => $features($plan),
                        ])
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 04. ALPHA RESELLER PLANS --}}
        <section class="cmds-section cmds-tint" id="cmco-alpha" aria-labelledby="cmco-alpha-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Alpha Reseller</span>
                    <h2 id="cmco-alpha-title">Run a full hosting network.</h2>
                    <p>Master WHM accounts let you create Master Resellers of your own, for the largest reseller businesses.</p>
                </header>

                <div class="cm-plan-grid" style="--plan-cols: {{ min(count($tiers['alpha']), 4) }}">
                    @foreach ($tiers['alpha'] as $plan)
                        @include('components.plan-card', [
                            'name' => $plan['name'],
                            'icon' => 'fa-solid fa-crown',
                            'description' => $plan['tagline'],
                            'price' => $inr($plan['price']),
                            'period' => '/month',
                            'tag' => 'Alpha Reseller · ' . (str_contains($plan['name'], 'SSD') ? 'SSD' : 'HDD'),
                            'url' => $cartUrl . $plan['pid'],
                            'accent' => 'business',
                            'features' => $features($plan),
                        ])
                    @endforeach
                </div>

                <p class="cmds-note">
                    <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                    Prices are per month and include 18% GST for Indian customers.
                </p>
            </div>
        </section>

        {{-- 05. SIDE-BY-SIDE TABLE --}}
        <section class="cmds-section cmds-compare-section" id="cmco-rp-compare" aria-labelledby="cmco-rp-compare-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Compare</span>
                    <h2 id="cmco-rp-compare-title">Every reseller plan, side by side.</h2>
                    <p>Master plans for selling reseller accounts, Alpha plans for running Master Resellers of your own.</p>
                </header>

                <div class="cmds-table-scroll" role="region" aria-label="Reseller plan comparison" tabindex="0">
                    <table class="cmds-table cmco-table-wide">
                        <thead>
                            <tr>
                                <th scope="col" class="cmds-table-corner">
                                    <span>Features</span>
                                    <small>Prices per month, incl. GST</small>
                                </th>
                                @foreach ($allPlans as $plan)
                                    <th scope="col" @class(['cmds-table-plan', 'cmds-plan-business' => $plan['master_whm']])>
                                        <span class="cmds-table-plan-icon"><i class="fa-solid {{ $plan['master_whm'] ? 'fa-crown' : 'fa-sitemap' }}" aria-hidden="true"></i></span>
                                        <span class="cmds-table-plan-name">{{ $plan['name'] }}</span>
                                        <span class="cmds-table-price">{{ $inr($plan['price']) }}<small>/mo</small></span>
                                        <a href="{{ $cartUrl . $plan['pid'] }}" class="cmds-table-order">Order now <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($copy['rows'] as [$icon, $label, $field])
                                <tr>
                                    <th scope="row"><span class="cmds-table-feature"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span></th>
                                    @foreach ($allPlans as $plan)
                                        @php $value = $field === null ? 'Unlimited' : $plan[$field]; @endphp
                                        <td>
                                            @if ($value === null)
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
                    <p><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Hosting just a few client websites?</p>
                    <a href="{{ route('reseller-hosting') }}" class="cmds-compare-link">See Reseller Hosting <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

        {{-- 06. INCLUDED IN EVERY PLAN --}}
        <section class="cmds-section" aria-labelledby="cmco-rp-included-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Included in every plan</span>
                    <h2 id="cmco-rp-included-title">Everything your clients need.</h2>
                </header>

                <div class="cmds-feature-grid cmds-feature-grid-4">
                    @foreach ($copy['included'] as [$icon, $title, $text])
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

        {{-- 07. FAQ --}}
        @include('components.faq')

        {{-- 08. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-store" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Questions about reselling?</h2>
                        <p>See how we support resellers, from WHM guides to free client migration.</p>
                    </div>
                    <a href="{{ route('reseller-support') }}" class="cmds-btn cmds-btn-white">Reseller Support <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
