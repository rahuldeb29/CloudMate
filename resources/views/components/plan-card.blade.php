{{--
| PLAN CARD: the one pricing card for every page (styles: public/assets/css/plan-card.css).
| Put cards in <div class="cm-plan-grid" style="--plan-cols: N"> (N = cards per row on wide screens).
|
| @include('components.plan-card', [...])
|
| Content
|   name          Plan name.
|   description   One or two lines under the name.
|   locations     Server locations shown as flags under the description:
|                 [['india', 'India'], ...] = [file in public/assets/images/flags, name].
|   icon          Font Awesome class ("fa-solid fa-server"), or
|   iconHtml      raw SVG markup instead (VPS page). Neither: no icon.
|   ribbon        Text in the coloured band on top (optional). Cards without one keep an
|                 empty band so a row of cards lines up.
|   popular       Highlights the card (defaults to true when there is a ribbon).
|   tone          null (page accent) | teal | purple | green. tier() below picks one by position.
|   scene         Card scene name (components/card-scene), false for none.
|                 Default: \App\Support\CardScene::plan($icon, $name).
|
| Price
|   price         Price as first shown: "₹499" or, with currency, "1,319".
|   currency      Optional symbol drawn small before the price ("₹").
|   period        "/month" (default). periodTexts: ['/month', '/year'] to switch it with the toggle.
|   billing       Text of the billing pill ("Billed Monthly"). billingMode "label" keeps it to
|                 "Billed Monthly / Yearly"; billingYearly true starts it in the yearly colour.
|   saving        true: add the "Save X%" pill pricing.js fills on yearly billing.
|   tag           A fixed pill instead of / beside the billing pill ("DV · Domain validated").
|
| Price toggle (pricing.js, inside a [data-pricing] wrapper)
|   key, monthly, yearly, yearlyTotal, monthlyUrl, yearlyUrl
|
| Button
|   url, cta ("Order Now"), ctaLabel (aria-label), selectPlan (true: data-select-plan event)
|   inStock       false: the card is shown greyed out with an "Out of stock" pill, and the
|                 button is replaced by a disabled "Currently unavailable" (no link).
|
| Features
|   groups        ['Top Features' => [...], 'Hosting Essentials' => [...]], or
|   features      a flat list (no group heading). Heading null: no heading.
|   Each feature: "text", [text, tooltip] or ['label' => text, 'info' => tooltip].
|
| Older SSL-style calls still work: 'accent' (default|wildcard|business|extended) maps to tone.
--}}

@pushOnce('styles', 'plan-card-css')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/plan-card.css') }}">
@endPushOnce

@php
    $ribbon = trim((string) ($ribbon ?? ''));
    $popular = $popular ?? ($ribbon !== '');
    $tone = $tone ?? (['wildcard' => 'teal', 'business' => 'purple', 'extended' => 'green'][$accent ?? ''] ?? null);

    $icon = $icon ?? null;
    $iconHtml = $iconHtml ?? null;
    $scene = $scene ?? \App\Support\CardScene::plan($icon, $name);

    $price = $price ?? null;
    $period = $period ?? '/month';
    $periodTexts = $periodTexts ?? null;
    $billing = $billing ?? null;
    $billingMode = $billingMode ?? null;

    $monthly = $monthly ?? null;
    $hasToggle = $monthly !== null;
    $url = $url ?? $monthlyUrl ?? '#';
    $checkout = $checkout ?? $hasToggle;

    $groups = $groups ?? [null => $features ?? []];

    // "text" | [text, tooltip] | ['label' => text, 'info' => tooltip]  ->  [text, tooltip]
    $feature = function ($item): array {
        if (is_array($item)) {
            return array_key_exists('label', $item)
                ? [$item['label'], $item['info'] ?? null]
                : [$item[0] ?? '', $item[1] ?? null];
        }

        return [(string) $item, null];
    };
@endphp

