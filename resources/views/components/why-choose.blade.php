{{-- resources/views/components/why-choose.blade.php
Include with: @include('components.why-choose') --}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/why-choose.css') }}">
@endPushOnce

@pushOnce('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" defer></script>
    <script src="{{ \App\Support\Asset::url('assets/js/graph.js') }}" defer></script>
@endPushOnce

@php
    $reliability = [
        'Backed by 99.95% uptime',
        'Real-time 24/7 monitoring',
        'High availability infrastructure',
    ];

    $support = [
        '24/7 expert assistance',
        'Friendly, helpful support',
        'Setup, migration, and more',
    ];

    $network = [
        'DDoS protection (eligible plans)',
        'SSL on supported plans',
    ];
@endphp

<section class="why-cloudmate" aria-labelledby="why-cloudmate-heading">
    <div class="why-container">

        <!-- SECTION HEADER -->
        <header class="why-header">
            <span class="why-tag">
                <i class="fa-solid fa-cloud"></i>
                WHY CLOUDMATE?
            </span>

            <h2 id="why-cloudmate-heading">
                More than hosting. Built for <span>reliability.</span>
            </h2>

            <p>
                Enterprise-grade infrastructure, high performance and real human
                support — everything your website needs to stay online and
                perform at its best.
            </p>
        </header>

        <!-- THREE-COLUMN LAYOUT -->
        <div class="why-main-grid">

            <!-- LEFT COLUMN -->
            <div class="why-side-column">

                <!-- MAXIMUM RELIABILITY -->
                <article class="why-feature-card reliability cm-scene-card">
                    @include('components.card-scene', ['scene' => 'pulse'])
                    <div class="why-card-heading">
                        <span class="why-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <h3>Maximum Reliability</h3>
                    </div>

                    <ul class="why-check-list">
                        @foreach ($reliability as $item)
                            <li><i class="fa-solid fa-check"></i> {{ $item }}</li>
                        @endforeach
                    </ul>

                    <div class="why-reliability-footer">
                        <span>Included on eligible plans</span>
                    </div>
                </article>

                <!-- POWERFUL HARDWARE -->
                <article class="why-feature-card hardware cm-scene-card">
                    @include('components.card-scene', ['scene' => 'chip'])
                    <div class="why-card-heading">
                        <span class="why-icon"><i class="fa-solid fa-microchip"></i></span>
                        <h3>Powerful Hardware</h3>
                    </div>

                    <p>High-grade, fault-tolerant servers with NVMe SSD storage and optimized resources.</p>

                    <a href="{{ route('dedicated-server') }}" class="why-price-btn hardware-price">
                        <span>Starting from ₹6,500/month</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            </div>

            <!-- CENTER: HUMAN SUPPORT -->
            <article class="why-support-card cm-scene-card">
                @include('components.card-scene', ['scene' => 'support', 'place' => 'top'])
                <div class="why-support-content">
                    <span class="why-icon support-icon"><i class="fa-solid fa-headset"></i></span>

                    <h3>Real Human Support</h3>

                    <p>Get expert help 24/7 from a friendly and experienced support team.</p>

                    <ul class="why-check-list">
                        @foreach ($support as $item)
                            <li><i class="fa-solid fa-check"></i> {{ $item }}</li>
                        @endforeach
                    </ul>

                    <a href="{{ route('contact') }}" class="why-support-btn">
                        Talk to our support team
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="why-support-visual" aria-hidden="true">
                    <div class="why-support-circle"></div>
                    <img src="{{ asset('assets/images/support-agent.webp') }}" alt="" loading="lazy" width="440"
                        height="520">
                </div>
            </article>

            <!-- RIGHT COLUMN -->
            <div class="why-side-column">

                <!-- NETWORK SECURITY -->
                <article class="why-feature-card network cm-scene-card">
                    @include('components.card-scene', ['scene' => 'network'])
                    <div class="why-card-heading">
                        <span class="why-icon"><i class="fa-solid fa-network-wired"></i></span>
                        <h3>Network Security</h3>
                    </div>

                    <p>Keep your business protected with enterprise-grade security and network monitoring.</p>

                    <ul class="why-check-list">
                        @foreach ($network as $item)
                            <li><i class="fa-solid fa-check"></i> {{ $item }}</li>
                        @endforeach
                    </ul>

                    <i class="fa-solid fa-shield-halved why-security-art" aria-hidden="true"></i>
                </article>

                <!-- BUILT TO SCALE -->
                <article class="why-feature-card scalability cm-scene-card">
                    @include('components.card-scene', ['scene' => 'scale'])
                    <div class="why-card-heading">
                        <span class="why-icon"><i class="fa-solid fa-chart-simple"></i></span>
                        <h3>Built to Scale</h3>
                    </div>

                    <p>Start small and upgrade CPU, RAM or storage as your requirements grow.</p>

                    <a href="{{ route('vps-hosting') }}" class="why-price-btn scale-price">
                        <span>Starting from ₹450/month</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </article>
            </div>

        </div>
    </div>
</section>