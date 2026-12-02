{{--
| Big starting price for a hero (theme.css, "PRICE" hero layout).
| @include('components.hero-price', ['amount' => '₹70.80', 'period' => '/month', 'note' => 'incl. 18% GST', 'icon' => 'fa-solid fa-tag'])
--}}
<div class="cm-hero-price">
    <span class="cm-hero-price-icon" aria-hidden="true"><i class="{{ $icon ?? 'fa-solid fa-tag' }}"></i></span>
    <span>
        <small>Plans start at</small>
        <strong>{{ $amount }}<span>{{ $period ?? '/month' }}</span></strong>
        @isset($note)
            <small>{{ $note }}</small>
        @endisset
    </span>
</div>
