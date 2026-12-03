@extends('layouts.app')

{{--
| PAGE: Contact
| URL:  /contact   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Address, map pin ..... config/cloudmate.php "company" -> address, map (Google Maps query + coordinates)
|   Phone, email ......... config/cloudmate.php "support_phone", "support_email"
|   Section text ......... config/pages.php "contact"
|
| Shared sections used here:
|   Bento card grid ...... components/bento-grid.blade.php
|   Card animations ...... components/card-scene.blade.php + assets/js/card-scenes.js
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|
| Styles:  public/assets/css/company.css, ssl-domains.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Contact CloudMate | Support, Sales & Office in Jaipur')
@section('meta_description', 'Contact CloudMate: open a 24x7 support ticket, call +91 94610 43473, email support@cloudmate.in or visit our office in Jaipur, Rajasthan.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
@endpush

@php
    // Page copy: config/pages.php ('contact'). Contact details: config/cloudmate.php.
    $copy = config('pages.contact');
    $company = config('cloudmate.company');
    $email = config('cloudmate.support_email');
    $phone = config('cloudmate.support_phone');
    $ticketUrl = rtrim(config('cloudmate.client_area_url'), '/') . '/submitticket.php';
    $address = implode(', ', $company['address']);
    // Search for the listed business, centred on its coordinates, so the map shows the
    // place card ("LHY Technologies") and not a bare pin. t=m: normal map, not satellite.
    $map = $company['map'];
    $mapUrl = 'https://www.google.com/maps?q=' . rawurlencode($map['query'])
        . '&ll=' . $map['lat'] . ',' . $map['lng'] . '&z=17&t=m&output=embed';
@endphp

@section('content')
    <div class="cmds cmco">

        {{-- 01. HERO (no trust strip on this page) --}}
        <section class="cmds-hero cmds-hero-centered cmco-hero" aria-labelledby="cmco-contact-title">
            <div class="cmds-container">
                <span class="cmds-eyebrow">Contact Us</span>

                <h1 id="cmco-contact-title">We're here <span>to help you grow.</span></h1>

                <p class="cmds-hero-description">
                    Questions about a plan, an order or your website? Open a ticket any time, or call and email our team
                    during office hours.
                </p>

                <div class="cmds-hero-actions">
                    <a href="{{ $ticketUrl }}" class="cmds-btn cmds-btn-primary" target="_blank" rel="noopener">
                        Open a Ticket <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="tel:{{ str_replace(' ', '', $phone) }}" class="cmds-btn cmds-btn-outline">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i> {{ $phone }}
                    </a>
                </div>
            </div>
        </section>

        {{-- 02. WAYS TO REACH US: bento grid --}}
        <section class="cmds-section cmds-bento-section" aria-labelledby="cmco-reach-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-bento-eyebrow"><i class="fa-solid fa-comments" aria-hidden="true"></i> Get in touch</span>
                    <h2 id="cmco-reach-title">Choose the best way to reach us.</h2>
                    <p>Tickets are the fastest way to get technical help. For sales and billing, call or email our team.</p>
                </header>

                @include('components.bento-grid', ['cards' => $copy['bento']])
            </div>
        </section>

        {{-- 03. OFFICE AND MAP --}}
        <section class="cmds-section" aria-labelledby="cmco-office-title">
            <div class="cmds-container">
                <div class="cmco-office">
                    <div>
                        <header class="cmds-heading">
                            <span class="cmds-eyebrow">Visit us</span>
                            <h2 id="cmco-office-title">Our office in Jaipur.</h2>
                        </header>

                        <ul class="cmco-info">
                            <li class="cm-scene-card">
                                @include('components.card-scene', ['scene' => 'pin'])
                                <span class="cmco-info-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                                <div>
                                    <strong>Address</strong>
                                    <span>{!! implode('<br>', array_map('e', $company['address'])) !!}</span>
                                    <a href="{{ $company['map']['place_url'] }}" class="cmco-directions" target="_blank" rel="noopener">Get directions <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                                </div>
                            </li>
                            <li class="cm-scene-card">
                                @include('components.card-scene', ['scene' => 'clock'])
                                <span class="cmco-info-icon"><i class="fa-solid fa-clock" aria-hidden="true"></i></span>
                                <div>
                                    <strong>Office hours</strong>
                                    <span>{{ $company['office_hours'] }}<br>Ticket support: {{ $company['ticket_hours'] }}</span>
                                </div>
                            </li>
                            <li class="cm-scene-card">
                                @include('components.card-scene', ['scene' => 'support'])
                                <span class="cmco-info-icon"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                <div>
                                    <strong>Phone</strong>
                                    <a href="tel:{{ str_replace(' ', '', $phone) }}">{{ $phone }}</a>
                                </div>
                            </li>
                            <li class="cm-scene-card">
                                @include('components.card-scene', ['scene' => 'email'])
                                <span class="cmco-info-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                <div>
                                    <strong>Email</strong>
                                    <span>{{ $email }}</span>
                                </div>
                            </li>
                        </ul>

                        <div class="cmco-social">
                            <a href="{{ $company['linkedin'] }}" target="_blank" rel="noopener" aria-label="CloudMate on LinkedIn"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                            <a href="{{ $company['facebook'] }}" target="_blank" rel="noopener" aria-label="CloudMate on Facebook"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
                        </div>
                    </div>

                    <div class="cmco-map">
                        <iframe src="{{ $mapUrl }}" title="Map of the CloudMate office in Jaipur" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </section>

        {{-- 04. OTHER ENQUIRIES --}}
        <section class="cmds-section cmds-tint" aria-labelledby="cmco-teams-title">
            <div class="cmds-container">
                <header class="cmds-heading cmds-heading-center">
                    <span class="cmds-eyebrow">Something else?</span>
                    <h2 id="cmco-teams-title">Find the right place for your question.</h2>
                </header>

                <div class="cmco-link-grid cmco-link-grid-4">
                    @foreach ($copy['teams'] as [$icon, $title, $text, $url, $linkText])
                        <a href="{{ $url ?? route('reseller-hosting') }}" class="cmco-link-card cm-scene-card" @if ($url) target="_blank" rel="noopener" @endif>
                            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'support')])
                            <span class="cmco-link-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                            <span class="cmco-link-more">{{ $linkText }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- 05. FAQ --}}
        @include('components.faq')

    </div>
@endsection
