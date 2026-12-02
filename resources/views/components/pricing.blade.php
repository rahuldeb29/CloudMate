{{-- resources/views/components/pricing.blade.php
     Include with: @include('components.pricing') --}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/pricing.css') }}">
@endPushOnce

@pushOnce('scripts', 'pricing-js')
    {{-- Shared price toggle for every page (reads the data-* hooks below). --}}
    <script src="{{ \App\Support\Asset::url('assets/js/pricing.js') }}" defer></script>
@endPushOnce

@php
    // Features shared by every plan's "Website Builder" group use the same labels
    // but plan-specific tooltips, so each plan carries its own tooltip text.
    $plans = config('cloudmate.plans.home');
@endphp

<section class="pricing-section" id="pricing" aria-labelledby="pricing-title" data-pricing data-format="number">

    <div class="pricing-container">

        <!-- SECTION HEADER -->
        <header class="pricing-header">

            <span class="pricing-tag">Simple &amp; Transparent Pricing</span>

            <h2 id="pricing-title">
                Hosting that grows<br>
                with your <span class="pricing-highlight">business.</span>
            </h2>

            <p>Choose the CloudMate plan that fits your website, business, or growing online presence.</p>

        </header>

        <!-- BILLING SWITCH -->
        <div class="pricing-billing-switch" role="group" aria-label="Select billing period">

            <button type="button" class="billing-option is-active" data-billing-option="monthly" aria-pressed="true">
                Monthly
            </button>

            <button type="button" class="billing-option" data-billing-option="yearly" aria-pressed="false">
                Yearly
            </button>

            <span class="billing-saving" id="billingSaving" data-billing-text
                data-text-monthly="Save with yearly billing" data-text-yearly="Annual billing selected">Save with yearly billing</span>

        </div>

        <!-- PRICING CARDS -->
        <div class="pricing-grid">

            @foreach ($plans as $plan)
                <article class="pricing-card {{ $plan['popular'] ? 'pricing-card-popular' : '' }} cm-scene-card"
                    data-plan-card="{{ $plan['key'] }}"
                    @if ($plan['price'])
                        data-monthly="{{ str_replace(',', '', $plan['price']) }}"
                        data-yearly="{{ $plan['yearly_price'] }}" data-yearly-total="{{ $plan['yearly_price'] }}"
                    @endif>
                    @include('components.card-scene', ['scene' => 'server', 'place' => 'top'])

                    @if ($plan['popular'])
                        <div class="popular-label cm-shine-btn">MOST POPULAR</div>
                    @endif

                    <div class="pricing-card-header">
                        <h3>{{ $plan['name'] }}</h3>
                        <p>{{ $plan['tagline'] }}</p>
                    </div>

                    @if ($plan['price'])
                        <div class="pricing-price" aria-live="polite" aria-atomic="true">
                            <span class="currency">₹</span>
                            <span class="amount" data-plan-price>{{ $plan['price'] }}</span>
                            <span class="price-period" data-plan-period data-text-monthly="/month"
                                data-text-yearly="/year">/month</span>
                        </div>

                        <div class="billing-details">
                            <span class="billing" data-plan-billing="label">Billed Monthly</span>
                            <span class="saving-badge" data-plan-saving hidden></span>
                        </div>

                        <div class="renewal" data-plan-renewal hidden></div>
                    @else
                        <div class="pricing-price custom-price">
                            <span class="amount">Custom</span>
                        </div>

                        <div class="billing-details">
                            <span class="billing" data-plan-billing="label">Billed Monthly</span>
                        </div>
                    @endif

                    <a href="{{ config('cloudmate.home_checkout_urls.' . $plan['key']) ?? route('contact') }}" class="pricing-button {{ $plan['popular'] ? 'cm-shine-btn' : '' }}"
                        data-select-plan="{{ $plan['key'] }}">
                        {{ $plan['button'] }}
                    </a>

                    <div class="pricing-divider"></div>

                    @foreach ($plan['groups'] as $heading => $features)
                        <div class="feature-group">
                            <h4>{{ $heading }}</h4>

                            <ul>
                                @foreach ($features as [$label, $tooltip])
                                    <li data-tooltip="{{ $tooltip }}">{{ $label }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                </article>
            @endforeach

        </div>
        <!-- END PRICING GRID -->

    </div>
</section>