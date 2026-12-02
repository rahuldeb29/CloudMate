{{--
| Starting price for a hero (theme.css, "PRICE" hero layout): a small label, the price
| with the rupee sign and paise set smaller, a note, and an optional button beside it.
| @include('components.hero-price', [
|     'amount' => '₹70.80', 'period' => '/month', 'note' => 'Prices include 18% GST',
|     'cta' => ['Explore plans', '#plans', 'cmsh-btn cmsh-btn-primary'],   (optional: label, link, button classes)
| ])
--}}
@php
    // "₹1,070.80" -> currency "₹", whole "1,070", fraction ".80"
    preg_match('/^(\D*)([\d,]+)(\.\d+)?$/u', trim($amount), $m);
    [$currency, $whole, $fraction] = [$m[1] ?? '', $m[2] ?? $amount, $m[3] ?? ''];
@endphp
<div class="cm-hero-price">
    <div class="cm-hero-price-figure">
        <span class="cm-hero-price-label">Plans start at</span>
        <strong class="cm-hero-price-amount">
            @if ($currency)<span class="cm-hero-price-cur">{{ $currency }}</span>@endif{{ $whole }}@if ($fraction)<span class="cm-hero-price-frac">{{ $fraction }}</span>@endif<span class="cm-hero-price-per">{{ $period ?? '/month' }}</span>
        </strong>
        @isset($note)
            <small class="cm-hero-price-note"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ $note }}</small>
        @endisset
    </div>
    @isset($cta)
        <a href="{{ $cta[1] }}" class="cm-hero-price-cta {{ $cta[2] ?? '' }}">
            {{ $cta[0] }}
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>
    @endisset
</div>
