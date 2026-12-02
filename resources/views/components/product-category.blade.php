{{-- resources/views/components/product-category.blade.php
     Include with: @include('components.product-category') --}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/product-category.css') }}">
@endPushOnce

@php
    $assurances = [
        ['99.9%', 'Uptime'],
        ['24/7',  'Expert Support'],
        ['Free',  'SSL Included'],
        ['Daily', 'Backups'],
    ];

    // size: large = view-btn + external-link icon, small = product-link + arrow icon
    $products = [
        [
            'key' => 'hosting', 'size' => 'large', 'class' => 'product-hosting',
            'icon' => 'fa-solid fa-cloud', 'title' => 'Web Hosting',
            'text' => 'Fast, secure and reliable hosting for websites of all sizes.',
            'features' => ['SSD Storage', 'Free SSL Certificate', 'Daily Backups', '99.9% Uptime'],
            'cta' => 'VIEW HOSTING PLANS', 'href' => route('shared-hosting'),
        ],
        [
            'key' => 'wordpress', 'size' => 'large', 'class' => 'product-wordpress',
            'icon' => 'fa-brands fa-wordpress', 'title' => 'WordPress Hosting',
            'text' => 'Optimized and managed WordPress hosting for peak performance.',
            'features' => ['1-Click WordPress Install', 'Automatic Updates', 'WP-CLI & Staging', 'Expert Support'],
            'cta' => 'EXPLORE WORDPRESS HOSTING', 'href' => route('wordpress-hosting'),
        ],
        [
            'key' => 'vps', 'size' => 'small', 'class' => 'product-vps',
            'icon' => 'fa-solid fa-server', 'title' => 'VPS & Servers',
            'text' => 'Scalable VPS and dedicated servers with full root access.',
            'features' => ['SSD NVMe Storage', 'Full Root Access', 'Scalable Resources', '24/7 Monitoring'],
            'cta' => 'EXPLORE SERVERS', 'href' => route('vps-hosting'),
        ],
        [
            'key' => 'domains', 'size' => 'small', 'class' => 'product-domains',
            'icon' => 'fa-solid fa-globe', 'title' => 'Domains',
            'text' => 'Find, register and manage the perfect domain for your brand.',
            'features' => ['Wide Domain Range', 'Domain Privacy', 'Easy Management', 'WHOIS Protection'],
            'cta' => 'SEARCH DOMAINS', 'href' => route('domains'),
        ],
        [
            'key' => 'email', 'size' => 'small', 'class' => 'product-email',
            'icon' => 'fa-solid fa-envelope', 'title' => 'Email Marketing',
            'text' => 'Reach your audience and grow your business with ease.',
            'features' => ['Email Campaigns', 'Automation Tools', 'Templates', 'Detailed Analytics'],
            'cta' => 'TALK TO US', 'href' => route('contact'),
        ],
        [
            'key' => 'security', 'size' => 'small', 'class' => 'product-security',
            'icon' => 'fa-solid fa-shield-halved', 'title' => 'SSL & Security',
            'text' => 'Secure your website and build trust with your visitors.',
            'features' => ['Free SSL Certificates', 'DDoS Protection', 'Malware Scanning', 'Firewall Protection'],
            'cta' => 'VIEW SSL CERTIFICATES', 'href' => route('ssl-certificates'),
        ],
    ];

    $domainExtensions = ['.com', '.in', '.net', '.org', '.co'];
@endphp

<section class="products-section" id="products">

    <div class="products-container">

        <!-- HEADER -->
        <div class="products-header">

            <span class="products-tag">PRODUCTS &amp; SERVICES</span>

            <h2>
                Everything you need to
                <br>
                build, host &amp; grow online.
            </h2>

            <p>
                Powerful hosting, reliable infrastructure and essential
                tools to bring your ideas to life.
            </p>

        </div>

        <div class="products-trust">
            @foreach ($assurances as [$value, $label])
                <div class="assurance">
                    <strong>{{ $value }}</strong>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>

        <!-- PRODUCT GRID -->
        <div class="products-grid">

            @foreach ($products as $p)
                <article class="product-card product-card-{{ $p['size'] }} {{ $p['class'] }} cm-scene-card">
                    @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($p['icon'], $p['title'], 'cloud'), 'place' => 'top'])

                    <div class="product-content">

                        <div class="product-icon"><i class="{{ $p['icon'] }}"></i></div>

                        <h3>{{ $p['title'] }}</h3>

                        <p>{{ $p['text'] }}</p>

                        <ul class="product-features">
                            @foreach ($p['features'] as $feature)
                                <li>
                                    <i class="fa-regular fa-circle-check"></i>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        @if ($p['size'] === 'large')
                            <a href="{{ $p['href'] }}" class="view-btn">
                                {{ $p['cta'] }}
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>
                        @else
                            <a href="{{ $p['href'] }}" class="product-link">
                                {{ $p['cta'] }}
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @endif

                    </div>

                    {{-- Card illustration --}}
                    @switch($p['key'])

                        @case('hosting')
                            <div class="hosting-dashboard">

                                <div class="dashboard-top">
                                    <div class="dashboard-logo"><i class="fa-solid fa-cloud"></i></div>
                                    <strong>CloudMate</strong>
                                    <div class="dashboard-dots"><span></span><span></span><span></span></div>
                                </div>

                                <div class="dashboard-title">Dashboard</div>

                                <div class="dashboard-main">
                                    <div class="uptime-box">
                                        <span>Uptime</span>
                                        <strong>99.95%</strong>
                                        <small>Excellent</small>
                                    </div>

                                    <div class="dashboard-chart">
                                        <div class="chart-line"></div>
                                        <div class="chart-bars">
                                            <span></span><span></span><span></span>
                                            <span></span><span></span><span></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="dashboard-stats">
                                    <div><strong>12</strong><span>Sites</span></div>
                                    <div><strong>8</strong><span>Databases</span></div>
                                    <div><strong>24</strong><span>Backups</span></div>
                                </div>

                            </div>
                            @break

                        @case('wordpress')
                            <div class="wordpress-dashboard">

                                <div class="wordpress-sidebar">
                                    <div class="wp-logo">W</div>
                                    <span></span><span></span><span></span><span></span>
                                </div>

                                <div class="wordpress-content">

                                    <div class="wp-header">
                                        <strong>WordPress</strong>
                                        <div class="wp-lines"><span></span><span></span></div>
                                    </div>

                                    <div class="performance-card">
                                        <div class="performance-circle">
                                            <strong>90</strong>
                                            <small>/100</small>
                                        </div>

                                        <span>Performance Score</span>

                                        <strong class="performance-good">Excellent</strong>
                                    </div>

                                </div>

                            </div>
                            @break

                        @case('vps')
                            <div class="server-illustration">
                                <div class="server-stack">
                                    <div><i class="fa-solid fa-server"></i></div>
                                    <div><i class="fa-solid fa-server"></i></div>
                                    <div><i class="fa-solid fa-server"></i></div>
                                </div>
                            </div>
                            @break

                        @case('domains')
                            <div class="domain-illustration">
                                <div class="globe"><i class="fa-solid fa-globe"></i></div>

                                <div class="domain-search">
                                    <span>yourbrand.in</span>
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </div>

                                <div class="domain-available">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Available
                                </div>
                            </div>
                            @break

                        @case('email')
                            <div class="email-illustration">
                                <div class="email-envelope">
                                    <div class="email-paper">
                                        <div class="email-line"></div>
                                        <div class="email-line"></div>
                                        <div class="email-line short"></div>
                                    </div>
                                    <div class="email-flap"></div>
                                </div>
                            </div>
                            @break

                        @case('security')
                            <div class="security-illustration">
                                <div class="security-shield"><i class="fa-solid fa-lock"></i></div>
                                <div class="security-check"><i class="fa-solid fa-check"></i></div>
                            </div>
                            @break

                    @endswitch

                </article>
            @endforeach

        </div>

        <!-- DOMAIN FINDER -->
        <section class="cm-domain-finder">

            <div class="cm-domain-content">

                <span class="cm-domain-badge">FIND YOUR DOMAIN</span>

                <h2>
                    Your next great idea needs a
                    <span>great domain.</span>
                </h2>

                <p>
                    Search for your perfect domain name and start building your
                    online presence today.
                </p>

                <!-- SEARCH BAR BELOW TEXT (same domain checker as the hero) -->
                <form class="cm-domain-search" id="cmProductsDomainForm"
                      action="{{ rtrim(config('cloudmate.client_area_url'), '/') }}/domainchecker.php"
                      method="get">

                    <div class="cm-domain-input">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        <input type="text" id="cm-products-domain" name="domain" aria-label="Enter your domain name"
                               placeholder="Enter your domain name"
                               autocomplete="off" spellcheck="false" autocapitalize="none" required>
                    </div>

                    <div class="cm-domain-extension">
                        <select aria-label="Domain extension">
                            @foreach ($domainExtensions as $ext)
                                <option>{{ $ext }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="cm-domain-search-btn">
                        Search Domain
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>

                </form>

                <script>
                    // Add the chosen extension when the visitor typed only a name ("mybrand" -> "mybrand.in").
                    document.getElementById('cmProductsDomainForm').addEventListener('submit', function () {
                        var input = this.querySelector('input[name="domain"]');
                        var name = input.value.trim().replace(/^https?:\/\//i, '').replace(/^www\./i, '');
                        if (name && name.indexOf('.') === -1) {
                            name += this.querySelector('select').value;
                        }
                        input.value = name;
                    });
                </script>

            </div>

            <!-- Decorative circles -->
            <div class="cm-domain-circle circle-one"></div>
            <div class="cm-domain-circle circle-two"></div>

        </section>

    </div>

</section>