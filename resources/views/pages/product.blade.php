@extends('layouts.app')

{{--
| PAGE: Product pages (one view, many URLs)
| URL:  /vps-india, /managed-vps, /colocation, /windows-hosting, city pages ...   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Which URLs ........... routes/web.php loops over the keys of config/products.php
|   All page content ..... config/products.php [page key]
|   Hero image, bento .... config/page_design.php [page key]
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|   Plan cards ........... components/plan-card.blade.php (styles: assets/css/plan-card.css)
|   Google price data .... components/schema-offers.blade.php (structured data, not visible)
|   Number strip ......... components/stat-strip.blade.php (works out its numbers from config)
|
| Styles:  public/assets/css/company.css, ssl-domains.css, product-pages.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
| Script:  public/assets/js/lottie-hero.js (animated hero, where set)
--}}

{{--
| VPS India, Managed VPS, Windows Hosting, Colocation and the city pages share this page. Everything shown comes from
| config/products.php, by $product (set on the route). Same design as Cloud Servers.
--}}
@php
    $page = config('products.' . $product);
    $design = config('page_design.' . $product);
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
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/product-pages.css') }}">
@endpush

@isset($page['lottie'])
    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie_light.min.js" integrity="sha512-Pe5arL9TnWlLgXT1VY0d50tfo6J9bh0qM7irYJuACQcGz7mbIahBXZmNeav+46mTQBtPY170Vi89KDa4kd4QVg==" crossorigin="anonymous" referrerpolicy="no-referrer" defer></script>
        <script src="{{ \App\Support\Asset::url('assets/js/lottie-hero.js') }}" defer></script>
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
                    <div class="cmds-hero-visual" @isset($page['lottie']) aria-hidden="true" @endisset>
                        @isset($page['lottie'])
                            {{-- The card shows until the animation has loaded, and stays if it cannot --}}
                            <div data-lottie="{{ asset($page['lottie'][0]) }}">@include('components.profile-art', ['art' => $page['art']])</div>
                        @else
                        <img src="{{ asset('assets/images/' . $design['image'][0]) }}" {!! \App\Support\ImageSize::attr(public_path('assets/images/' . $design['image'][0])) !!}
                             class="cmds-hero-img cmpp-hero-img" alt="{{ $design['image'][1] }}" fetchpriority="high" decoding="async">
                        @endisset
                    </div>
                </div>

                <div class="cmds-trust-strip">
                    @foreach ($design['trust'] as [$icon, $text])
                        <div class="cmds-trust-item"><i class="{{ $icon }}" aria-hidden="true"></i> {{ $text }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- At a glance (redesign, components/stat-strip.blade.php) --}}
        @include('components.stat-strip')

        {{-- 02. PLANS --}}
        <section class="cmds-section" id="cmco-product-plans" aria-labelledby="cmco-product-plans-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">{{ $page['plans_eyebrow'] }}</span>
                    <h2 id="cmco-product-plans-title">{{ $page['plans_heading'] }}</h2>
                    <p>{{ $page['plans_text'] }}</p>
                </header>

                <div class="cm-plan-grid" style="--plan-cols: {{ min(count($page['plans']), 4) }}">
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
                            'ribbon' => $plan['name'] === $design['popular'] ? 'RECOMMENDED' : null,
                        ])
                    @endforeach
                </div>

                <p class="cmds-note"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> {{ $page['note'] }}</p>
            </div>
        </section>

        {{-- Signature sections (redesign; shown only while the page has a theme in config/theme.php) --}}
        @if ($product === 'colocation' && config('theme.pages.colocation'))
            @include('components.sig-rack-picker')
        @endif

        {{-- BENTO GRID (config/page_design.php) --}}
        @php [[$bentoEyebrow, $bentoTitle, $bentoText], $bentoCards] = $design['bento']; @endphp
        <section class="cmds-section cmds-bento-section" id="cmpp-why" aria-labelledby="cmpp-why-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-cloud" aria-hidden="true"></i> {{ $bentoEyebrow }}</span>
                    <h2 id="cmpp-why-title">{{ $bentoTitle }}</h2>
                    <p>{{ $bentoText }}</p>
                </header>
                @include('components.bento-grid', ['cards' => $bentoCards])
            </div>
        </section>

        {{-- EVERY PLAN SIDE BY SIDE (dark band). Columns: 'rows' in config/products.php. --}}
        @if (count($page['plans']) > 3 && ! isset($page['lottie']))
            <section class="cmds-section cmds-compare-section" id="cmco-product-table" aria-labelledby="cmco-product-table-title">
                <div class="cmds-container">
                    <header class="cmds-heading cmds-heading-center">
                        <span class="cmds-eyebrow">Compare</span>
                        <h2 id="cmco-product-table-title">Every plan, side by side.</h2>
                        <p>{{ $page['note'] }}</p>
                    </header>
                    <div class="cmds-table-scroll" role="region" aria-label="All {{ $page['name'] }} plans compared" tabindex="0">
                        <table class="cmds-table cmpp-all-table">
                            <thead>
                                <tr>
                                    <th scope="col" class="cmds-table-corner"><span>Plan</span></th>
                                    @foreach ($page['rows'] as [$icon, $label])
                                        <th scope="col"><i class="{{ $icon }}" aria-hidden="true"></i> {{ $label }}</th>
                                    @endforeach
                                    <th scope="col">Price a month</th>
                                    <th scope="col"><span class="cmpp-sr">Order</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($page['plans'] as $plan)
                                    <tr @class(['is-popular' => $plan['name'] === $design['popular']])>
                                        <th scope="row">{{ $plan['name'] }}</th>
                                        @foreach ($page['rows'] as $row)
                                            <td>{{ preg_replace($row[3] ?? '/^$/', '', $plan['features'][$row[2]]) }}</td>
                                        @endforeach
                                        <td><strong>{{ $inr($plan['price']) }}</strong></td>
                                        <td><a class="cmds-table-order" href="{{ $plan['url'] ?? route('contact') }}" aria-label="Order {{ $plan['name'] }}">Order <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif

        {{-- 03. INCLUDED / OPTIONS --}}
        @unless (isset($page['lottie']))
        <section class="cmds-section" id="cmco-product-specs" aria-labelledby="cmco-product-specs-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">What you get</span>
                    <h2 id="cmco-product-specs-title">{{ $page['specs_heading'] }}</h2>
                </header>

                <div class="cmco-spec-grid">
                    @foreach ($page['specs'] as [$icon, $value, $label])
                        <div class="cmco-spec cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $label . ' ' . $value, 'server')])
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <strong>{{ $value }}</strong>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endunless

        @if ($product === 'managed-vps' && config('theme.pages.managed-vps'))
            @include('components.sig-managed-day')
        @endif

        {{-- SELF-MANAGED VS MANAGED (optional) --}}
        @isset($page['compare'])
            @php
                $compare = $page['compare'];
                // "Included as standard" score per plan: out of the rows where at least one plan includes it
                $isIncluded = fn ($v) => $v === true || (is_string($v) && ! in_array($v, ['Paid option', 'Optional'], true));
                $allRows = collect($compare['groups'])->flatMap(fn ($g) => $g[1]);
                $scoredRows = $allRows->filter(fn ($r) => $isIncluded($r[2]) || $isIncluded($r[3]));
                $scores = [$scoredRows->filter(fn ($r) => $isIncluded($r[2]))->count(), $scoredRows->filter(fn ($r) => $isIncluded($r[3]))->count()];
                $scoreOf = $scoredRows->count();
            @endphp
            <section class="cmds-section cmds-compare-section cmvc-section" id="cmco-product-compare" aria-labelledby="cmco-product-compare-title">
                <div class="cmds-container">
                    <header class="cmds-heading cmds-heading-center">
                        <span class="cmds-eyebrow">Compare</span>
                        <h2 id="cmco-product-compare-title">{{ $compare['title'] }}</h2>
                        <p>{{ $compare['text'] }}</p>
                    </header>

                    <div class="cmvc" role="region" aria-label="{{ $compare['title'] }}" tabindex="0">
                        <table class="cmvc-table">
                            <caption class="cmpp-sr">{{ $compare['title'] }}: what is included with each option</caption>
                            <colgroup><col class="cmvc-col-feature"><col><col class="cmvc-col-pick"></colgroup>
                            <thead>
                                <tr>
                                    <td class="cmvc-corner">
                                        <strong>What's included</strong>
                                        <small>Same VPS hardware on both</small>
                                        <ul class="cmvc-key" aria-hidden="true">
                                            <li><span class="cmvc-yes"><i class="fa-solid fa-check"></i></span> Included</li>
                                            <li><span class="cmvc-addon"><i class="fa-solid fa-plus"></i></span> Paid add-on</li>
                                            <li><span class="cmvc-no"><i class="fa-solid fa-xmark"></i></span> Not included</li>
                                        </ul>
                                    </td>
                                    @foreach ($compare['plans'] as [$planName, $planIcon, $planWho, $planPrice, [$planCta, $planLink]])
                                        <th scope="col" @class(['cmvc-plan', 'is-pick' => $loop->last])>
                                            @if ($loop->last)
                                                <span class="cmvc-ribbon"><i class="fa-solid fa-star" aria-hidden="true"></i> Recommended</span>
                                            @endif
                                            <span class="cmvc-plan-icon"><i class="{{ $planIcon }}" aria-hidden="true"></i></span>
                                            <span class="cmvc-plan-name">{{ $planName }}</span>
                                            <span class="cmvc-plan-who">{{ $planWho }}</span>
                                            <span class="cmvc-plan-price">{{ $planPrice }}</span>
                                            <a href="{{ str_starts_with($planLink, '#') ? $planLink : route($planLink) }}" class="cmvc-plan-cta">
                                                {{ $planCta }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            @foreach ($compare['groups'] as [$groupName, $rows])
                                <tbody>
                                    <tr class="cmvc-group">
                                        <th scope="colgroup" colspan="3">{{ $groupName }}</th>
                                    </tr>
                                    @foreach ($rows as [$icon, $label, $left, $right])
                                        <tr>
                                            <th scope="row"><span class="cmvc-feature"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span></th>
                                            @foreach ([$left, $right] as $value)
                                                <td @class(['is-pick' => $loop->last])>
                                                    @if ($value === true)
                                                        <span class="cmvc-yes"><i class="fa-solid fa-check" aria-hidden="true"></i><span>Included</span></span>
                                                    @elseif ($value === false)
                                                        <span class="cmvc-no"><i class="fa-solid fa-xmark" aria-hidden="true"></i><span>Not included</span></span>
                                                    @elseif ($value === 'Paid option')
                                                        <span class="cmvc-addon"><i class="fa-solid fa-plus" aria-hidden="true"></i><span>Paid add-on</span></span>
                                                    @elseif ($value === 'Optional')
                                                        <span class="cmvc-text">Optional</span>
                                                    @else
                                                        <span class="cmvc-yes is-value"><i class="fa-solid fa-check" aria-hidden="true"></i><span>{{ $value }}</span></span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            @endforeach
                            <tfoot>
                                <tr>
                                    <th scope="row">
                                        <strong>Included as standard</strong>
                                        <small>Without paying for add-ons</small>
                                    </th>
                                    @foreach ($compare['plans'] as [$planName, , , , [$planCta, $planLink]])
                                        <td @class(['is-pick' => $loop->last])>
                                            <span class="cmvc-score"><strong>{{ $scores[$loop->index] }}</strong> of {{ $scoreOf }}</span>
                                            <span class="cmvc-meter" aria-hidden="true"><span style="width: {{ round($scores[$loop->index] / max(1, $scoreOf) * 100) }}%"></span></span>
                                            <a href="{{ str_starts_with($planLink, '#') ? $planLink : route($planLink) }}" class="cmvc-plan-cta">
                                                {{ $planCta }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <p class="cmvc-help">
                        <i class="fa-solid fa-headset" aria-hidden="true"></i>
                        <span>Not sure which one you need? <a href="{{ route('contact') }}">Ask our team</a> and we will help you choose.</span>
                    </p>

                    <div class="cmvc-legend" aria-hidden="true">
                        <span><span class="cmvc-yes"><i class="fa-solid fa-check"></i></span> Included</span>
                        <span><span class="cmvc-addon"><i class="fa-solid fa-plus"></i></span> Paid add-on</span>
                        <span><span class="cmvc-no"><i class="fa-solid fa-xmark"></i></span> Not included</span>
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
