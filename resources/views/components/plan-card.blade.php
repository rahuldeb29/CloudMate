{{--
| Plan card in the SSL/Domains design (styles: public/assets/css/ssl-domains.css, "5. CERTIFICATE CARDS").
| Used by the Cloud Servers and Reseller Plans pages.
|
| $name, $icon, $description, $price (formatted, e.g. "₹944"), $period ("/month"),
| $tag (small badge under the price, optional), $features (list), $url (order link),
| $ribbon (optional text; the card is highlighted when set), $accent (optional: wildcard,
| business or extended, which reuse the SSL card colours), $cta (optional button text, default "Order Now").
--}}
<article @class(['cm-scene-card', 'cmds-plan-card', 'cmds-plan-' . ($accent ?? 'default'), 'is-popular' => ! empty($ribbon)])>
    @include('components.card-scene', ['scene' => \App\Support\CardScene::plan($icon, $name), 'place' => 'top'])
    @if (! empty($ribbon))
        <div class="cmds-plan-ribbon">{{ $ribbon }}</div>
    @endif

    <div class="cmds-plan-body">
        <div class="cmds-plan-header">
            <div class="cmds-plan-title">
                <span class="cmds-plan-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                <h3>{{ $name }}</h3>
            </div>
            <p>{{ $description }}</p>
        </div>

        <div class="cmds-price">
            <strong>{{ $price }}</strong>
            <span>{{ $period }}</span>
        </div>

        @if (! empty($tag))
            <span class="cmds-validation-tag">{{ $tag }}</span>
        @endif

        <a href="{{ $url }}" class="cmds-btn cmds-btn-primary cmds-plan-button">
            {{ $cta ?? 'Order Now' }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
        </a>

        <div class="cmds-plan-divider"></div>

        <ul class="cmds-plan-features">
            @foreach ($features as $feature)
                <li><span class="cmds-check"><i class="fa-solid fa-check" aria-hidden="true"></i></span> {{ $feature }}</li>
            @endforeach
        </ul>
    </div>
</article>
