{{-- Product structured data for a pricing page: the price range of its plans in INR.
     Include inside @push('seo') with: name (e.g. 'VPS Hosting') and prices (array of numbers).
     Prices must match what the page shows by default. --}}
@php
    $prices = array_values(array_filter(array_map('floatval', $prices), fn ($price) => $price > 0));
    $siteUrl = rtrim(config('cloudmate.site_url'), '/');
    $path = request()->path();

    $product = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => 'CloudMate ' . $name,
        'description' => html_entity_decode(trim($__env->yieldContent('meta_description')), ENT_QUOTES),
        'brand' => ['@type' => 'Brand', 'name' => 'CloudMate'],
        'url' => $siteUrl . ($path === '/' ? '/' : '/' . $path),
        'image' => $siteUrl . '/assets/images/og-cloudmate.png',
        'offers' => [
            '@type' => 'AggregateOffer',
            'priceCurrency' => 'INR',
            'lowPrice' => $prices ? min($prices) : 0,
            'highPrice' => $prices ? max($prices) : 0,
            'offerCount' => count($prices),
            'availability' => 'https://schema.org/InStock',
        ],
    ];
@endphp
@if ($prices)
    <script type="application/ld+json">{!! json_encode($product, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
