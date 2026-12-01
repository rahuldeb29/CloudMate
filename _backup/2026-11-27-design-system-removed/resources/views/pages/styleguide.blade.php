@extends('layouts.app')

{{--
| Design system style guide (phase 2). Not indexed and not in the sitemap.
| Shows every token in public/assets/css/tokens.css and every component in
| public/assets/css/components.css / resources/views/components/ds/.
| Sample plans use the real VPS plans from config/cloudmate.php.
--}}

@section('title', 'Design System | CloudMate')
@section('meta_description', 'Internal style guide for the CloudMate website: colours, type, spacing and shared components.')
@section('robots', 'noindex, nofollow')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styleguide.css') }}">
@endpush

@php
    $colours = [
        'Brand and text' => [
            ['Brand', '--ds-color-brand', 'Buttons, links, key actions'],
            ['Brand hover', '--ds-color-brand-hover', 'Hover and pressed'],
            ['Brand soft', '--ds-color-brand-soft', 'Tints behind brand content'],
            ['Ink', '--ds-color-ink', 'Headings'],
            ['Body', '--ds-color-body', 'Body text'],
            ['Muted', '--ds-color-muted', 'Secondary text'],
        ],
        'Surfaces and lines' => [
            ['Surface', '--ds-color-surface', 'Page and cards'],
            ['Surface alt', '--ds-color-surface-alt', 'Tinted sections'],
            ['Surface dark', '--ds-color-surface-dark', 'One dark section per page'],
            ['Line', '--ds-color-line', 'Borders and dividers'],
            ['Line strong', '--ds-color-line-strong', 'Outline buttons, inputs'],
        ],
        'Status' => [
            ['Success', '--ds-color-success', 'Ticks, "active"'],
            ['Warning', '--ds-color-warning', 'Notices'],
            ['Error', '--ds-color-error', 'Errors'],
            ['Highlight', '--ds-color-highlight', '"Most popular" ribbons'],
        ],
    ];

    $families = [
        ['hosting', 'Hosting', 'Shared, WordPress, Business', 'fa-solid fa-server'],
        ['servers', 'Servers and Cloud', 'VPS, Cloud, Cloud Servers, Dedicated', 'fa-solid fa-microchip'],
        ['domains', 'Domains and SSL', 'Domains, SSL certificates', 'fa-solid fa-globe'],
        ['reseller', 'Reseller', 'Reseller Hosting, Plans, Support', 'fa-solid fa-store'],
        ['support', 'Support and company', 'Help, Knowledge Base, Contact, About', 'fa-solid fa-headset'],
    ];

    $typeScale = [
        ['--ds-text-4xl', '56px', 'Page heading'],
        ['--ds-text-3xl', '40px', 'Section heading'],
        ['--ds-text-2xl', '32px', 'Section heading on phones'],
        ['--ds-text-xl', '24px', 'Small heading, prices'],
        ['--ds-text-lg', '20px', 'Card title'],
        ['--ds-text-md', '18px', 'Lead paragraph'],
        ['--ds-text-base', '16px', 'Body text'],
        ['--ds-text-sm', '14px', 'Small print, table cells'],
        ['--ds-text-xs', '12px', 'Labels, badges'],
    ];

    // Real VPS plans for the pricing-card and table samples.
    $vps = config('cloudmate.plans.vps');
    $inr = static fn (float $amount): string => '₹' . number_format($amount, fmod($amount, 1) == 0 ? 0 : 2);
@endphp

