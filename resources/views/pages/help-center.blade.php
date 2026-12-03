@extends('layouts.app')

{{--
| PAGE: Help Center
| URL:  /help-center   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Section text ......... config/pages.php "help"; guides from config/pages.php "kb"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Help Center | CloudMate Support, Guides & Tickets')
@section('meta_description', 'Get help with your CloudMate hosting, servers and domains. Search our guides, open a 24x7 support ticket, call our team or check service status.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@php
    // Page copy: config/pages.php ('help'). Topics come from the knowledge base copy.
    $copy = config('pages.help');
    $topics = config('pages.kb.topics');
    $ticketUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/submitticket.php';
    $escalation = collect(config('pages.kb.articles'))->firstWhere(1, 'Levels of Support and Complaint Escalation');
@endphp

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO + SEARCH (searches the knowledge base page) --}}
        <section class="cmds-hero cmds-hero-centered cmco-hero" aria-labelledby="cmco-help-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Help Center</span>

                <h1 id="cmco-help-title">How can we <span>help you today?</span></h1>

                <p class="cmds-hero-description">
                    Search our guides, open a support ticket or talk to our team. Tickets are answered 24x7, every day
                    of the year.
                </p>

                <form class="cmds-search" action="{{ route('knowledge-base') }}" method="get" role="search">
                    <label class="cmds-sr-only" for="cmco-help-search">Search the knowledge base</label>
                    <div class="cmds-search-field">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="cmco-help-search" name="q" placeholder="Search guides, e.g. DMARC, PHP limits, blacklist"
                            autocomplete="off">
                    </div>
                    <button type="submit" class="cmds-btn cmds-btn-primary">Search Guides</button>
                </form>

                <div class="cmco-topics">
                    <span>Popular:</span>
                    @foreach ($topics as $topic)
                        <a href="{{ route('knowledge-base', ['q' => $topic]) }}" class="cmco-topic">{{ $topic }}</a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 02. WAYS TO GET HELP: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-channels-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-life-ring" aria-hidden="true"></i> Get support</span>
                    <h2 id="cmco-channels-title">Choose how you'd like to get help.</h2>
                    <p>Most answers are a search away. For anything else, our team is one ticket or call away.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 03. CLIENT AREA SHORTCUTS --}}
        <section class="cmds-section" aria-labelledby="cmco-account-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Your account</span>
                    <h2 id="cmco-account-title">Manage everything in your client area.</h2>
                    <p>Sign in to manage services, pay invoices and track your support tickets.</p>
                </header>

                <div class="cmco-link-grid">
                    @foreach ($copy['account'] as [$icon, $title, $text, $url])
                        <a href="{{ $url }}" class="cmco-link-card cm-scene-card" target="_blank" rel="noopener">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'support')])
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                            <span class="cmco-link-more">Open <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 04. HOW SUPPORT WORKS --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmco-steps-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">How support works</span>
                    <h2 id="cmco-steps-title">From question to answer in four steps.</h2>
                    @if ($escalation)
                        <p>Read more about our <a href="{{ $escalation[2] }}" class="cmds-table-link" target="_blank" rel="noopener">support levels and escalation</a>.</p>
                    @endif
                </header>

                <ol class="cmds-steps cmds-steps-cards">
                    @foreach ($copy['steps'] as [$icon, $title, $text])
                        <li class="cmds-step cm-scene-card">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'support')])
                            <span class="cmds-step-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- 05. FAQ --}}
        @include('components.faq')

        {{-- 06. FINAL CTA --}}
        <section class="cmds-final-section">
            <div class="cmds-container">
                <div class="cmds-final-cta">
                    <div class="cmds-final-art"><i class="fa-solid fa-headset" aria-hidden="true"></i></div>
                    <div class="cmds-final-copy">
                        <h2>Still need help?</h2>
                        <p>Our support team answers tickets 24x7, 365 days a year.</p>
                    </div>
                    <a href="{{ $ticketUrl }}" class="cmds-btn cmds-btn-white" target="_blank" rel="noopener">Open a Ticket <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>
            </div>
        </section>

    </div>
@endsection
