@extends('layouts.app')

{{--
| PAGE: Service pages (one view, many URLs)
| URL:  /web-development, /seo, /email-marketing, /data-center, /investor   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Which URLs ........... routes/web.php (list of service slugs)
|   All page content ..... config/service_pages.php [page key]
|   Hero image, bento .... config/page_design.php [page key]
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|
| Styles:  public/assets/css/company.css, ssl-domains.css, product-pages.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
| Script:  public/assets/js/tech-logos.js (moving technology logos)
--}}

{{-- Web Development, SEO, Email Marketing, Data Center and Investor Relations.
Content: config/service_pages.php, by $service (set on the route). --}}
@php
    $page = config('service_pages.' . $service);
    $design = config('page_design.' . $service);
    $ctaUrl = route($page['cta_route'] ?? 'contact');
    [$calloutTitle, $calloutText, $calloutLinks] = $page['callout'];
    [$finalIcon, $finalTitle, $finalText] = $page['final'];
@endphp

@section('title', $page['title'])
@section('meta_description', $page['description'])

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/product-pages.css') }}">
@endpush

@if (collect($page['sections'])->contains('type', 'tech'))
    @push('scripts')
        <script src="{{ \App\Support\Asset::url('assets/js/tech-logos.js') }}" defer></script>
    @endpush
@endif

@section('content')
    <div class="cmds cmco">

        <section class="cmds-hero cmco-hero" aria-labelledby="cmsv-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">{{ $page['name'] }}</span>
                        <h1 id="cmsv-title">{{ $page['heading'][0] }} <span>{{ $page['heading'][1] }}</span></h1>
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
                            <a href="{{ $ctaUrl }}" class="cmds-btn cmds-btn-primary">{{ $page['cta'][0] }} <i
                                    class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            <a href="#cmpp-why" class="cmds-btn cmds-btn-outline">{{ $page['cta'][1] }}</a>
                        </div>
                    </div>

                    <div class="cmds-hero-visual">
                        <img src="{{ asset('assets/images/' . $design['image'][0]) }}" {!! \App\Support\ImageSize::attr(public_path('assets/images/' . $design['image'][0])) !!}
                            class="cmds-hero-img cmpp-hero-img" alt="{{ $design['image'][1] }}" fetchpriority="high"
                            decoding="async">
                    </div>
                </div>

                <div class="cmds-trust-strip">
                    @foreach ($design['trust'] as [$icon, $text])
                        <div class="cmds-trust-item"><i class="{{ $icon }}" aria-hidden="true"></i> {{ $text }}</div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- BENTO GRID (config/page_design.php) --}}
        @php [[$bentoEyebrow, $bentoTitle, $bentoText], $bentoCards] = $design['bento']; @endphp
        <section class="cmds-section cmds-bento-section" id="cmpp-why" aria-labelledby="cmpp-why-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-cloud" aria-hidden="true"></i>
                        {{ $bentoEyebrow }}</span>
                    <h2 id="cmpp-why-title">{{ $bentoTitle }}</h2>
                    <p>{{ $bentoText }}</p>
                </header>
                @include('components.bento-grid', ['cards' => $bentoCards])
            </div>
        </section>

        @foreach ($page['sections'] as $section)
            <section @class(['cmds-section', 'cmds-compare-section' => $section['type'] === 'locations' || $section['type'] === 'tech']) id="cmsv-{{ $section['type'] }}"
                aria-labelledby="cmsv-heading-{{ $loop->iteration }}">
                <div class="cmds-container">
                    <header class="cmds-heading cmds-heading-center">
                        <span class="cmds-eyebrow">{{ $section['eyebrow'] }}</span>
                        <h2 id="cmsv-heading-{{ $loop->iteration }}">{{ $section['heading'] }}</h2>
                        @isset($section['text'])
                            <p>{{ $section['text'] }}</p>
                        @endisset
                    </header>

                    @if ($section['type'] === 'steps')
                        @include('components.step-cards', ['steps' => $section['items']])
                    @elseif ($section['type'] === 'tech')
                        {{-- Two rows drifting in opposite directions. Each row is printed twice so the loop has no
                        gap; the second copy is hidden from screen readers. --}}
                        <div class="cmpp-tech" data-tech>
                            @foreach (array_chunk($section['items'], (int) ceil(count($section['items']) / 2)) as $row)
                                <div class="cmpp-tech-row">
                                    @foreach ([false, true] as $copy)
                                        <ul @if ($copy) aria-hidden="true" @endif>
                                            @foreach ($row as [$logo, $title])
                                                <li><span><img src="{{ asset('assets/images/tech/' . $logo . '.svg') }}" alt="" width="40"
                                                            height="40" decoding="async"></span> {{ $title }}</li>
                                            @endforeach
                                        </ul>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @elseif ($section['type'] === 'locations')
                        <div class="cmpp-locations">
                            @foreach ($section['items'] as [$city, $country, $what, $route])
                                <a class="cm-scene-card" href="{{ route($route) }}">
                                    @include('components.card-scene', ['scene' => 'pin'])
                                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                                    <strong>{{ $city }}</strong>
                                    <span>{{ $country }}</span>
                                    <small>{{ $what }}</small>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div @class(['cmpp-cards', 'cmpp-cards-4' => count($section['items']) === 4])>
                            @foreach ($section['items'] as [$icon, $title, $text])
                                <article class="cmco-spec cmpp-card cm-scene-card">
                                    @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title)])
                                    <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                                    <h3>{{ $title }}</h3>
                                    <p>{{ $text }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endforeach

        <section class="cmds-section" aria-labelledby="cmsv-other-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-circle-info" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmsv-other-title">{{ $calloutTitle }}</h2>
                        <p>{{ $calloutText }}</p>
                    </div>
                    <div class="cmds-callout-links">
                        @foreach ($calloutLinks as [$label, $name])
                            <a href="{{ route($name) }}"
                                class="cmds-btn {{ $loop->first ? 'cmds-btn-primary' : 'cmds-btn-outline' }}">{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="{{ $finalIcon }}" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>{{ $finalTitle }}</h2>
                        <p>{{ $finalText }}</p>
                    </div>
                    <a href="{{ $ctaUrl }}" class="cmds-btn cmds-btn-white">{{ $page['cta'][0] }} <i
                            class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection