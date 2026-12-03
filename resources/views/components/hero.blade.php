{{--
| HOME PAGE HERO (included by pages/home.blade.php). Styles: public/assets/css/hero.css
| - Images: the paths set at the top of the PHP block below (public/assets/images/).
| - Domain search box and its extension prices: config/cloudmate.php "domain_prices";
|   the form posts to the client area (config/cloudmate.php "client_area_url").
| - Trustpilot rating and featured review: config/cloudmate.php "trustpilot".
| Inner pages do not use this file: each page writes its own hero.
--}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/hero.css') }}">
@endPushOnce

@php
    // Hero images
    $heroPortrait = 'assets/images/hero-support-person.webp';

    $teamImages = [
        'assets/images/team-member-1.jpg',
        'assets/images/team-member-2.jpg',
        'assets/images/team-member-3.jpg',
    ];

    $teamImages = array_filter(
        $teamImages,
        fn ($image) => file_exists(public_path($image))
    );

    // Domain pricing
    $extensions = config('cloudmate.domain_prices', []);

    // Trustpilot configuration
    $trustpilotRating = config('cloudmate.trustpilot.rating');
    $trustpilotReviewCount = config('cloudmate.trustpilot.review_count');
    $trustpilotUrl = config('cloudmate.trustpilot.url');
    $featuredReview = config('cloudmate.trustpilot.featured_review', []);

    $ratingValue = null;

    if (is_numeric($trustpilotRating)) {
        $ratingValue = (float) $trustpilotRating;
    } elseif (
        is_string($trustpilotRating) &&
        preg_match('/^\s*([0-9]+(?:\.[0-9]+)?)/', $trustpilotRating, $matches)
    ) {
        $ratingValue = (float) $matches[1];
    }

    if ($ratingValue !== null && ($ratingValue < 0 || $ratingValue > 5)) {
        $ratingValue = null;
    }

    $featuredRating = $featuredReview['rating'] ?? null;

    if (
        !is_numeric($featuredRating) ||
        $featuredRating < 1 ||
        $featuredRating > 5
    ) {
        $featuredRating = null;
    }
@endphp

<section class="cm-hero cm-hero-human"
         aria-labelledby="cm-hero-heading">

    {{-- MAIN HERO --}}
    <div class="cm-human-stage">

        <div class="cm-hero-container">

            {{-- LEFT SIDE --}}
            <div class="cm-hero-copy">

                <div class="cm-hero-eyebrow">
                    <i class="fa-solid fa-globe"
                       aria-hidden="true"></i>

                    Hosting Built for India
                </div>

                {{-- HEADLINE --}}
                <h1 id="cm-hero-heading">

                    <span class="cm-human-line">
                        Reliable hosting for
                    </span>

                    <span class="cm-human-line">
                        <span class="cm-human-accent">
                            ambitious businesses.
                        </span>
                    </span>

                    <span class="cm-human-line cm-human-last-line">

                        <span>Backed by</span>

                        @if (count($teamImages))
                            <span class="cm-human-team"
                                  aria-hidden="true">

                                @foreach ($teamImages as $image)
                                    <img
                                        src="{{ asset($image) }}"
                                        alt=""
                                        width="52"
                                        height="52"
                                        decoding="async">
                                @endforeach

                            </span>
                        @endif

                        <span class="cm-human-word">
                            real humans.

                            <small class="cm-human-tag"
                                   aria-hidden="true">

                                Real people
                                <i class="fa-solid fa-headset"></i>

                            </small>
                        </span>

                    </span>

                </h1>

                {{-- DESCRIPTION --}}
                <p class="cm-hero-description">
                    Fast, secure and scalable hosting for businesses in India,
                    backed by real experts available around the clock.
                </p>

                {{-- CTA BUTTONS --}}
                <div class="cm-human-actions">

                    <div class="cm-human-cta-buttons">

                        <a href="#pricing"
                           class="cm-human-primary">

                            Explore Hosting

                            <i class="fa-solid fa-arrow-right"
                               aria-hidden="true"></i>

                        </a>

                        <a href="tel:+919461043473"
                           class="cm-human-secondary">

                            Talk to an Expert

                        </a>

                    </div>

                    {{-- TRUST INDICATORS --}}
                    <div class="cm-human-proof">

                        <div class="cm-human-guarantee">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true">

                                <path d="M12 2 21 6v6c0 5-3.5 8-9 10-5.5-2-9-5-9-10V6l9-4Z"/>

                                <path d="m8.5 12 2.5 2.5 4.5-5"/>

                            </svg>

                            <span>
                                <strong>99.95%</strong> Uptime SLA
                            </span>

                        </div>

                        {{-- TRUSTPILOT --}}
                        <div class="cm-human-trustpilot">

                            <strong
                                class="cm-human-rating"
                                id="heroTrustpilotRating"
                                @if ($ratingValue === null) hidden @endif>

                                {{ $ratingValue !== null
                                    ? number_format($ratingValue, 1) . '/5'
                                    : '' }}

                            </strong>

                            @if ($ratingValue !== null)

                                <div
                                    class="cm-human-stars"
                                    role="img"
                                    aria-label="Rated {{ $ratingValue }} out of 5">

                                    @for ($i = 0; $i < 5; $i++)

                                        @php
                                            $fill = max(
                                                0,
                                                min(1, $ratingValue - $i)
                                            ) * 100;
                                        @endphp

                                        <span
                                            style="--star-fill: {{ $fill }}%"
                                            aria-hidden="true">

                                            ★

                                        </span>

                                    @endfor

                                </div>

                            @endif

                            @if ($trustpilotUrl)

                                <a
                                    href="{{ $trustpilotUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="cm-human-review-count">

                                    <span id="heroTrustpilotReviewCount">

                                        {{ $trustpilotReviewCount !== null
                                            ? $trustpilotReviewCount . ' reviews'
                                            : 'Read reviews' }}

                                    </span>

                                </a>

                            @endif

                            <span class="cm-human-trustpilot-brand">

                                <i class="fa-solid fa-star"
                                   aria-hidden="true"></i>

                                Trustpilot

                            </span>

                        </div>

                    </div>

                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="cm-hero-visual cm-human-visual">

                {{-- SUBTLE SHIELD BACKGROUND --}}
                <svg
                    class="cm-human-watermark"
                    viewBox="0 0 320 340"
                    fill="none"
                    aria-hidden="true">

                    <path
                        d="M160 20L290 75V170C290 240 235 290 160 320C85 290 30 240 30 170V75L160 20Z"
                        stroke="currentColor"
                        stroke-width="6"
                        stroke-linejoin="round"/>

                    <path
                        d="M100 165L145 210L220 125"
                        stroke="currentColor"
                        stroke-width="9"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>

                </svg>

                {{-- STATIC HERO PORTRAIT --}}
                @if (file_exists(public_path($heroPortrait)))

                    <img
                        class="cm-human-portrait"
                        src="{{ asset($heroPortrait) }}"
                        alt="CloudMate hosting support"
                        width="800"
                        height="1000"
                        fetchpriority="high"
                        decoding="async">

                @else

                    <div class="cm-human-placeholder">

                        <i class="fa-regular fa-image"
                           aria-hidden="true"></i>

                        <small>Add your support portrait</small>

                    </div>

                @endif

                {{-- SUPPORT CARD --}}
                <div class="cm-human-floating cm-human-support-card">

                    <div class="cm-human-floating-icon">

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true">

                            <path d="M13 2L4 14H11L10 22L20 9H13V2Z"/>

                        </svg>

                    </div>

                    <div class="cm-human-support-text">

                        <strong>24/7 Expert Support</strong>

                        <small>Real people. Real solutions.</small>

                    </div>

                </div>

                {{-- CUSTOMER REVIEW CARD --}}
                <div class="cm-human-floating cm-human-review-card">

                    @if (!empty($featuredReview['quote']))

                        @if ($featuredRating !== null)

                            <div
                                class="cm-human-stars cm-human-review-stars"
                                role="img"
                                aria-label="Rated {{ $featuredRating }} out of 5">

                                @for ($i = 0; $i < 5; $i++)

                                    @php
                                        $reviewFill = max(
                                            0,
                                            min(1, $featuredRating - $i)
                                        ) * 100;
                                    @endphp

                                    <span
                                        style="--star-fill: {{ $reviewFill }}%"
                                        aria-hidden="true">

                                        ★

                                    </span>

                                @endfor

                            </div>

                        @else

                            <div class="cm-human-review-heading">

                                <i class="fa-solid fa-star"
                                   aria-hidden="true"></i>

                                Customer Review

                            </div>

                        @endif

                        <h3>
                            {{ $featuredReview['title'] ?? 'Customer Experience' }}
                        </h3>

                        <blockquote>
                            {{ $featuredReview['quote'] }}
                        </blockquote>

                        @if (!empty($featuredReview['author']))

                            <small class="cm-human-review-author">
                                — {{ $featuredReview['author'] }}
                            </small>

                        @endif

                    @else

                        <div class="cm-human-review-heading">

                            <i class="fa-solid fa-star"
                               aria-hidden="true"></i>

                            Customer Trust

                        </div>

                        <h3>Trusted by businesses across India.</h3>

                        <p>
                            Real experiences from businesses that rely
                            on CloudMate every day.
                        </p>

                    @endif

                    @if ($trustpilotUrl)

                        <a
                            href="{{ $trustpilotUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="cm-human-review-link">

                            Read customer reviews

                            <i class="fa-solid fa-arrow-up-right-from-square"
                               aria-hidden="true"></i>

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

    {{-- DOMAIN FINDER --}}
    <section class="cm-domain-strip"
             aria-labelledby="cm-domain-heading">

        <div class="cm-domain-intro">

            <div class="cm-domain-icon" aria-hidden="true">
                <i class="fa-solid fa-globe"></i>
            </div>

            <div class="cm-domain-intro-text">

                <h2 id="cm-domain-heading">
                    Find your perfect domain
                </h2>

                <p>
                    Every great business starts with a great domain.
                </p>

            </div>

        </div>

        <div class="cm-domain-content">

            <form
                class="cm-domain-form"
                action="{{ rtrim(config('cloudmate.client_area_url'), '/') }}/domainchecker.php"
                method="get">

                <label
                    class="cm-domain-sr-only"
                    for="cm-domain-input">

                    Enter your domain name

                </label>

                <input
                    type="text"
                    id="cm-domain-input"
                    name="domain"
                    placeholder="Enter your domain (e.g. yourbusiness.in)"
                    autocomplete="off"
                    spellcheck="false"
                    autocapitalize="none"
                    required>

                <button type="submit" class="cm-domain-button">

                    <i class="fa-solid fa-magnifying-glass"
                       aria-hidden="true"></i>

                    <span>Search Domain</span>

                </button>

            </form>

            <div class="cm-domain-extensions"
                 aria-label="Popular domain extensions">

                @foreach ($extensions as [$tld, $price])

                    <div class="cm-domain-extension">

                        <strong>{{ $tld }}</strong>

                        <span class="cm-domain-price">
                            {{ $price }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

</section>