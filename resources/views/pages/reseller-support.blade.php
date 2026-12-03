@extends('layouts.app')

{{--
| PAGE: Reseller Support
| URL:  /reseller-support   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Section text ......... config/pages.php "reseller_support"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Reseller Support | WHM Guides, Tickets & Migration | CloudMate')
@section('meta_description', 'Support for CloudMate resellers: WHM and cPanel guides, 24x7 support tickets, free client migration and help choosing the right reseller tier.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@php
    // Copy, guides and links: config/pages.php ('reseller_support').
    $copy = config('pages.reseller_support');
    $ticketUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/submitticket.php';
@endphp

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO --}}
        <section class="cmds-hero cmds-hero-centered cmco-hero" aria-labelledby="cmco-rs-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Reseller Support</span>

                <h1 id="cmco-rs-title">Support that helps you <span>support your clients.</span></h1>

                <p class="cmds-hero-description">
                    WHM and cPanel guides, 24x7 support tickets and free client migration, so you can focus on growing
                    your hosting business.
                </p>

                <div class="cmds-hero-actions">
                    <a href="{{ $ticketUrl }}" class="cmds-btn cmds-btn-primary" target="_blank" rel="noopener">
                        Open a Ticket <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="#cmco-rs-guides" class="cmds-btn cmds-btn-outline">Reseller Guides</a>
                </div>
            </div>
        </section>

        {{-- 02. HOW WE HELP: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-rs-help-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-life-ring" aria-hidden="true"></i> How we help</span>
                    <h2 id="cmco-rs-help-title">Everything you need to run your reseller business.</h2>
                    <p>Self-help guides, round-the-clock tickets and a team that helps you move and grow.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 03. GETTING STARTED --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmco-rs-steps-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Getting started</span>
                    <h2 id="cmco-rs-steps-title">From first plan to first client in four steps.</h2>
                </header>

                <ol class="cmds-steps cmds-steps-cards">
                    @foreach ($copy['steps'] as [$icon, $title, $text])
                        <li class="cmds-step cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'checklist')])
                            <span class="cmds-step-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 04. RESELLER GUIDES --}}
        <section class="cmds-section" id="cmco-rs-guides" aria-labelledby="cmco-rs-guides-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Reseller guides</span>
                    <h2 id="cmco-rs-guides-title">Popular guides for resellers.</h2>
                </header>

                <div class="cmco-kb-bar">
                    <span>{{ count($copy['articles']) }} guides for WHM, cPanel and support</span>
                    <a href="{{ route('knowledge-base') }}">Visit the knowledge base <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>

                <div class="cmco-article-list">
                    @foreach ($copy['articles'] as [$topic, $title, $url])
                        <a href="{{ $url }}" class="cmco-article cm-scene-card" target="_blank" rel="noopener">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $topic . ' ' . $title, 'publish')])
                            <span class="cmco-article-icon"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></span>
                            <span class="cmco-article-text">
                                <small>{{ $topic }}</small>
                                <strong>{{ $title }}</strong>
                            </span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 05. USEFUL LINKS --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmco-rs-links-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Useful links</span>
                    <h2 id="cmco-rs-links-title">Tools and resources for resellers.</h2>
                </header>

                <div class="cmco-link-grid cmco-link-grid-4">
                    @foreach ($copy['resources'] as [$icon, $title, $text, $url, $linkText])
                        <a href="{{ $url }}" class="cmco-link-card cm-scene-card" target="_blank" rel="noopener">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'publish')])
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                            <span class="cmco-link-more">{{ $linkText }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 06. FAQ --}}
        @include('components.faq')

        {{-- 07. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-store" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Ready to start reselling?</h2>
                        <p>Compare Reseller, Master and Alpha plans and pick the tier that fits your business.</p>
                    </div>
                    <a href="{{ route('reseller-plans') }}" class="cmds-btn cmds-btn-white">View Reseller Plans <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
