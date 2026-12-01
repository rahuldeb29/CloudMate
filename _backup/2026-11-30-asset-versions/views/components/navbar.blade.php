
@php
    $megaColumns = [
        'HOSTING' => [
            [
                'icon' => 'fa-solid fa-layer-group',
                'title' => 'Shared Hosting',
                'text' => 'Fast, reliable hosting for websites.',
                'url' => route('shared-hosting'),
            ],
            [
                'icon' => 'fa-brands fa-wordpress-simple',
                'title' => 'WordPress Hosting',
                'text' => 'Optimized for WordPress websites.',
                'url' => route('wordpress-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-cloud-arrow-up',
                'title' => 'Cloud Hosting',
                'text' => 'Scalable hosting infrastructure.',
                'url' => route('cloud-hosting'),
            ],
            [
                'icon' => 'fa-brands fa-windows',
                'title' => 'Windows Hosting',
                'text' => 'ASP.NET, MS SQL and Plesk.',
                'url' => route('windows-hosting'),
            ],
        ],

        'BUSINESS' => [
            [
                'icon' => 'fa-solid fa-briefcase',
                'title' => 'Business Hosting',
                'text' => 'Built for growing businesses.',
                'url' => route('business-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-user-gear',
                'title' => 'Managed Hosting',
                'text' => 'We run and monitor it for you.',
                'url' => route('managed-hosting'),
            ],
            [
                'icon' => 'fa-solid fa-scale-balanced',
                'title' => 'Compare Plans',
                'text' => 'Find the right hosting plan.',
                'url' => route('compare-plans'),
            ],
        ],
    ];


    $simpleDropdowns = [
        [
            'label' => 'Resellers',
            'class' => 'cm-tone-violet',
            'items' => [
                [
                    'icon' => 'fa-solid fa-store',
                    'title' => 'Reseller Hosting',
                    'text' => 'Start your own hosting business.',
                    'url' => route('reseller-hosting'),
                ],
                [
                    'icon' => 'fa-solid fa-tags',
                    'title' => 'Reseller Plans',
                    'text' => 'Find a plan for your customers.',
                    'url' => route('reseller-plans'),
                ],
                [
                    'icon' => 'fa-solid fa-handshake-angle',
                    'title' => 'Reseller Support',
                    'text' => 'Assistance for your hosting business.',
                    'url' => route('reseller-support'),
                ],
            ],
        ],

        [
            'label' => 'Servers',
            'class' => 'cm-tone-teal',
            'items' => [
                [
                    'icon' => 'fa-solid fa-server',
                    'title' => 'VPS Servers',
                    'text' => 'Flexible servers with full control.',
                    'url' => route('vps-hosting'),
                ],
                [
                    'icon' => 'fa-solid fa-user-gear',
                    'title' => 'Managed VPS',
                    'text' => 'A VPS our team runs for you.',
                    'url' => route('managed-vps'),
                ],
                [
                    'icon' => 'fa-solid fa-microchip',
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
                [
                    'icon' => 'fa-solid fa-location-dot',
                    'title' => 'VPS India',
                    'text' => 'Virtual servers hosted in India.',
                    'url' => route('vps-india'),
                ],
                [
                    'icon' => 'fa-solid fa-warehouse',
                    'title' => 'Colocation',
                    'text' => 'Your server, our data center.',
                    'url' => route('colocation'),
                ],
            ],
        ],
    ];


    $companyMenu = [
            'label' => 'Company',
            'class' => 'cm-tone-violet',
            'items' => [
                [
                    'icon' => 'fa-solid fa-building',
                    'title' => 'About Us',
                    'text' => 'Who we are and what we do.',
                    'url' => route('about'),
                ],
                [
                    'icon' => 'fa-solid fa-code',
                    'title' => 'Web Development',
                    'text' => 'Websites, stores and web apps.',
                    'url' => route('web-development'),
                ],
                [
                    'icon' => 'fa-solid fa-magnifying-glass-chart',
                    'title' => 'SEO',
                    'text' => 'Help customers find you.',
                    'url' => route('seo'),
                ],
                [
                    'icon' => 'fa-solid fa-envelope-open-text',
                    'title' => 'Email Marketing',
                    'text' => 'Email, SMS and WhatsApp campaigns.',
                    'url' => route('email-marketing'),
                ],
                [
                    'icon' => 'fa-solid fa-building-shield',
                    'title' => 'Data Center',
                    'text' => 'Where your website lives.',
                    'url' => route('data-center'),
                ],
                [
                    'icon' => 'fa-solid fa-building-columns',
                    'title' => 'Investor Relations',
                    'text' => 'For investors and partners.',
                    'url' => route('investor'),
                ],
            ],
        ];

    $supportMenu = [
        [
            'icon' => 'fa-solid fa-life-ring',
            'title' => 'Help Center',
            'text' => 'Find answers to common questions.',
            'url' => route('help-center'),
        ],
        [
            'icon' => 'fa-solid fa-book-open',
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
        [
            'icon' => 'fa-solid fa-flag',
            'title' => 'Report Abuse',
            'text' => 'Spam, phishing and illegal content.',
            'url' => route('abuse'),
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
                    <div class="cm-mega-body">

                    @foreach ($megaColumns as $label => $links)
                        <div class="cm-mega-column">
                            <span class="cm-mega-label">{{ $label }}</span>

                            @foreach ($links as $link)
                                <a href="{{ $link['url'] }}">
                                    <span class="cm-menu-icon"><i class="{{ $link['icon'] }}"></i></span>
                                    <span class="cm-menu-text">
                                        <strong>{{ $link['title'] }}</strong>
                                        <small>{{ $link['text'] }}</small>
                                    </span>
                                    <i class="fa-solid fa-arrow-right cm-menu-arrow" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    @endforeach

                    {{-- FEATURED --}}
                    <div class="cm-mega-feature">
                        <span class="cm-feature-badge">CLOUDMATE HOSTING</span>
                        <h3>Hosting built to grow with your business.</h3>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Free SSL on every plan</li>
                            <li><i class="fa-solid fa-check"></i> NVMe SSD storage</li>
                            <li><i class="fa-solid fa-check"></i> Expert support</li>
                        </ul>
                        <a href="{{ route('shared-hosting') }}" class="cm-feature-btn">View plans <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    </div>

                    <div class="cm-mega-footer">
                        <span>Not sure which plan fits? <a href="{{ route('compare-plans') }}">Compare all plans <i class="fa-solid fa-arrow-right"></i></a></span>
                        <a href="tel:+919461043473" class="cm-mega-footer-phone"><i class="fa-solid fa-phone"></i> Talk to sales: +91 94610 43473</a>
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
                                <span class="cm-menu-icon"><i class="{{ $item['icon'] }}"></i></span>
                                <span class="cm-menu-text">
                                    <strong>{{ $item['title'] }}</strong>
                                    <small>{{ $item['text'] }}</small>
                                </span>
                                <i class="fa-solid fa-arrow-right cm-menu-arrow" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <a href="{{ route('ssl-certificates') }}" class="cm-nav-link">SSL Certificates</a>
            <a href="{{ route('domains') }}" class="cm-nav-link">Domains</a>
            {{-- COMPANY --}}
            @foreach ([$companyMenu] as $menu)
                <div class="cm-nav-dropdown">
                    <button type="button" class="cm-nav-link cm-dropdown-trigger" aria-expanded="false">
                        {{ $menu['label'] }} <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <div class="cm-simple-dropdown {{ $menu['class'] }}">
                        @foreach ($menu['items'] as $item)
                            <a href="{{ $item['url'] }}">
                                <span class="cm-menu-icon"><i class="{{ $item['icon'] }}"></i></span>
                                <span class="cm-menu-text">
                                    <strong>{{ $item['title'] }}</strong>
                                    <small>{{ $item['text'] }}</small>
                                </span>
                                <i class="fa-solid fa-arrow-right cm-menu-arrow" aria-hidden="true"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- SUPPORT --}}
            <div class="cm-nav-dropdown">
                <button type="button" class="cm-nav-link cm-dropdown-trigger" aria-expanded="false">
                    Support <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="cm-simple-dropdown cm-support-menu cm-tone-green">
                    @foreach ($supportMenu as $item)
                        <a href="{{ $item['url'] }}">
                            <span class="cm-menu-icon"><i class="{{ $item['icon'] }}"></i></span>
                            <span class="cm-menu-text">
                                <strong>{{ $item['title'] }}</strong>
                                <small>{{ $item['text'] }}</small>
                            </span>
                            <i class="fa-solid fa-arrow-right cm-menu-arrow" aria-hidden="true"></i>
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

            <a href="{{ config('cloudmate.client_area_url') }}clientarea.php" class="cm-login">LOGIN</a>
            <a href="{{ route('compare-plans') }}" class="cm-get-started">Get Started</a>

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