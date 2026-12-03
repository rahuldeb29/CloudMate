@extends('layouts.app')

{{--
| PAGE: Knowledge Base
| URL:  /knowledge-base   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Topics and articles .. config/pages.php "kb"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
| Script:  public/assets/js/knowledge-base.js (filter guides as you type)
--}}

@section('title', 'Knowledge Base | CloudMate Hosting Guides & Tutorials')
@section('meta_description', 'Guides for CloudMate hosting: cPanel and WHM, DNS, email, PHP, domains and security. Find answers fast or open a 24x7 support ticket.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@push('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/knowledge-base.js') }}" defer></script>
@endpush

@php
    // Page copy, categories and articles: config/pages.php ('kb'). Articles live in the client-area knowledge base.
    $copy = config('pages.kb');
    $ticketUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/submitticket.php';
@endphp

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO + SEARCH (filters the guides below; ?q= from the Help Center works too) --}}
        <section class="cmds-hero cmds-hero-centered cmco-hero" aria-labelledby="cmco-kb-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Knowledge Base</span>

                <h1 id="cmco-kb-title">Guides and answers <span>for every CloudMate service.</span></h1>

                <p class="cmds-hero-description">
                    Step-by-step help for cPanel and WHM, email, PHP, domains, security and your CloudMate account,
                    written by our support team.
                </p>

                <form class="cmds-search" action="{{ route('knowledge-base') }}" method="get" role="search" data-kb-form>
                    <label class="cmds-sr-only" for="cmco-kb-search">Search the guides</label>
                    <div class="cmds-search-field">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="search" id="cmco-kb-search" name="q" value="{{ request('q') }}"
                            placeholder="Search guides, e.g. DMARC, PHP limits, blacklist" autocomplete="off">
                    </div>
                    <button type="submit" class="cmds-btn cmds-btn-primary">Search Guides</button>
                </form>

                <div class="cmco-topics">
                    <span>Topics:</span>
                    @foreach ($copy['topics'] as $topic)
                        <button type="button" class="cmco-topic" data-kb-topic="{{ $topic }}">{{ $topic }}</button>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 02. POPULAR GUIDES (search results) --}}
        <section class="cmds-section" id="cmco-kb-results" aria-labelledby="cmco-articles-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Popular guides</span>
                    <h2 id="cmco-articles-title">Most-read articles.</h2>
                </header>

                <div class="cmco-kb-bar">
                    <span id="cmco-kb-count" aria-live="polite">{{ count($copy['articles']) }} popular guides</span>
                    <a href="{{ $copy['url'] }}" target="_blank" rel="noopener">Browse the full knowledge base <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </div>

                <div class="cmco-article-list" id="cmco-kb-list">
                    @foreach ($copy['articles'] as [$topic, $title, $url])
                        <a href="{{ $url }}" class="cmco-article cm-scene-card" target="_blank" rel="noopener"
                            data-search="{{ strtolower($topic . ' ' . $title) }}">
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

                <div class="cmco-empty" id="cmco-kb-empty" hidden>
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <h3>No popular guides match your search</h3>
                    <p>Try another word, browse all guides, or ask our team.</p>
                    <div class="cmds-hero-actions">
                        <a href="{{ $copy['url'] }}" class="cmds-btn cmds-btn-primary" target="_blank" rel="noopener">Browse All Guides</a>
                        <button type="button" class="cmds-btn cmds-btn-outline" data-kb-clear>Clear Search</button>
                    </div>
                </div>
            </div>
        </section>

        {{-- 03. CATEGORIES: bento grid, then smaller topics --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-categories-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-book-open" aria-hidden="true"></i> Browse by topic</span>
                    <h2 id="cmco-categories-title">Explore the knowledge base.</h2>
                    <p>Pick a topic to see every guide in it.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])

                <h3 class="cmco-more-title">More topics</h3>
                <div class="cmco-link-grid cmco-link-grid-4">
                    @foreach ($copy['more_topics'] as [$icon, $name, $guides, $text, $url])
                        <a href="{{ $url }}" class="cmco-link-card cm-scene-card" target="_blank" rel="noopener">
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $name, 'publish')])
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $name }}</h3>
                            <p>{{ $text }}</p>
                            <span class="cmco-link-more">{{ $guides }} {{ Str::plural('guide', $guides) }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 04. STILL STUCK --}}
        <section class="cmds-section" aria-labelledby="cmco-stuck-title">
            <div class="cmds-container">
                <div class="cmds-callout">
                    <span class="cmds-callout-icon"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="cmco-stuck-title">Can't find what you're looking for?</h2>
                        <p>Open a ticket and our support team will help, 24x7, 365 days a year.</p>
                    </div>
                    <div class="cmds-callout-links">
                        <a href="{{ $ticketUrl }}" class="cmds-btn cmds-btn-primary" target="_blank" rel="noopener">Open a Ticket</a>
                        <a href="{{ route('contact') }}" class="cmds-btn cmds-btn-outline">Contact Us</a>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
