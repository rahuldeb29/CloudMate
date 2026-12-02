@php
    /*
    | Navbar menus. Each item: icon, title, text (one concrete line), url, optional badge.
    | A dropdown with two groups shows them side by side on desktop.
    */
    $sharedFrom = collect(config('cloudmate.plans.shared'))->min(fn ($plan) => (float) $plan['price']);
    $vpsFrom = collect(config('cloudmate.plans.vps'))->min('price');

    $hostingColumns = [
        'HOSTING' => [
            ['icon' => 'fa-solid fa-layer-group', 'title' => 'Shared Hosting', 'text' => 'cPanel websites with free SSL and email.', 'url' => route('shared-hosting'), 'badge' => 'Popular'],
            ['icon' => 'fa-brands fa-wordpress-simple', 'title' => 'WordPress Hosting', 'text' => 'Managed WordPress with daily backups.', 'url' => route('wordpress-hosting')],
            ['icon' => 'fa-brands fa-windows', 'title' => 'Windows Hosting', 'text' => 'ASP.NET, MS SQL and Plesk.', 'url' => route('windows-hosting')],
        ],
        'BUSINESS & CLOUD' => [
            ['icon' => 'fa-solid fa-briefcase', 'title' => 'Business Hosting', 'text' => 'More resources for busy business sites.', 'url' => route('business-hosting')],
            ['icon' => 'fa-solid fa-cloud-arrow-up', 'title' => 'Cloud Hosting', 'text' => 'Scale resources up as traffic grows.', 'url' => route('cloud-hosting')],
            ['icon' => 'fa-solid fa-user-gear', 'title' => 'Managed Hosting', 'text' => 'We set it up, monitor and look after it.', 'url' => route('managed-hosting')],
        ],
    ];

    $hostingCities = [
        'Chandigarh' => route('shared-hosting-in-chandigarh'),
        'Jaipur' => route('shared-hosting-in-jaipur'),
        'Udaipur' => route('shared-hosting-in-udaipur'),
    ];

    $dropdowns = [
        [
            'label' => 'Resellers',
            'groups' => [[
                ['icon' => 'fa-solid fa-store', 'title' => 'Reseller Hosting', 'text' => 'Start your own hosting business.', 'url' => route('reseller-hosting')],
                ['icon' => 'fa-solid fa-tags', 'title' => 'Reseller Plans', 'text' => 'Compare reseller packages.', 'url' => route('reseller-plans')],
                ['icon' => 'fa-solid fa-handshake-angle', 'title' => 'Reseller Support', 'text' => 'Help for you and your customers.', 'url' => route('reseller-support')],
            ]],
        ],
        [
            'label' => 'Servers',
            'groups' => [
                'VPS' => [
                    ['icon' => 'fa-solid fa-server', 'title' => 'VPS Servers', 'text' => 'Full root access, from ₹' . number_format($vpsFrom) . '/mo.', 'url' => route('vps-hosting'), 'badge' => 'Popular'],
                    ['icon' => 'fa-solid fa-user-gear', 'title' => 'Managed VPS', 'text' => 'A VPS our team runs for you.', 'url' => route('managed-vps')],
                    ['icon' => 'fa-solid fa-location-dot', 'title' => 'VPS India', 'text' => 'Servers in India, close to your users.', 'url' => route('vps-india')],
                    ['icon' => 'fa-solid fa-earth-europe', 'title' => 'VPS UK', 'text' => 'Self-managed VPS in Derby, UK.', 'url' => route('vps-derby')],
                ],
                'CLOUD & BARE METAL' => [
                    ['icon' => 'fa-solid fa-cloud', 'title' => 'Cloud Servers', 'text' => 'NVMe storage and a 1 Gbps port.', 'url' => route('cloud-servers')],
                    ['icon' => 'fa-solid fa-microchip', 'title' => 'Dedicated Servers', 'text' => 'A whole machine, nothing shared.', 'url' => route('dedicated-server')],
                    ['icon' => 'fa-solid fa-warehouse', 'title' => 'Colocation', 'text' => 'Your server, our data center.', 'url' => route('colocation')],
                ],
            ],
        ],
    ];

    $companyMenu = [
        'label' => 'Company',
        'align' => 'right',
        'groups' => [
            'COMPANY' => [
                ['icon' => 'fa-solid fa-building', 'title' => 'About Us', 'text' => 'Who we are and what we do.', 'url' => route('about')],
                ['icon' => 'fa-solid fa-building-shield', 'title' => 'Data Center', 'text' => 'Where your website lives.', 'url' => route('data-center')],
                ['icon' => 'fa-solid fa-building-columns', 'title' => 'Investor Relations', 'text' => 'For investors and partners.', 'url' => route('investor')],
            ],
            'SERVICES' => [
                ['icon' => 'fa-solid fa-code', 'title' => 'Web Development', 'text' => 'Websites, stores and web apps.', 'url' => route('web-development')],
                ['icon' => 'fa-solid fa-magnifying-glass-chart', 'title' => 'SEO', 'text' => 'Help customers find you on Google.', 'url' => route('seo')],
                ['icon' => 'fa-solid fa-envelope-open-text', 'title' => 'Email Marketing', 'text' => 'Email, SMS and WhatsApp campaigns.', 'url' => route('email-marketing')],
            ],
        ],
    ];

    $supportMenu = [
        'label' => 'Support',
        'align' => 'right',
        'groups' => [[
            ['icon' => 'fa-solid fa-life-ring', 'title' => 'Help Center', 'text' => 'Answers to common questions.', 'url' => route('help-center')],
            ['icon' => 'fa-solid fa-book-open', 'title' => 'Knowledge Base', 'text' => 'Step-by-step guides.', 'url' => route('knowledge-base')],
            ['icon' => 'fa-solid fa-headset', 'title' => 'Contact Support', 'text' => 'Talk to our support team.', 'url' => route('contact')],
            ['icon' => 'fa-solid fa-flag', 'title' => 'Report Abuse', 'text' => 'Spam, phishing and illegal content.', 'url' => route('abuse')],
        ]],
    ];

    // Current page: highlights the item and its menu
    $here = rtrim(url()->current(), '/');
    $isHere = fn (string $url): bool => rtrim($url, '/') === $here;
    $menuHasHere = fn (array $groups): bool => collect($groups)->flatten(1)->contains(fn ($item) => $isHere($item['url']));
    $hostingHere = $menuHasHere($hostingColumns) || collect($hostingCities)->contains(fn ($url) => $isHere($url));