@php $inStock = $inStock ?? true; @endphp
<article @class(['cm-plan-card', 'cm-scene-card', 'is-popular' => $popular && $inStock, 'is-sold-out' => ! $inStock, $class ?? null])
    @if ($tone) data-tone="{{ $tone }}" @endif
    @if (isset($key)) data-plan-card="{{ $key }}" @endif
    @if ($hasToggle)
        data-monthly="{{ $monthly }}" data-yearly="{{ $yearly }}"
        @isset($yearlyTotal) data-yearly-total="{{ $yearlyTotal }}" @endisset
        @isset($monthlyUrl) data-monthly-url="{{ $monthlyUrl }}" @endisset
        @isset($yearlyUrl) data-yearly-url="{{ $yearlyUrl }}" @endisset
    @endif>

    @if ($scene)
        @include('components.card-scene', ['scene' => $scene, 'place' => 'top'])
    @endif

    <div @class(['cm-plan-ribbon', 'is-empty' => $ribbon === ''])>{{ $ribbon }}</div>

    <div class="cm-plan-body">
        <div class="cm-plan-title">
            @if ($iconHtml)
                <span class="cm-plan-icon" aria-hidden="true">{!! $iconHtml !!}</span>
            @elseif ($icon)
                <span class="cm-plan-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
            @endif
            <h3 class="cm-plan-name">{{ $name }}</h3>
        </div>

        @if (! empty($description))
            <p class="cm-plan-description">{{ $description }}</p>
        @endif

        @if (! empty($locations))
            <ul class="cm-plan-locations" aria-label="Server locations">
                @foreach ($locations as [$flag, $place])
                    <li>
                        <img src="{{ asset('assets/images/flags/' . $flag . '.svg') }}" alt="" width="18" height="18"
                            loading="lazy" decoding="async">
                        <span>{{ $place }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="cm-plan-price">
            @if ($price === null || $price === '')
                <span class="cm-plan-amount is-text">{{ $priceText ?? 'Custom' }}</span>
            @else
                <span class="cm-plan-amount">@if (! empty($currency))<span class="cm-plan-currency">{{ $currency }}</span>@endif<span data-plan-price>{{ $price }}</span></span>
                @if ($periodTexts)
                    <span class="cm-plan-period" data-plan-period data-text-monthly="{{ $periodTexts[0] }}"
                        data-text-yearly="{{ $periodTexts[1] }}">{{ $periodTexts[0] }}</span>
                @elseif ($period)
                    <span class="cm-plan-period">{{ $period }}</span>
                @endif
            @endif
        </div>

        @if ($billing || ! empty($tag) || ! empty($saving) || ! $inStock)
            <div class="cm-plan-meta">
                @unless ($inStock)
                    <span class="cm-plan-pill is-sold-out">Out of stock</span>
                @endunless
                @if ($billing)
                    <span @class(['cm-plan-pill', 'is-yearly' => ! empty($billingYearly)])
                        data-plan-billing{{ $billingMode === 'label' ? '=label' : '' }}>{{ $billing }}</span>
                @endif
                @if (! empty($saving))
                    <span class="cm-plan-pill is-saving" data-plan-saving hidden></span>
                @endif
                @if (! empty($tag))
                    <span class="cm-plan-pill">{{ $tag }}</span>
                @endif
            </div>
        @endif

        @if (! $inStock)
            <span class="cm-plan-cta is-disabled" aria-disabled="true">Currently unavailable</span>
        @else
        <a href="{{ $url }}" class="cm-plan-cta"
            @if ($checkout) data-plan-checkout @endif
            @if (! empty($selectPlan) && isset($key)) data-select-plan="{{ $key }}" @endif
            @if (! empty($ctaLabel)) aria-label="{{ $ctaLabel }}" @endif>
            {{ $cta ?? 'Order Now' }}
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg>
        </a>
        @endif

        @if (collect($groups)->flatten()->isNotEmpty())
            <div class="cm-plan-divider"></div>

            @foreach ($groups as $heading => $items)
                <div class="cm-plan-group">
                    @if (is_string($heading) && $heading !== '')
                        <h4 class="cm-plan-group-title">{{ $heading }}</h4>
                    @endif
                    <ul class="cm-plan-features">
                        @foreach ($items as $item)
                            @php [$label, $tooltip] = $feature($item); @endphp
                            <li @if ($tooltip) data-tooltip="{{ $tooltip }}" @endif>
                                <span class="cm-plan-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="3.2" stroke-linecap="round"
                                        stroke-linejoin="round"><path d="m5 12 4 4L19 6" /></svg></span>
                                <span>{{ $label }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endif
    </div>
</article>
