@extends('layouts.app')

{{-- Web Development, SEO, Email Marketing, Data Center and Investor Relations.
     Content: config/service_pages.php, by $service (set on the route). --}}
@php
    $page = config('service_pages.' . $service);
    $ctaUrl = route($page['cta_route'] ?? 'contact');
    [$calloutTitle, $calloutText, $calloutLinks] = $page['callout'];
    [$finalIcon, $finalTitle, $finalText] = $page['final'];
@endphp

@section('title', $page['title'])
@section('meta_description', $page['description'])

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/company.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/product-pages.css') }}">
@endpush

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
                            <a href="{{ $ctaUrl }}" class="cmds-btn cmds-btn-primary">{{ $page['cta'][0] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                            <a href="#cmsv-section-1" class="cmds-btn cmds-btn-outline">{{ $page['cta'][1] }}</a>
                        </div>
                    </div>

                    <div class="cmds-hero-visual" aria-hidden="true">
                        @include('components.profile-art', ['art' => $page['art']])
                    </div>
                </div>
            </div>
        </section>

        @foreach ($page['sections'] as $section)
            <section @class(['cmds-section', 'cmds-tint' => $loop->even]) id="cmsv-section-{{ $loop->iteration }}" aria-labelledby="cmsv-heading-{{ $loop->iteration }}">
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
                    @else
                        <div @class(['cmpp-cards', 'cmpp-cards-4' => count($section['items']) === 4])>
                            @foreach ($section['items'] as [$icon, $title, $text])
                                <article class="cmco-spec cmpp-card">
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
                            <a href="{{ route($name) }}" class="cmds-btn {{ $loop->first ? 'cmds-btn-primary' : 'cmds-btn-outline' }}">{{ $label }}</a>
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
                    <a href="{{ $ctaUrl }}" class="cmds-btn cmds-btn-white">{{ $page['cta'][0] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
