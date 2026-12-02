{{--
| SSL: two quick questions point to the right certificate type, with the real count
| and starting price from config('cloudmate.ssl_catalogue') (theme.js, "SSL finder").
| "See them" filters the All certificates table below to that type.
--}}
@php
    $catalogue = config('cloudmate.ssl_catalogue');
    $why = [
        'dv' => 'The padlock for one website, issued in minutes. Ideal for blogs, portfolios and small sites.',
        'wildcard' => 'One certificate covers your domain and every subdomain, like shop., blog. and mail.',
        'multi' => 'Protect several different domains with one certificate and one renewal date.',
        'ov' => 'Your verified company name goes into the certificate, so visitors can check who runs the site.',
        'ev' => 'The strictest business checks, for banks, payments and sites where trust matters most.',
    ];
    $types = collect($catalogue)->map(fn ($g, $key) => [
        'key' => $key,
        'label' => $g['label'],
        'count' => count($g['certificates']),
        'from' => '₹' . number_format(min(array_column($g['certificates'], 1)), 2),
        'why' => $why[$key] ?? '',
    ]);
    $start = $types['dv'] ?? $types->first();
@endphp

<section class="cm-sig cm-sig-tint" aria-labelledby="cm-finder-title">
    <div class="cm-sig-container">
        @include('components.sig-heading', [
            'id' => 'cm-finder-title',
            'eyebrow' => 'Certificate finder',
            'title' => 'Not sure which SSL you need?',
            'text' => 'Answer two questions and we will point you to the right type.',
        ])

        <div class="cm-finder cm-sig-card" data-finder='@json($types)'>
            <div class="cm-finder-questions">
                <fieldset>
                    <legend><span>1</span> What do you need to protect?</legend>
                    @foreach ([['one', 'One website', 'yourstore.in'], ['subs', 'A website and its subdomains', 'shop., blog., mail.'], ['many', 'Several different websites', 'yourstore.in, yourbrand.com']] as [$value, $label, $hint])
                        <label>
                            <input type="radio" name="cm-finder-scope" value="{{ $value }}" @checked($loop->first)>
                            <span><strong>{{ $label }}</strong><small>{{ $hint }}</small></span>
                        </label>
                    @endforeach
                </fieldset>
                <fieldset>
                    <legend><span>2</span> Should it show your verified company name?</legend>
                    @foreach ([['none', 'No, the padlock is enough', 'Personal sites, blogs'], ['business', 'Yes, verify my business', 'Company sites, online stores'], ['highest', 'Yes, the highest level of checks', 'Banking, payments, large brands']] as [$value, $label, $hint])
                        <label>
                            <input type="radio" name="cm-finder-trust" value="{{ $value }}" @checked($loop->first)>
                            <span><strong>{{ $label }}</strong><small>{{ $hint }}</small></span>
                        </label>
                    @endforeach
                </fieldset>
            </div>

            <div class="cm-finder-result" aria-live="polite">
                <small>We recommend</small>
                <strong data-finder-label>{{ $start['label'] }}</strong>
                <p data-finder-why>{{ $start['why'] }}</p>
                <p class="cm-finder-meta"><b data-finder-count>{{ $start['count'] }}</b> certificates, from <b data-finder-from>{{ $start['from'] }}</b> a year</p>
                <a href="#cmds-all-certificates" class="cm-sig-btn" data-finder-link data-type="{{ $start['key'] }}">See them <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
            </div>
        </div>
    </div>
</section>
