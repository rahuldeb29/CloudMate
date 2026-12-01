@extends('layouts.app')

{{--
| VPS India, Managed VPS, Windows Hosting, Colocation and the city pages share this page. Everything shown comes from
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
@isset($page['canonical'])
    @section('canonical', $page['canonical'])
@endisset

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/company.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/product-pages.css') }}">
@endpush

@isset($page['lottie'])
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie_light.min.js" integrity="sha512-Pe5arL9TnWlLgXT1VY0d50tfo6J9bh0qM7irYJuACQcGz7mbIahBXZmNeav+46mTQBtPY170Vi89KDa4kd4QVg==" crossorigin="anonymous" referrerpolicy="no-referrer" defer></script>
        <script src="{{ asset('assets/js/lottie-hero.js') }}" defer></script>
    @endpush
@endisset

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
                        @isset($page['lottie'])
                            {{-- The card shows until the animation has loaded, and stays if it cannot --}}
                            <div data-lottie="{{ asset($page['lottie'][0]) }}">@include('components.profile-art', ['art' => $page['art']])</div>
                        @else
                            @include('components.profile-art', ['art' => $page['art']])
                        @endisset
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

        {{-- SELF-MANAGED VS MANAGED (optional) --}}
        @isset($page['compare'])
            @php [$compareTitle, $compareText, $first, $second, $rows] = $page['compare']; @endphp
            <section class="cmds-section" aria-labelledby="cmco-product-compare-title">
                <div class="cmds-container">
                    <header class="cmds-heading cmds-heading-center">
                        <span class="cmds-eyebrow">Compare</span>
                        <h2 id="cmco-product-compare-title">{{ $compareTitle }}</h2>
                        <p>{{ $compareText }}</p>
                    </header>
                    <div class="cmds-table-scroll cmpp-table" role="region" aria-label="{{ $compareTitle }}" tabindex="0">
                        <table class="cmds-table">
                            <thead>
                                <tr>
                                    <th scope="col" class="cmds-table-corner"><span>What's included</span></th>
                                    <th scope="col" class="cmds-table-plan"><span class="cmds-table-plan-name">{{ $first }}</span></th>
                                    <th scope="col" class="cmds-table-plan cmds-recommended"><span class="cmds-table-plan-name">{{ $second }}</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as [$icon, $label, $left, $right])
                                    <tr>
                                        <th scope="row"><span class="cmds-table-feature"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span></th>
                                        @foreach ([$left, $right] as $value)
                                            <td @class(['cmds-recommended' => $loop->last])>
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
        @endisset

        {{-- HOW IT WORKS (optional) --}}
        @isset($page['steps'])
            <section class="cmds-section cmds-tint" aria-labelledby="cmco-product-steps-title">
                <div class="cmds-container">
                    <header class="cmds-heading cmds-heading-center">
                        <span class="cmds-eyebrow">How it works</span>
                        <h2 id="cmco-product-steps-title">{{ $page['steps'][0] }}</h2>
                    </header>
                    @include('components.step-cards', ['steps' => $page['steps'][1]])
                </div>
            </section>
        @endisset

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
