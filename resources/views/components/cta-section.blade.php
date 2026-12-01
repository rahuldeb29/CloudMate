{{-- resources/views/components/cta-section.blade.php
     Include with: @include('components.cta-section') --}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/cta-section.css') }}">
@endPushOnce

@php
    $benefits = ['24/7 Human Support', 'INR Billing', 'Scalable Hosting'];
@endphp

<!-- CLOUDMATE FINAL CTA -->
<section class="cm-final-cta" aria-labelledby="cm-final-cta-title">

    <div class="cm-final-cta-container">

        <!-- LEFT: ILLUSTRATION -->
        <div class="cm-final-cta-visual">
            <img src="{{ asset('assets/images/cta-wordpress-woo.webp') }}"
                 alt="Illustration of website hosting, cloud infrastructure and security"
                 width="610" height="410" loading="lazy" decoding="async">
        </div>

        <!-- RIGHT: CONTENT -->
        <div class="cm-final-cta-content">

            <span class="cm-final-cta-label">
                <i class="fa-solid fa-cloud" aria-hidden="true"></i>
                READY TO GET STARTED?
            </span>

            <h2 id="cm-final-cta-title">
                Start Your Online Journey
                Today with <span>CloudMate!</span>
            </h2>

            <p>
                Launch your website with enterprise-grade
                infrastructure, high performance, and real
                human support when you need it.
            </p>

            <!-- BUTTONS -->
            <div class="cm-final-cta-buttons">

                <a href="#pricing" class="cm-final-cta-primary">
                    Explore Hosting Plans
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>

                <a href="{{ route('contact') }}" class="cm-final-cta-secondary">
                    <i class="fa-solid fa-headset" aria-hidden="true"></i>
                    Talk to an Expert
                </a>

            </div>

            <!-- BENEFITS -->
            <div class="cm-final-cta-benefits">
                @foreach ($benefits as $benefit)
                    <div class="cm-cta-benefit">
                        <i class="fa-solid fa-check" aria-hidden="true"></i>
                        <span>{{ $benefit }}</span>
                    </div>
                @endforeach
            </div>

        </div>

    </div>

</section>