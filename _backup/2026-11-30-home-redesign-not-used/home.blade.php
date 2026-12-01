
@extends('layouts.app')

{{-- PRIMARY SEO --}}

@section('title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('meta_description', 'Get reliable web hosting, VPS, dedicated servers and WordPress hosting in India with CloudMate. NVMe SSD storage, secure infrastructure and 24/7 support.')

{{-- OPEN GRAPH --}}

@section('og_title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('og_description', 'Discover reliable web hosting, VPS, dedicated servers and WordPress hosting in India. Secure, scalable hosting infrastructure backed by 24/7 support.')

{{-- TWITTER / X --}}

@section('twitter_title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('twitter_description', 'Fast, reliable hosting for Indian businesses. Explore web hosting, VPS, dedicated servers and WordPress hosting.')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Anek+Latin:wdth,wght@75..125,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
@endpush

@pushOnce('scripts', 'pricing-js')
    <script src="{{ asset('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@push('scripts')
    <script src="{{ asset('assets/js/home.js') }}" defer></script>
@endpush

@php
    // Prices come from config/cloudmate.php, so this page always matches the product pages.
    $plans = config('cloudmate.plans');
    $number = static fn ($value): float => (float) str_replace(',', '', (string) $value);
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);
    $lowest = static fn (array $values): string => $inr(min(array_map($number, $values)));
    $sslPrices = collect(config('cloudmate.ssl_catalogue'))->flatMap(fn ($group) => array_column($group['certificates'], 1))->all();

    // [name, who it is for, starting price, per, link]
    $products = [
        ['Web hosting', 'A site for your shop, practice or portfolio, with cPanel and free SSL.', $lowest(array_column($plans['shared'], 'price')), 'month', route('shared-hosting')],
        ['WordPress hosting', 'WordPress and WooCommerce, with backups included.', $lowest(array_column($plans['wordpress'], 'price')), 'month', route('wordpress-hosting')],
        ['VPS', 'Your own virtual server, with root access.', $lowest(array_column($plans['vps'], 'price')), 'month', route('vps-hosting')],
        ['Cloud servers', 'NVMe storage and a fast network, for apps and busy stores.', $lowest(array_column($plans['cloud'], 'monthly')), 'month', route('cloud-servers')],
        ['Dedicated servers', 'A whole physical machine that nobody else shares.', $lowest(array_column($plans['dedicated'], 7)), 'month', route('dedicated-server')],
        ['Reseller hosting', 'Host your own clients under your own brand.', $lowest(array_column($plans['reseller'], 'monthly')), 'month', route('reseller-hosting')],
        ['Domains', 'Register a new name, or move one you already own.', $lowest(array_column(config('cloudmate.domains'), 2)), 'year', route('domains')],
        ['SSL certificates', 'Encrypt your site and show visitors who you are.', $lowest($sslPrices), 'year', route('ssl-certificates')],
        ['Email marketing', 'Campaigns, templates and automation.', null, null, route('contact')],
    ];

    // Customers' own words, from Trustpilot.
    $rescue = ['K. Rahul', 'A hacker hacked my server and made it unbootable. Their team fixed the whole operating system and recovered all the data when every else company declined.'];
    $voices = [
        ['Vanesh', 'Easy to use, great connectivity, minimal effort to understand. Cloudmate has always been my go solution for all projects I have done.'],
        ['Enaram LLC', 'CloudMate help us dealing with high challenges on our servers, from hardware acquisition to high security management. They are available anytime with reasonable prices ! Warmly recommended !'],
        ['Vyom Cloud', "I got to know about cloudmate by one of my friend who is using cloudmate for 3 years. When i started using cloudmate servers for my business. I really got very impressed with their services. Now i'm starts feeling awesome."],
        ['Vimal Anand', 'Best Experience as a customer since 4 year no problem in service and troubleshooting. 10 Star'],
    ];

    $blog = 'https://cloudmate.in/blog/';
    $guides = [
        ['cloudmate-guide-shared-hosting-vs-vps-hosting', 'Shared hosting or VPS: which do you need?'],
        ['managed-wordpress-hosting', 'How managed WordPress hosting cuts your workload'],
        ['optimize-cloud-architecture', 'How to optimize your cloud architecture for business growth'],
        ['cloud-security-challenges-and-solutions', 'Cloud security challenges and their solutions'],
        ['best-elements-of-cloud-hosting-for-effective-database-management-cloudmate', 'What makes cloud hosting good for databases'],
        ['cloud-servers-and-artificial-intelligence', 'How cloud servers and artificial intelligence work together'],
        ['benefits-of-integrating-ai-with-cloud-server', 'Top 10 benefits of integrating AI with cloud servers'],
        ['cloud-hosting-in-transportation', 'Cloud hosting in transportation and the automotive industry'],
        ['future-of-ai-and-cloud-servers-cloudmate', 'The future of AI on scalable cloud servers'],
    ];

    $size = static fn (string $file) => \App\Support\ImageSize::attr(public_path('assets/images/' . $file));
    $client = rtrim(config('cloudmate.client_area_url'), '/');
    $trustpilot = config('cloudmate.trustpilot');
    $domains = config('cloudmate.domain_prices');

    // Leheriya stripes: [color, width, horizontal offset]
    $stripes = [['#0878d4', 70, 0], ['#2b97ea', 26, 88], ['#0a4f97', 54, 150], ['#0878d4', 34, 226], ['#7cc0f5', 12, 272],
        ['#0a4286', 70, 340], ['#2b97ea', 40, 426], ['#0878d4', 84, 520], ['#7cc0f5', 16, 602], ['#0a4f97', 60, 668]];
@endphp

@section('content')
<div class="hm">

    {{-- HERO: the visitor types their own address --}}
    <section class="hm-hero" aria-labelledby="hm-hero-title">
        <svg class="hm-leheriya" viewBox="0 0 900 700" preserveAspectRatio="xMaxYMax slice" fill="none" aria-hidden="true">
            @foreach ($stripes as [$color, $width, $x])
                <path d="M{{ $x - 120 }} 820 C{{ $x + 130 }} 690 {{ $x + 90 }} 560 {{ $x + 250 }} 450 S{{ $x + 330 }} 210 {{ $x + 520 }} 90 S{{ $x + 640 }} -60 {{ $x + 760 }} -140 S{{ $x + 1100 }} -260 {{ $x + 1300 }} -420" stroke="{{ $color }}" stroke-width="{{ $width }}"/>
            @endforeach
        </svg>

        <div class="hm-wrap hm-hero-grid">
            <div class="hm-hero-copy">
                <h1 id="hm-hero-title">Start with a name. We’ll host the rest.</h1>
                <p class="hm-hero-text">Web hosting, servers and domains for businesses in India, with people to help you by ticket at any hour.</p>

                <form class="hm-name" data-name-form action="{{ $client }}/domainchecker.php" method="get">
                    <div class="hm-name-bar">
                        <label class="hm-name-field">
                            <input type="text" name="domain" aria-label="The name you want for your website" placeholder="yourbusiness" autocomplete="off" spellcheck="false" autocapitalize="none" required>
                            <output aria-hidden="true">{{ $domains[1][0] }}</output>
                        </label>
                        <button type="submit">Check this name</button>
                    </div>
                    <div class="hm-tlds" role="radiogroup" aria-label="Domain ending, with starting price">
                        @foreach ($domains as [$tld, $price])
                            <label><input type="radio" name="ending" value="{{ $tld }}" @checked($loop->index === 1)><b>{{ $tld }}</b> <span>{{ $price }}</span></label>
                        @endforeach
                    </div>
                </form>
            </div>

            <div class="hm-hero-photo">
                <img src="{{ asset('assets/images/hero-support-person.webp') }}" {!! $size('hero-support-person.webp') !!} alt="" fetchpriority="high" decoding="async">
            </div>
        </div>
    </section>

    {{-- PRODUCTS: a price list --}}
    <section class="hm-part" id="products" aria-labelledby="hm-products-title">
        <div class="hm-wrap">
            <h2 class="hm-title" id="hm-products-title">Everything we sell, and where prices start</h2>
            <ul class="hm-list">
                @foreach ($products as [$name, $for, $price, $per, $url])
                    <li>
                        <a href="{{ $url }}">
                            <h3>{{ $name }}</h3>
                            <p>{{ $for }}</p>
                            <div class="hm-price">
                                @if ($price)
                                    <small>from</small> <b>{{ $price }}</b> <small>a {{ $per }}</small>
                                @else
                                    <b>Ask us</b>
                                @endif
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            <p class="hm-after">Not sure which one fits? <a class="hm-link" href="{{ route('compare-plans') }}">Compare hosting plans</a></p>
        </div>
    </section>

    {{-- MANAGED PLANS (price toggle and feature notes: pricing.js) --}}
    <section class="hm-part" id="pricing" aria-labelledby="hm-plans-title" data-pricing data-format="number">
        <div class="hm-wrap">
            <div class="hm-plans-head">
                <div>
                    <h2 class="hm-title" id="hm-plans-title">Or have us manage it for you</h2>
                    <p class="hm-lede">Four plans where we look after the hosting and you look after the business.</p>
                </div>
                <div class="hm-billing" role="group" aria-label="Billing period">
                    <button type="button" class="is-active" data-billing-option="monthly" aria-pressed="true">Monthly</button>
                    <button type="button" data-billing-option="yearly" aria-pressed="false">Yearly</button>
                </div>
            </div>

            <div class="hm-plans">
                @foreach ($plans['home'] as $plan)
                    <article @class(['hm-plan', 'is-popular' => $plan['popular']]) data-plan-card="{{ $plan['key'] }}"
                        @if ($plan['price']) data-monthly="{{ $number($plan['price']) }}" data-yearly="{{ $plan['yearly_price'] }}" data-yearly-total="{{ $plan['yearly_price'] }}" @endif>
                        <h3>{{ str_replace(' Plan', '', $plan['name']) }} @if ($plan['popular'])<small>Most popular</small>@endif</h3>
                        <p class="hm-plan-for">{{ $plan['tagline'] }}</p>
                        <div class="hm-plan-price" @if ($plan['price']) aria-live="polite" @endif>
                            @if ($plan['price'])
                                <b>₹<span data-plan-price>{{ $plan['price'] }}</span></b>
                                <small data-plan-period data-text-monthly="a month" data-text-yearly="a year">a month</small>
                                <em data-plan-saving hidden></em>
                            @else
                                <b>Custom</b>
                                <em hidden></em>
                            @endif
                        </div>
                        <a @class(['hm-button', 'is-quiet' => ! $plan['popular']]) href="{{ config('cloudmate.home_checkout_urls.' . $plan['key']) ?? route('contact') }}">{{ $plan['price'] ? $plan['button'] : 'Ask for a quote' }}</a>
                        <ul>
                            @foreach ($plan['groups'] as $heading => $features)
                                @continue($heading === 'Website Builder Available')
                                @foreach ($features as [$label, $tooltip])
                                    <li data-tooltip="{{ $tooltip }}">{{ $label }}</li>
                                @endforeach
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
            <p class="hm-every">A website builder is available with every plan, with WordPress integration, drag-and-drop editing and AI-driven templates.</p>
        </div>
    </section>

    {{-- REVIEWS --}}
    <section class="hm-reviews" id="customer-stories" aria-label="Customer reviews">
        <div class="hm-wrap">
            <figure class="hm-rescue">
                <blockquote>“{{ $rescue[1] }}”</blockquote>
                <figcaption>{{ $rescue[0] }}, on Trustpilot</figcaption>
            </figure>
            <div class="hm-voices">
                @foreach ($voices as [$name, $words])
                    <figure>
                        <blockquote>{{ $words }}</blockquote>
                        <figcaption>{{ $name }}</figcaption>
                    </figure>
                @endforeach
            </div>
            <p class="hm-rating">Rated {{ $trustpilot['rating'] }} from {{ $trustpilot['review_count'] }} reviews. <a href="{{ $trustpilot['url'] }}" target="_blank" rel="noopener noreferrer">Read them on Trustpilot</a></p>
        </div>
    </section>

    {{-- SUPPORT --}}
    <section class="hm-part" aria-labelledby="hm-support-title">
        <div class="hm-wrap hm-support">
            <div class="hm-support-photo">
                <img src="{{ asset('assets/images/support-agent.webp') }}" {!! $size('support-agent.webp') !!} alt="" loading="lazy">
            </div>
            <div>
                <h2 class="hm-title" id="hm-support-title">When something breaks, ask a person</h2>
                <dl class="hm-facts">
                    <div><dt>Tickets</dt><dd>24 hours a day, 365 days a year. <a class="hm-link" href="{{ $client }}/submitticket.php">Open a ticket</a></dd></div>
                    <div><dt>Phone</dt><dd><a class="hm-link" href="tel:+919461043473">{{ config('cloudmate.support_phone') }}</a><br>{{ config('cloudmate.company.office_hours') }}</dd></div>
                    <div><dt>Moving in</dt><dd>We help with setup and with moving your site from another host.</dd></div>
                    <div><dt>Uptime</dt><dd>99.95%, with monitoring around the clock.</dd></div>
                    <div><dt>Security</dt><dd>DDoS protection and SSL on eligible plans.</dd></div>
                    <div><dt>Refunds</dt><dd>Within 7 days, unless the product’s terms say otherwise.</dd></div>
                </dl>
            </div>
        </div>
    </section>

    {{-- GUIDES --}}
    <section class="hm-part" id="insights" aria-labelledby="hm-guides-title">
        <div class="hm-wrap">
            <h2 class="hm-title" id="hm-guides-title">Guides from our blog</h2>
            <div class="hm-guides">
                <a class="hm-guide-lead" href="{{ $blog }}database-management-and-cloud-integration/" target="_blank" rel="noopener">
                    <img src="{{ asset('assets/images/blog/database-management.webp') }}" {!! $size('blog/database-management.webp') !!} alt="" loading="lazy">
                    <h3>Understanding database management</h3>
                    <p>Key concepts, and how databases and the cloud fit together in modern applications.</p>
                </a>
                <div>
                    <ul class="hm-guide-list">
                        @foreach ($guides as [$slug, $title])
                            <li><a href="{{ $blog . $slug }}/" target="_blank" rel="noopener">{{ $title }}</a></li>
                        @endforeach
                    </ul>
                    <p class="hm-after"><a class="hm-link" href="{{ $blog }}" target="_blank" rel="noopener">Read all guides</a></p>
                </div>
            </div>
        </div>
    </section>

    @include('components.faq')

</div>
@endsection