@endphp

{{-- One menu item (all dropdowns) --}}
@php
    $menuItem = function (array $item) use ($isHere): string {
        $current = $isHere($item['url']);
        return '<a href="' . e($item['url']) . '"' . ($current ? ' class="is-current" aria-current="page"' : '') . '>'
            . '<span class="cm-menu-icon"><i class="' . e($item['icon']) . '"></i></span>'
            . '<span class="cm-menu-text"><strong>' . e($item['title'])
            . (isset($item['badge']) ? ' <span class="cm-menu-badge">' . e($item['badge']) . '</span>' : '')
            . '</strong><small>' . e($item['text']) . '</small></span>'
            . '<i class="fa-solid fa-arrow-right cm-menu-arrow" aria-hidden="true"></i></a>';
    };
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

                <button type="button" class="cm-nav-link cm-dropdown-trigger {{ $hostingHere ? 'active' : '' }}" aria-expanded="false">
                    Hosting <i class="fa-solid fa-chevron-down"></i>
                </button>

                <div class="cm-mega-menu">
                    <div class="cm-mega-body">

                    @foreach ($hostingColumns as $label => $links)
                        <div class="cm-mega-column">
                            <span class="cm-mega-label">{{ $label }}</span>
                            @foreach ($links as $link)
                                {!! $menuItem($link) !!}
                            @endforeach
                        </div>
                    @endforeach

                    {{-- FEATURED: starting price --}}
                    <div class="cm-mega-feature">
                        <span class="cm-feature-badge">SHARED HOSTING</span>
                        <p class="cm-feature-price">
                            <small>Plans from</small>
                            <strong>₹{{ number_format($sharedFrom, 2) }}<span>/mo</span></strong>
                            <em>Prices include 18% GST</em>
                        </p>
                        <ul>
                            <li><i class="fa-solid fa-check"></i> Free SSL on every plan</li>
                            <li><i class="fa-solid fa-check"></i> NVMe SSD storage</li>
                            <li><i class="fa-solid fa-check"></i> Expert support</li>
                        </ul>
                        <a href="{{ route('shared-hosting') }}#cmsh-plans" class="cm-feature-btn">See shared plans <i class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    </div>

                    <div class="cm-mega-footer">
                        <span>Not sure which plan fits? <a href="{{ route('compare-plans') }}">Compare all plans <i class="fa-solid fa-arrow-right"></i></a></span>
                        <span class="cm-mega-cities">
                            <i class="fa-solid fa-location-dot" aria-hidden="true"></i> Hosting in
                            @foreach ($hostingCities as $city => $url)
                                <a href="{{ $url }}" @if ($isHere($url)) class="is-current" aria-current="page" @endif>{{ $city }}</a>@if (!$loop->last)<span aria-hidden="true">·</span>@endif
                            @endforeach
                        </span>
                    </div>
                </div>
            </div>

            {{-- RESELLERS, SERVERS, (SSL, DOMAINS), COMPANY, SUPPORT --}}
            @foreach ([...$dropdowns, 'links', $companyMenu, $supportMenu] as $menu)
                @if ($menu === 'links')
                    <a href="{{ route('ssl-certificates') }}" class="cm-nav-link {{ $isHere(route('ssl-certificates')) ? 'active' : '' }}">SSL Certificates</a>
                    <a href="{{ route('domains') }}" class="cm-nav-link {{ $isHere(route('domains')) ? 'active' : '' }}">Domains</a>
                    @continue
                @endif

                @php($grouped = count($menu['groups']) > 1)
                <div class="cm-nav-dropdown {{ ($menu['align'] ?? '') === 'right' ? 'cm-dropdown-right' : '' }}">
                    <button type="button" class="cm-nav-link cm-dropdown-trigger {{ $menuHasHere($menu['groups']) ? 'active' : '' }}" aria-expanded="false">
                        {{ $menu['label'] }} <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <div class="cm-simple-dropdown {{ $grouped ? 'cm-dropdown-cols' : '' }}">
                        @foreach ($menu['groups'] as $label => $items)
                            <div class="cm-dropdown-group">
                                @if ($grouped)<span class="cm-mega-label">{{ $label }}</span>@endif
                                @foreach ($items as $item)
                                    {!! $menuItem($item) !!}
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Phone, Login and Get Started inside the mobile menu (the bar hides them on small screens) --}}
            <div class="cm-nav-mobile-actions">
                <a href="tel:+919461043473" class="cm-nav-mobile-phone">
                    <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
                    <span><strong>+91 94610 43473</strong><small>10:00 AM – 5:00 PM</small></span>
                </a>
                <div class="cm-nav-mobile-buttons">
                    <a href="{{ config('cloudmate.client_area_url') }}clientarea.php" class="cm-login">LOGIN</a>
                    <a href="{{ route('compare-plans') }}" class="cm-get-started">Get Started</a>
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
