{{--
| Design-system pricing card: the one plan card every product page will share.
| <x-ds.plan-card name="VPS Business" price="₹899" url="https://…" :features="[...]" ribbon="Most popular" />
|
| name, price (already formatted), period ("/month"), description, icon (Font Awesome class),
| note (small line under the price, e.g. "Billed yearly"), badge (small tag), features (list),
| features-title, url (order link), cta (button text), ribbon (text; marks the card as featured).
--}}
@props([
    'name',
    'price',
    'period' => '/month',
    'description' => null,
    'icon' => null,
    'note' => null,
    'badge' => null,
    'features' => [],
    'featuresTitle' => null,
    'url',
    'cta' => 'Order Now',
    'ribbon' => null,
])

<article {{ $attributes->class(['ds-plan', 'ds-plan--featured' => $ribbon]) }}>
    @if ($ribbon)
        <span class="ds-badge ds-badge--highlight ds-plan__ribbon"><i class="fa-solid fa-star" aria-hidden="true"></i> {{ $ribbon }}</span>
    @endif

    <div class="ds-plan__head">
        @if ($icon)
            <span class="ds-icon ds-icon--sm"><i class="{{ $icon }}" aria-hidden="true"></i></span>
        @endif
        <h3 class="ds-plan__name">{{ $name }}</h3>
    </div>

    {{-- Always present (even when empty): the card is a three-row subgrid, see components.css --}}
    <p class="ds-plan__desc">{{ $description }}</p>

    <div class="ds-plan__body">
    <div class="ds-plan__price">
        <strong>{{ $price }}</strong>
        <span>{{ $period }}</span>
    </div>
    <p class="ds-plan__note">{{ $note }}</p>

    @if ($badge)
        <span class="ds-badge ds-plan__badge">{{ $badge }}</span>
    @endif

    <x-ds.button :href="$url" :variant="$ribbon ? 'primary' : 'outline'" icon="fa-solid fa-arrow-right" block>{{ $cta }}</x-ds.button>

    @if ($features)
        <div class="ds-plan__divider"></div>
        @if ($featuresTitle)
            <p class="ds-plan__features-title">{{ $featuresTitle }}</p>
        @endif
        <ul class="ds-checklist">
            @foreach ($features as $feature)
                <li>{{ $feature }}</li>
            @endforeach
        </ul>
    @endif

    {{ $slot }}
    </div>
</article>
