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
                data-text-monthly="Save with yearly billing" data-text-yearly="Annual billing selected">Save with yearly
                billing</span>

        </div>

        <!-- PRICING CARDS -->
        <div class="cm-plan-grid" style="--plan-cols: {{ min(count($plans), 4) }}">
            @foreach ($plans as $plan)
                @include('components.plan-card', [
                    'key' => $plan['key'],
                    'name' => $plan['name'],
                    'description' => $plan['tagline'],
                    'ribbon' => $plan['popular'] ? 'Most Popular' : '',
                    'popular' => $plan['popular'],
                    'scene' => 'server',
                    'currency' => '₹',
                    'price' => $plan['price'],
                    'periodTexts' => ['/month', '/year'],
                    'billing' => 'Billed Monthly',
                    'billingMode' => 'label',
                    'saving' => (bool) $plan['price'],
                    'monthly' => $plan['price'] ? str_replace(',', '', $plan['price']) : null,
                    'yearly' => $plan['yearly_price'] ?? null,
                    'yearlyTotal' => $plan['yearly_price'] ?? null,
                    'url' => config('cloudmate.home_checkout_urls.' . $plan['key']) ?? route('contact'),
                    'checkout' => false,
                    'selectPlan' => true,
                    'cta' => $plan['button'],
                    'groups' => $plan['groups'],
                ])
            @endforeach
        </div>
        <!-- END PRICING GRID -->

    </div>
</section>