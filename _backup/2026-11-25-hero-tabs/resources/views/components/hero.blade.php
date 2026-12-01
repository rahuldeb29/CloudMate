@pushOnce('styles')
    {{-- Fonts and Font Awesome are already loaded in layouts/app.blade.php --}}
    <link rel="stylesheet" href="{{ asset('assets/css/hero.css') }}">
@endPushOnce

@pushOnce('scripts')
    <script src="{{ asset('assets/js/hero.js') }}" defer></script>
@endPushOnce

@php
    $metrics = [
        ['icon' => 'cm-i-bolt', 'value' => '99.95%', 'label' => 'Uptime SLA'],
        ['icon' => 'cm-i-headset', 'value' => '24/7', 'label' => 'Expert Support'],
        ['icon' => 'cm-i-rupee', 'value' => '₹ INR', 'label' => 'Billing & GST Invoice'],
    ];

    $extensions = config('cloudmate.domain_prices');

    $trustPoints = [
        ['icon' => 'cm-i-shield', 'title' => 'DDoS Protection', 'text' => 'On eligible plans'],
        ['icon' => 'cm-i-layers', 'title' => 'Human Support', 'text' => 'Real people, 24/7'],
        ['icon' => 'cm-i-pin', 'title' => 'Global Connectivity', 'text' => 'Hosting built to grow'],
    ];

    $sprite = [
        'cm-i-arrow' => '<path d="M5 12h14m-6-6 6 6-6 6" />',
        'cm-i-layers' => '<path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5" />',
        'cm-i-headset' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13h3v7H6a2 2 0 0 1-2-2v-5Zm16 0h-3v7h1a2 2 0 0 0 2-2v-5ZM17 20a5 5 0 0 1-5 2" />',
        'cm-i-bolt' => '<path d="m13 2-9 12h7l-1 8 10-13h-7V2Z" />',
        'cm-i-shield' => '<path d="m12 2 9 4v6c0 5-3.5 8-9 10-5.5-2-9-5-9-10V6l9-4Z" /><path d="m8.5 12 2.5 2.5 4.5-5" />',
        'cm-i-pin' => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" />',
        'cm-i-rupee' => '<path d="M5 5h14M5 9h14M6 5c9 0 9 9 0 9l9 8" />',
    ];
@endphp

    {{-- CloudMate hero section. The site navbar is included by the layout. --}}
    <section class="cm-hero" aria-labelledby="cm-hero-heading">

        {{-- Self-contained icon sprite --}}
        <svg class="cm-icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            @foreach ($sprite as $id => $paths)
                <symbol id="{{ $id }}" viewBox="0 0 24 24">{!! $paths !!}</symbol>
            @endforeach
        </svg>

        <div class="cm-hero-container">

            {{-- Left: headline, CTAs, metrics --}}
            <div class="cm-hero-copy">
                <div class="cm-hero-eyebrow">Cloud Infrastructure for India</div>

                {{-- Non-breaking hyphen (‑) keeps "High‑Performance" on one line --}}
                <h1 id="cm-hero-heading">Reliable, High‑Performance Hosting for Businesses
                    <span>in India.</span>
                </h1>

                <p class="cm-hero-description">From websites to high-traffic applications, deploy on fast, secure and
                    scalable infrastructure backed by real human support.</p>

                <div class="cm-hero-actions">
                    <a class="cm-hero-primary" href="#pricing">Explore Hosting
                        <svg class="cm-icon">
                            <use href="#cm-i-arrow" />
                        </svg></a>
                    <a class="cm-hero-secondary" href="#pricing">Talk to an Expert</a>
                </div>

                <div class="cm-hero-metrics" aria-label="CloudMate service highlights">
                    @foreach ($metrics as $m)
                        <div class="cm-hero-metric">
                            <span class="cm-hero-metric-icon"><svg class="cm-icon">
                                    <use href="#{{ $m['icon'] }}" />
                                </svg></span>
                            <div><strong>{{ $m['value'] }}</strong><small>{{ $m['label'] }}</small></div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: hero illustration --}}
            <div class="cm-hero-visual">
                <img src="{{ asset('assets/images/hero-shared-hosting.webp') }}" alt="CloudMate hosting infrastructure"
                    width="720" height="600" fetchpriority="high" decoding="async">
            </div>
        </div>

        {{-- DOMAIN SEARCH --}}
        <section class="cm-domain-strip" aria-labelledby="cm-domain-heading">

            <div class="cm-domain-intro">
                <div class="cm-domain-icon" aria-hidden="true">
                    <i class="fa-solid fa-globe"></i>
                </div>

                <div class="cm-domain-intro-text">
                    <h2 id="cm-domain-heading">Find your perfect domain</h2>
                    <p>Get started with a great domain name for your business.</p>
                </div>
            </div>

            <div class="cm-domain-content">

                <form class="cm-domain-form" action="{{ rtrim(config('cloudmate.client_area_url'), '/') }}/domainchecker.php" method="get">

                    <label class="cm-domain-sr-only" for="cm-domain-input">Enter your domain name</label>

                    <input type="text" id="cm-domain-input" name="domain"
                        placeholder="Enter your domain (e.g. yourbusiness.in)" autocomplete="off" spellcheck="false"
                        required>

                    <button type="submit" class="cm-domain-button">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <span>Search Domain</span>
                    </button>
                </form>

                <div class="cm-domain-extensions" aria-label="Popular domain extensions">
                    @foreach ($extensions as [$tld, $price])
                        <div class="cm-domain-extension">
                            <strong>{{ $tld }}</strong>
                            <span class="cm-domain-price">{{ $price }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Trust row --}}
        <div class="cm-hero-trust" aria-label="Why businesses choose CloudMate">
            <div class="cm-trust-business"><small>Trusted by</small><strong>100+ Businesses across India</strong></div>

            <div class="cm-trust-reviews">
                <div class="cm-trust-reviews-title"><span class="cm-trust-star-symbol">★</span> Trustpilot</div>
                <div class="cm-trust-rating">
                    <span class="cm-star-boxes" aria-label="Trustpilot stars">★★★★★</span>
                    <strong class="cm-trust-score" id="heroTrustpilotRating">{{ config('cloudmate.trustpilot.rating') }}</strong>
                    <a href="{{ config('cloudmate.trustpilot.url') }}" target="_blank" rel="noopener noreferrer">
                        Read reviews <span id="heroTrustpilotReviewCount">({{ config('cloudmate.trustpilot.review_count') }} reviews)</span></a>
                </div>
            </div>

            @foreach ($trustPoints as $p)
                <div class="cm-trust-point">
                    <span class="cm-trust-point-icon"><svg class="cm-icon">
                            <use href="#{{ $p['icon'] }}" />
                        </svg></span>
                    <div><strong>{{ $p['title'] }}</strong><small>{{ $p['text'] }}</small></div>
                </div>
            @endforeach
        </div>

    </section>