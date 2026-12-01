
@php
    $megaColumns = [
        'HOSTING' => [
            [
                'icon' => 'fa-solid fa-globe',
                'title' => 'Shared Hosting',
                'text' => 'Fast, reliable hosting for websites.',
                'url' => route('shared-hosting'),
            ],
            [
                'icon' => 'fa-brands fa-wordpress',
                'title' => 'WordPress Hosting',
                'text' => 'Optimized for WordPress websites.',
                'url' => route('wordpress-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-cloud',
                'title' => 'Cloud Hosting',
                'text' => 'Scalable hosting infrastructure.',
                'url' => route('cloud-hosting'),
            ],
        ],

        'SERVERS' => [
            [
                'icon' => 'fa-solid fa-server',
                'title' => 'VPS Hosting',
                'text' => 'More power and flexibility.',
                'url' => route('vps-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-database',
                'title' => 'Dedicated Servers',
                'text' => 'Dedicated computing resources.',
                'url' => route('dedicated-server'),
            ],
            [
                'icon' => 'fa-solid fa-sliders',
                'title' => 'Compare Plans',
                'text' => 'Find the right hosting solution.',
                'url' => route('compare-plans'),
            ],
        ],

        'BUSINESS' => [
            [
                'icon' => 'fa-solid fa-users',
                'title' => 'Reseller Hosting',
                'text' => 'Start your hosting business.',
                'url' => route('reseller-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-chart-line',
                'title' => 'Business Hosting',
                'text' => 'Built for growing businesses.',
                'url' => route('business-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-headset',
                'title' => 'Managed Hosting',
                'text' => 'Infrastructure managed by experts.',
                'url' => route('managed-hosting'),
            ],
        ],
    ];


    $simpleDropdowns = [
        [
            'label' => 'Resellers',
            'class' => '',
            'items' => [
                [
                    'icon' => 'fa-solid fa-users',
                    'title' => 'Reseller Hosting',
                    'text' => 'Start your own hosting business.',
                    'url' => route('reseller-hosting'),
                ],
                [
                    'icon' => 'fa-solid fa-chart-line',
                    'title' => 'Reseller Plans',
                    'text' => 'Find a plan for your customers.',
                    'url' => route('reseller-plans'),
                ],
                [
                    'icon' => 'fa-solid fa-headset',
                    'title' => 'Reseller Support',
                    'text' => 'Assistance for your hosting business.',
                    'url' => route('reseller-support'),
                ],
            ],
        ],

        [
            'label' => 'Servers',
            'class' => '',
            'items' => [
                [
                    'icon' => 'fa-solid fa-server',
                    'title' => 'VPS Servers',
                    'text' => 'Flexible servers with full control.',
                    'url' => route('vps-hosting'),
                ],
                [
                    'icon' => 'fa-solid fa-database',
                    'title' => 'Dedicated Servers',
                    'text' => 'Powerful dedicated infrastructure.',
                    'url' => route('dedicated-server'),
                ],
                [
                    'icon' => 'fa-solid fa-cloud',
                    'title' => 'Cloud Servers',
                    'text' => 'Scalable cloud computing.',
                    'url' => route('cloud-servers'),
                ],
            ],
        ],
    ];


    $supportMenu = [
        [
            'icon' => 'fa-solid fa-circle-question',
            'title' => 'Help Center',
            'text' => 'Find answers to common questions.',
            'url' => route('help-center'),
        ],
        [
            'icon' => 'fa-solid fa-book',
            'title' => 'Knowledge Base',
            'text' => 'Guides and useful resources.',
            'url' => route('knowledge-base'),
        ],
        [
            'icon' => 'fa-solid fa-headset',
            'title' => 'Contact Support',
            'text' => 'Talk to our support team.',
            'url' => route('contact'),
        ],
    ];
@endphp

<header class="cm-navbar" id="cmNavbar">

    <div class="cm-navbar-inner">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="cm-logo" aria-label="CloudMate Home">
            <img src="{{ asset('assets/images/cloudmate-logo-dark.webp') }}" alt="CloudMate" width="1024" height="209">
        </a>

        {{-- DESKTOP NAVIGATION --}}
        <nav class="cm-nav" id="cmMainNav" aria-label="Main navigation">

            <a href="{{ route('home') }}" class="cm-nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>

            {{-- HOSTING MEGA MENU --}}
            <div class="cm-nav-dropdown cm-nav-hosting-dropdown">

                <button type="button" class="cm-nav-link cm-dropdown-trigger" aria-expanded="false">
                    Hosting <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="cm-mega-menu">

                    @foreach ($megaColumns as $label => $links)
                        <div class="cm-mega-column">
                            <span class="cm-mega-label">{{ $label }}</span>

                            @foreach ($links as $link)
                                <a href="{{ $link['url'] }}">
                                    <span class="cm-menu-icon"><i class="{{ $link['icon'] }}"></i></span>
                                    <span>
                                        <strong>{{ $link['title'] }}</strong>
                                        <small>{{ $link['text'] }}</small>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endforeach

                    {{-- FEATURED --}}
                    <div class="cm-mega-feature">
                        <div class="cm-feature-icon"><i class="fa-solid fa-cloud"></i></div>
                        <span>CLOUDMATE HOSTING</span>
                        <h3>Hosting built to grow with your business.</h3>
                        <p>High-performance hosting, reliable infrastructure and expert support.</p>
                        <a href="#">Explore Hosting <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                </div>
            </div>

            {{-- RESELLERS + SERVERS --}}
            @foreach ($simpleDropdowns as $menu)
                <div class="cm-nav-dropdown">
                    <button type="button" class="cm-nav-link cm-dropdown-trigger" aria-expanded="false">
                        {{ $menu['label'] }} <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <div class="cm-simple-dropdown {{ $menu['class'] }}">
                        @foreach ($menu['items'] as $item)
                            <a href="{{ $item['url'] }}">
                                <i class="{{ $item['icon'] }}"></i>
                                <span>
                                    <strong>{{ $item['title'] }}</strong>
                                    <small>{{ $item['text'] }}</small>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <a href="{{ route('ssl-certificates') }}" class="cm-nav-link">SSL Certificates</a>
            <a href="{{ route('domains') }}" class="cm-nav-link">Domains</a>
            <a href="{{ route('about') }}" class="cm-nav-link">About Us</a>

            {{-- SUPPORT --}}
            <div class="cm-nav-dropdown">
                <button type="button" class="cm-nav-link cm-dropdown-trigger" aria-expanded="false">
                    Support <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="cm-simple-dropdown cm-support-menu">
                    @foreach ($supportMenu as $item)
                        <a href="{{ $item['url'] }}">
                            <i class="{{ $item['icon'] }}"></i>
                            <span>
                                <strong>{{ $item['title'] }}</strong>
                                <small>{{ $item['text'] }}</small>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

        </nav>

        {{-- RIGHT ACTIONS --}}
        <div class="cm-navbar-actions">

            <a href="tel:+919461043473" class="cm-navbar-phone">
                <i class="fa-solid fa-phone-volume"></i>
                <span>
                    <strong>+91 94610 43473</strong>
                    <small>10:00 AM – 5:00 PM</small>
                </span>
            </a>

            <a href="#" class="cm-login">LOGIN</a>
            <a href="#" class="cm-get-started">Get Started</a>

        </div>

        {{-- MOBILE TOGGLE --}}
        <button type="button" class="cm-mobile-toggle" id="cmMobileToggle" aria-label="Open navigation menu"
            aria-expanded="false" aria-controls="cmMainNav">
            <i class="fa-solid fa-bars"></i>
        </button>

    </div>

</header>

{{-- MOBILE/DROPDOWN BACKDROP --}}
<div class="cm-nav-overlay" id="cmNavOverlay"></div>