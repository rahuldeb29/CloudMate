{{--
| CUSTOMER REVIEWS CAROUSEL (home page). Styles: assets/css/testimonials.css; sliding: assets/js/carousel.js.
| Review text and names are written below in this file. Star rating and review count come
| from config/cloudmate.php "trustpilot" (a page can pass $rating / $reviewCount to override).
--}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/testimonials.css') }}">
@endPushOnce

@pushOnce('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/carousel.js') }}" defer></script>
@endPushOnce

@php
    $rating      = $rating ?? config('cloudmate.trustpilot.rating');
    $reviewCount = $reviewCount ?? config('cloudmate.trustpilot.review_count');
    $trustpilot  = config('cloudmate.trustpilot.url');
    $activeIndex = 2; // third review starts in the centre

    $reviews = [
        ['name' => 'Vyom Cloud',  'initial' => 'V', 'text' => "I got to know about cloudmate by one of my friend who is using cloudmate for 3 years. When i started using cloudmate servers for my business. I really got very impressed with their services. Now i'm starts feeling awesome."],
        ['name' => 'Vanesh',      'initial' => 'V', 'text' => 'Easy to use, great connectivity, minimal effort to understand. Cloudmate has always been my go solution for all projects I have done.'],
        ['name' => 'Enaram LLC',  'initial' => 'E', 'text' => 'CloudMate help us dealing with high challenges on our servers, from hardware acquisition to high security management. They are available anytime with reasonable prices ! Warmly recommended !'],
        ['name' => 'K. Rahul',    'initial' => 'K', 'text' => 'A hacker hacked my server and made it unbootable. Their team fixed the whole operating system and recovered all the data when every else company declined. Really recommended for server recovery.'],
        ['name' => 'Vimal Anand', 'initial' => 'V', 'text' => 'Best Experience as a customer since 4 year no problem in service and troubleshooting. 10 Star'],
    ];
@endphp

<!-- CLOUDMATE CUSTOMER STORIES -->
<section class="testimonials" id="customer-stories" aria-labelledby="testimonials-title">

    <div class="container-test">

        <!-- SECTION HEADER -->
        <header class="testimonials__header">

            <span class="section-tag">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M20 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-4-.9L3 21l1.9-4.5A8.5 8.5 0 1 1 20 11.5Z" />
                    <path d="M8 11h8M8 14h5" />
                </svg>
                CUSTOMER STORIES
            </span>

            <h2 class="section-title" id="testimonials-title">
                Real businesses. Real experiences.
                <span>Real trust.</span>
            </h2>

            <p class="section-description">
                See what customers say about their experience with CloudMate's hosting and infrastructure.
            </p>

            <!-- TRUSTPILOT RATING -->
            <div class="trustpilot-summary">

                <a class="trustpilot-brand" href="{{ $trustpilot }}" target="_blank" rel="noopener noreferrer">
                    <span class="trustpilot-logo">★</span>
                    <strong>Trustpilot</strong>
                </a>

                <span class="trustpilot-divider"></span>

                <div class="trustpilot-score">
                    <strong id="trustpilotRating">{{ $rating }}</strong>
                    <a id="trustpilotReviewCount" href="{{ $trustpilot }}" target="_blank" rel="noopener noreferrer">
                        ({{ $reviewCount }} reviews)
                    </a>
                </div>

                <a class="all-reviews-btn" href="{{ $trustpilot }}" target="_blank" rel="noopener noreferrer">
                    Read All Customer Reviews
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </header>

        <!-- TESTIMONIAL CAROUSEL -->
        <div class="testimonial-carousel-wrap">

            <button class="testimonial-arrow testimonial-prev" id="testimonialPrev" type="button"
                aria-label="Previous customer review">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 12H5m7 7-7-7 7-7" />
                </svg>
            </button>

            <div class="testimonial-carousel" aria-label="Customer reviews" aria-roledescription="carousel">
                <div class="testimonial-track" id="testimonialTrack">

                    @foreach ($reviews as $review)
                        <article class="testimonial-card {{ $loop->index === $activeIndex ? 'active' : '' }} cm-scene-card">
                            @include('components.card-scene', ['scene' => 'review', 'place' => 'top'])
                            <div class="testimonial-card-top">
                                <span class="testimonial-quote" aria-hidden="true">“</span>
                            </div>

                            <p class="testimonial-text">{{ $review['text'] }}</p>

                            <div class="testimonial-user">
                                <div class="user-avatar" aria-hidden="true">{{ $review['initial'] }}</div>
                                <div>
                                    <h3>{{ $review['name'] }}</h3>
                                    <span>Trustpilot reviewer</span>
                                </div>
                            </div>
                        </article>
                    @endforeach

                </div>
            </div>

            <button class="testimonial-arrow testimonial-next" id="testimonialNext" type="button"
                aria-label="Next customer review">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14m-7-7 7 7-7 7" />
                </svg>
            </button>
        </div>

        <p class="testimonial-status sr-only" id="testimonialStatus" aria-live="polite">
            Showing review {{ $activeIndex + 1 }} of {{ count($reviews) }}
        </p>

    </div>
</section>