@section('content')
    <div class="ds-styleguide">

        {{-- INTRO --}}
        <section class="ds-section ds-section--alt ds-section--sm">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Internal · not indexed" title="CloudMate design system" size="lg" align="left" level="h1"
                    text="Every colour, size and component the website is built from. Change a value in tokens.css and it updates everywhere that uses it." />
                <p class="ds-card__text">
                    Files: <code class="sg-code">public/assets/css/tokens.css</code>,
                    <code class="sg-code">public/assets/css/components.css</code>,
                    <code class="sg-code">resources/views/components/ds/</code>
                </p>
            </div>
        </section>

        <nav class="sg-nav" aria-label="Style guide sections">
            <div class="ds-container">
                <ul>
                    @foreach (['colour' => 'Colour', 'type' => 'Type', 'space' => 'Spacing & shape', 'buttons' => 'Buttons', 'headings' => 'Headings', 'cards' => 'Cards & badges', 'forms' => 'Search & callout', 'plans' => 'Pricing cards', 'table' => 'Comparison table', 'cta' => 'Call to action'] as $anchor => $name)
                        <li><a href="#sg-{{ $anchor }}">{{ $name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </nav>

        {{-- COLOUR --}}
        <section class="ds-section" id="sg-colour">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Tokens" title="Colour" align="left"
                    text="Brand blue is kept for actions. Each product family has one accent, so colour tells visitors where they are." />

                @foreach ($colours as $group => $items)
                    <div class="sg-block">
                        <h3 class="sg-label">{{ $group }}</h3>
                        <div class="sg-swatches">
                            @foreach ($items as [$name, $token, $use])
                                <div class="sg-swatch">
                                    <span style="background: var({{ $token }})"></span>
                                    <div><strong>{{ $name }}</strong><code class="sg-code">{{ $token }}</code><br>{{ $use }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="sg-block">
                    <h3 class="sg-label">Product-family accents</h3>
                    <div class="ds-grid ds-grid--3">
                        @foreach ($families as [$key, $name, $pages, $icon])
                            <div class="ds-card ds-accent-{{ $key }}">
                                <span class="ds-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                                <h4 class="ds-card__title">{{ $name }}</h4>
                                <p class="ds-card__text">{{ $pages }}</p>
                                <div class="sg-inline">
                                    <span class="ds-badge">Badge</span>
                                    <code class="sg-code">.ds-accent-{{ $key }}</code>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- TYPE --}}
        <section class="ds-section ds-section--alt" id="sg-type">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Tokens" title="Typography" align="left"
                    text="Poppins only, nine sizes. Body text is 16px, so pages are easier to read than the 12–13px used today." />

                @foreach ($typeScale as [$token, $size, $use])
                    <div class="sg-type-row">
                        <div><strong class="ds-card__title">{{ $size }}</strong><br><code class="sg-code">{{ $token }}</code><br><small class="ds-card__text">{{ $use }}</small></div>
                        <p style="font-size: var({{ $token }}); font-weight: {{ (int) $size >= 24 ? 700 : 400 }}; letter-spacing: {{ (int) $size >= 32 ? 'var(--ds-tracking-tight)' : '0' }}">
                            Reliable hosting for every business
                        </p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- SPACING, RADIUS, SHADOW --}}
        <section class="ds-section" id="sg-space">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Tokens" title="Spacing, corners and shadows" align="left"
                    text="Spacing moves in 4px steps. Five corner radii and three shadows replace the 26 radii and 79 shadows used today." />

                <div class="sg-block">
                    <h3 class="sg-label">Spacing</h3>
                    <div class="sg-row">
                        @foreach ([1 => 4, 2 => 8, 3 => 12, 4 => 16, 5 => 24, 6 => 32, 7 => 48, 8 => 64, 9 => 96] as $step => $px)
                            <div class="sg-space"><span style="height: var(--ds-space-{{ $step }})"></span>{{ $px }}px<code class="sg-code">space-{{ $step }}</code></div>
                        @endforeach
                    </div>
                </div>

                <div class="sg-block">
                    <h3 class="sg-label">Corner radius</h3>
                    <div class="sg-row">
                        @foreach (['sm' => '6px · badges', 'md' => '10px · buttons', 'lg' => '16px · cards', 'xl' => '24px · panels', 'pill' => 'pill · tags'] as $size => $use)
                            <div class="sg-box" style="border-radius: var(--ds-radius-{{ $size }})">{{ $use }}</div>
                        @endforeach
                    </div>
                </div>

                <div class="sg-block">
                    <h3 class="sg-label">Shadows and focus</h3>
                    <div class="sg-row">
                        @foreach (['sm' => 'Small · cards', 'md' => 'Medium · hover, search', 'lg' => 'Large · featured, panels'] as $size => $use)
                            <div class="sg-box" style="border-radius: var(--ds-radius-lg); box-shadow: var(--ds-shadow-{{ $size }})">{{ $use }}</div>
                        @endforeach
                        <div class="sg-box" style="border-radius: var(--ds-radius-md); box-shadow: var(--ds-focus-ring)">Keyboard focus ring</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- BUTTONS --}}
        <section class="ds-section ds-section--alt" id="sg-buttons">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Buttons" align="left"
                    text="Four styles, two sizes. Replaces the ten separate button styles used across pages today." />

                <div class="sg-split">
                    <div class="sg-panel" style="background: var(--ds-color-surface)">
                        <h3 class="sg-label">On light backgrounds</h3>
                        <div class="sg-inline">
                            <x-ds.button href="#sg-buttons" icon="fa-solid fa-arrow-right">Primary</x-ds.button>
                            <x-ds.button href="#sg-buttons" variant="outline">Outline</x-ds.button>
                            <x-ds.button href="#sg-buttons" variant="ghost">Ghost</x-ds.button>
                        </div>
                        <div class="sg-inline" style="margin-top: var(--ds-space-4)">
                            <x-ds.button href="#sg-buttons" size="lg" icon="fa-solid fa-arrow-right">Large primary</x-ds.button>
                            <x-ds.button href="#sg-buttons" size="lg" variant="outline">Large outline</x-ds.button>
                        </div>
                    </div>
                    <div class="sg-panel sg-panel--dark ds-section--dark">
                        <h3 class="sg-label" style="color: #fff">On dark backgrounds</h3>
                        <div class="sg-inline">
                            <x-ds.button href="#sg-buttons" variant="white" icon="fa-solid fa-arrow-right">White</x-ds.button>
                            <x-ds.button href="#sg-buttons" variant="outline">Outline</x-ds.button>
                            <x-ds.button href="#sg-buttons" variant="ghost">Ghost</x-ds.button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- HEADINGS --}}
        <section class="ds-section" id="sg-headings">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Section headings" align="left"
                    text="Centred for big moments, left-aligned for most content. The small label is optional." />

                <div class="sg-split">
                    <div class="sg-panel" style="background: var(--ds-color-surface-alt)">
                        <x-ds.section-heading eyebrow="Pricing" title="Choose your VPS plan" text="Dedicated resources with full root access." />
                    </div>
                    <div class="sg-panel" style="background: var(--ds-color-surface-alt)">
                        <x-ds.section-heading title="Why businesses move to CloudMate" align="left" text="Left-aligned, with no label: calmer for content sections." />
                    </div>
                </div>
            </div>
        </section>

        {{-- CARDS AND BADGES --}}
        <section class="ds-section ds-section--alt" id="sg-cards">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Cards, icon tiles, badges and pills" align="left" />

                <div class="ds-grid ds-grid--3">
                    <div class="ds-card">
                        <span class="ds-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></span>
                        <h3 class="ds-card__title">Static card</h3>
                        <p class="ds-card__text">For features and facts. Border, small shadow and 16px corners.</p>
                    </div>
                    <a href="#sg-cards" class="ds-card ds-accent-servers">
                        <span class="ds-icon"><i class="fa-solid fa-microchip" aria-hidden="true"></i></span>
                        <h3 class="ds-card__title">Linked card</h3>
                        <p class="ds-card__text">Lifts slightly on hover and takes its product-family accent.</p>
                        <span class="ds-card__link">Learn more <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                    <div class="ds-card">
                        <h3 class="ds-card__title">Checklist</h3>
                        <ul class="ds-checklist">
                            <li>Free SSL certificate</li>
                            <li>24/7 support from our team</li>
                            <li>Full root access</li>
                        </ul>
                    </div>
                </div>

                <div class="sg-block">
                    <h3 class="sg-label">Badges</h3>
                    <div class="sg-inline">
                        <span class="ds-badge">Default</span>
                        <span class="ds-badge ds-accent-domains">Domains</span>
                        <span class="ds-badge ds-accent-reseller">Reseller</span>
                        <span class="ds-badge ds-badge--success"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Active</span>
                        <span class="ds-badge ds-badge--highlight"><i class="fa-solid fa-star" aria-hidden="true"></i> Most popular</span>
                    </div>
                </div>

                <div class="sg-block">
                    <h3 class="sg-label">Pills (filters and topic choices)</h3>
                    <div class="sg-inline">
                        <button type="button" class="ds-pill is-active">All</button>
                        <button type="button" class="ds-pill">cPanel</button>
                        <button type="button" class="ds-pill"><i class="fa-brands fa-wordpress" aria-hidden="true"></i> WordPress</button>
                        <button type="button" class="ds-pill">Security</button>
                    </div>
                </div>
            </div>
        </section>

        {{-- SEARCH AND CALLOUT --}}
        <section class="ds-section" id="sg-forms">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Search field and callout" align="left" />

                <form class="ds-search" role="search" action="{{ route('knowledge-base') }}" method="get">
                    <label class="ds-search__field">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <span class="ds-sr-only">Search guides</span>
                        <input type="search" name="q" placeholder="Search guides, e.g. DMARC, PHP limits">
                    </label>
                    <x-ds.button type="submit">Search</x-ds.button>
                </form>

                <div class="sg-block">
                    <x-ds.callout icon="fa-solid fa-scale-balanced" title="Not sure which plan fits?"
                        text="Compare every type of CloudMate hosting side by side.">
                        <x-ds.button :href="route('compare-plans')">Compare plans</x-ds.button>
                        <x-ds.button :href="route('contact')" variant="outline">Talk to us</x-ds.button>
                    </x-ds.callout>
                </div>

                <div class="sg-block">
                    <x-ds.callout class="ds-accent-domains" icon="fa-solid fa-globe" title="With a product-family accent"
                        text="Add .ds-accent-domains (or hosting, servers, reseller, support) to recolour it." />
                </div>
            </div>
        </section>

        {{-- PRICING CARDS --}}
        <section class="ds-section ds-section--alt ds-accent-servers" id="sg-plans">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Pricing card"
                    text="One card for every product page, replacing the seven versions used today. Sample: the real VPS plans." />

                <div class="ds-plan-grid">
                    @foreach ($vps as $plan)
                        <x-ds.plan-card
                            :name="$plan['name']"
                            :price="$inr($plan['price'])"
                            period="/month"
                            :description="$plan['description']"
                            icon="fa-solid fa-layer-group"
                            :ribbon="$plan['popular'] ? 'Most popular' : null"
                            features-title="Top features"
                            :features="[$plan['cpu'], $plan['ram'] . ' RAM', $plan['storage'] . ' NVMe SSD', $plan['bandwidth'] . ' bandwidth']"
                            :url="route('vps-hosting')"
                            cta="View plan" />
                    @endforeach
                </div>
            </div>
        </section>

        {{-- COMPARISON TABLE --}}
        <section class="ds-section ds-section--dark ds-accent-servers" id="sg-table">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Comparison table"
                    text="One table for every page. The first column stays put while the table scrolls sideways on phones." />

                <x-ds.compare-table label="VPS plan comparison" corner="Features" corner-note="Prices per month"
                    :columns="array_map(fn ($plan) => [
                        'name' => $plan['name'],
                        'price' => $inr($plan['price']),
                        'period' => '/mo',
                        'url' => route('vps-hosting'),
                        'cta' => 'View plan',
                        'featured' => $plan['popular'],
                    ], $vps)"
                    :rows="[
                        ['label' => 'vCPU', 'icon' => 'fa-solid fa-microchip', 'values' => array_column($vps, 'cpu')],
                        ['label' => 'RAM', 'icon' => 'fa-solid fa-memory', 'values' => array_column($vps, 'ram')],
                        ['label' => 'NVMe SSD storage', 'icon' => 'fa-solid fa-hard-drive', 'values' => array_column($vps, 'storage')],
                        ['label' => 'Bandwidth', 'icon' => 'fa-solid fa-right-left', 'values' => array_column($vps, 'bandwidth')],
                        ['label' => 'Full root access', 'icon' => 'fa-solid fa-terminal', 'values' => array_fill(0, count($vps), true)],
                    ]" />
            </div>
        </section>

        {{-- CALL TO ACTION --}}
        <section class="ds-section" id="sg-cta">
            <div class="ds-container">
                <x-ds.section-heading eyebrow="Component" title="Call to action" align="left"
                    text="One block at the bottom of each page, replacing the blue CTA bar and the separate 'Need help choosing a hosting plan?' banner." />

                <x-ds.cta title="Ready to launch your website?" text="Pick a plan in minutes, or talk to our team and we'll help you choose.">
                    <x-ds.button :href="route('compare-plans')" variant="white" size="lg" icon="fa-solid fa-arrow-right">Compare plans</x-ds.button>
                    <x-ds.button :href="route('contact')" variant="outline" size="lg">Talk to us</x-ds.button>
                </x-ds.cta>
            </div>
        </section>

    </div>
@endsection
