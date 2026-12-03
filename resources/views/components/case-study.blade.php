{{-- resources/views/components/case-study.blade.php
     Include with: @include('components.case-study') --}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/case-study.css') }}">
@endPushOnce

@php
    $wpMenu = [
        ['fa-solid fa-house',             'Dashboard'],
        ['fa-solid fa-arrows-rotate',     'Updates'],
        ['fa-solid fa-globe',             'Sites'],
        ['fa-solid fa-users',             'Users'],
        ['fa-solid fa-screwdriver-wrench','Tools'],
        ['fa-solid fa-gear',              'Settings'],
    ];

    $wpStats = [
        ['Sites',   '24',              'Active'],
        ['Uptime',  '99.9%',           'Excellent'],
        ['Updates', 'All Up to date',  'Great'],
    ];

    $chartLabels = ['100%', '75%', '50%', '25%', '0%'];
    $chartDates  = ['May 12', 'May 13', 'May 14', 'May 15', 'May 16', 'May 17', 'May 18'];
@endphp

<!-- CASE STUDIES -->
<section class="case-studies">

    <div class="case-container">

        <!-- HEADER -->
        <div class="case-header">
            <span class="case-tag">CASE STUDIES</span>

            <h2>Real stories. Real results.</h2>

            <p>
                Explore how businesses and developers achieve more with
                CloudMate's hosting and cloud solutions.
            </p>
        </div>

        <!-- FEATURED CASE STUDY -->
        <article class="case-featured cm-scene-card">
            @include('components.card-scene', ['scene' => 'publish', 'place' => 'top'])

            <div class="case-featured-content">

                <span class="case-category">WORDPRESS HOSTING</span>

                <h3>
                    How Managed WordPress Hosting
                    Reduces Your Ops Workload and
                    Boosts Productivity
                </h3>

                <p>
                    Discover how managed WordPress hosting simplifies
                    maintenance, security, updates and performance —
                    so you can focus on growing your business.
                </p>

                <a href="https://www.cloudmate.in/blog/managed-wordpress-hosting/" target="_blank" rel="noopener" class="case-btn">
                    READ CASE STUDY
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>

            </div>

            <!-- Dashboard visual -->
            <div class="case-featured-visual">

                <div class="wp-dashboard">

                    <div class="wp-sidebar">

                        <div class="wp-logo">
                            <i class="fa-brands fa-wordpress"></i>
                            <span>WordPress</span>
                        </div>

                        @foreach ($wpMenu as [$icon, $label])
                            <div class="wp-menu {{ $loop->first ? 'active' : '' }}">
                                <i class="{{ $icon }}"></i>
                                {{ $label }}
                            </div>
                        @endforeach

                    </div>

                    <div class="wp-main">

                        <div class="wp-dashboard-header">
                            <strong>WordPress Overview</strong>

                            <div class="wp-window-controls">
                                <span></span>
                                <span></span>
                            </div>
                        </div>

                        <div class="wp-stats">
                            @foreach ($wpStats as [$label, $value, $note])
                                <div class="wp-stat">
                                    <span>{{ $label }}</span>
                                    <strong>{{ $value }}</strong>
                                    <small>{{ $note }}</small>
                                </div>
                            @endforeach
                        </div>

                        <div class="wp-chart">

                            <div class="chart-header">
                                <strong>Performance</strong>
                                <span><i></i> Good</span>
                            </div>

                            <div class="chart-area">

                                <div class="chart-grid">
                                    @foreach ($chartLabels as $label)
                                        <span>{{ $label }}</span>
                                    @endforeach
                                </div>

                                <svg viewBox="0 0 500 150" preserveAspectRatio="none">
                                    <path d="M0,110
                                             C35,95 55,100 80,85
                                             C110,68 125,82 150,78
                                             C180,74 195,45 225,40
                                             C255,35 270,55 295,72
                                             C325,90 350,60 375,55
                                             C400,50 420,75 445,62
                                             C465,50 480,60 500,42" />
                                </svg>

                            </div>

                            <div class="chart-dates">
                                @foreach ($chartDates as $date)
                                    <span>{{ $date }}</span>
                                @endforeach
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </article>

        <!-- SMALL CASE STUDIES -->
        <div class="case-grid">

            <!-- CARD 1 -->
            <article class="case-card case-green cm-scene-card">
                @include('components.card-scene', ['scene' => 'publish', 'place' => 'top'])

                <span class="case-category">HOSTING GUIDE</span>

                <h3>
                    CloudMate Guide:
                    <br>
                    Shared Hosting vs
                    <br>
                    VPS Hosting
                </h3>

                <p>
                    Compare shared hosting and VPS hosting
                    features, performance, security and
                    scalability to choose the right fit
                    for your website.
                </p>

                <a href="https://www.cloudmate.in/blog/cloudmate-guide-shared-hosting-vs-vps-hosting/" target="_blank" rel="noopener" class="case-link">
                    READ CASE STUDY
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>

                <div class="hosting-comparison">

                    <div class="hosting-stack shared">
                        <span>SHARED</span>
                        <small>HOSTING</small>
                        <div class="stack-lines"><i></i><i></i><i></i><i></i></div>
                    </div>

                    <div class="vs-circle">VS</div>

                    <div class="hosting-stack vps">
                        <span>VPS</span>
                        <small>HOSTING</small>
                        <div class="stack-lines"><i></i><i></i><i></i><i></i></div>
                    </div>

                </div>

            </article>

            <!-- CARD 2 -->
            <article class="case-card case-purple cm-scene-card">
                @include('components.card-scene', ['scene' => 'cloud', 'place' => 'top'])

                <span class="case-category">CLOUD &amp; BUSINESS</span>

                <h3>
                    How to Optimize Your
                    <br>
                    Cloud Architecture for
                    <br>
                    Business Growth
                </h3>

                <p>
                    Learn how smarter cloud architecture
                    can improve scalability, reliability
                    and cost efficiency as your business
                    grows.
                </p>

                <a href="https://www.cloudmate.in/blog/optimize-cloud-architecture/" target="_blank" rel="noopener" class="case-link">
                    READ CASE STUDY
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>

                <div class="cloud-visual">

                    <div class="cloud-icon"><i class="fa-solid fa-cloud"></i></div>

                    <div class="cloud-layers">
                        <span><i class="fa-solid fa-server"></i></span>
                        <span><i class="fa-solid fa-database"></i></span>
                        <span><i class="fa-solid fa-cube"></i></span>
                    </div>

                </div>

            </article>

            <!-- CARD 3 -->
            <article class="case-card case-yellow cm-scene-card">
                @include('components.card-scene', ['scene' => 'shield', 'place' => 'top'])

                <span class="case-category">CLOUD SECURITY</span>

                <h3>
                    Cloud Security
                    <br>
                    Challenges and
                    <br>
                    Their Solutions
                </h3>

                <p>
                    Explore the key security challenges
                    businesses face in cloud environments
                    and the strategies that help keep
                    infrastructure safe.
                </p>

                <a href="https://www.cloudmate.in/blog/cloud-security-challenges-and-solutions/" target="_blank" rel="noopener" class="case-link">
                    READ CASE STUDY
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>

                <div class="security-visual-case">

                    <div class="security-shield">
                        <i class="fa-solid fa-shield-halved"></i>

                        <div class="shield-lock"><i class="fa-solid fa-lock"></i></div>
                    </div>

                    <div class="security-status">
                        <i class="fa-solid fa-circle-check"></i>
                        Protected
                    </div>

                </div>

            </article>

        </div>

        <!-- VIEW ALL -->
        <div class="case-all">
            <a href="https://www.cloudmate.in/blog/" target="_blank" rel="noopener" class="case-all-btn">
                EXPLORE ALL INSIGHTS
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

    </div>

</section>