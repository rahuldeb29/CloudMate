@extends('layouts.app')

{{--
| PAGE: Report Abuse
| URL:  /abuse   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Form handling ........ app/Http/Controllers/AbuseReportController.php (sends app/Mail/AbuseReport.php)
|   Statement, recipient . config/abuse.php
|
| Styles:  public/assets/css/company.css, ssl-domains.css, product-pages.css  (+ tokens.css and styles.css on every page)
| Theme:   accent colour and hero layout set in config/theme.php (theme.css, theme-sections.css)
--}}

@section('title', 'Report Abuse | Spam, Phishing, DMCA & Malware | CloudMate')
@section('meta_description', 'Report abuse of CloudMate services: DMCA and trademark complaints, spam, phishing, malware, botnets, intrusion attempts, threats and illegal content.')

@push('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/ssl-domains.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/company.css') }}">
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/product-pages.css') }}">
@endpush

@php
    // Types and fields: config/abuse.php. Sending: AbuseReportController.
    $report = $types[$type];
    $fields = [
        ['name', 'Your full name', 'text', 'name'],
        ['email', 'Your email address', 'email', 'email'],
        ...array_map(fn ($field) => [...$field, ['phone' => 'tel', 'address' => 'street-address'][$field[0]] ?? 'off'], $report['fields']),
        ['signature', 'Digital signature (type your full name)', 'text', 'off'],
    ];
@endphp

@section('content')
    <div class="cmds cmco">

        <section class="cmds-hero cmco-hero" aria-labelledby="cmpp-abuse-title">
            <div class="cmds-container">
                <div class="cmds-hero-grid">
                    <div class="cmds-hero-copy">
                        <span class="cmds-eyebrow">Report Abuse</span>
                        <h1 id="cmpp-abuse-title">See something wrong? <span>Tell us.</span></h1>
                        <p class="cmds-hero-description">
                            Report spam, phishing, malware, copyright and other abuse of our services. If you reported by
                            email and were sent here, please fill in every field: we need them to act on your report.
                        </p>
                        <div class="cmds-hero-actions">
                            <a href="#report" class="cmds-btn cmds-btn-primary">Start a Report <i class="fa-solid fa-arrow-down" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="cmds-hero-visual">
                        <img src="{{ asset('assets/images/hero-abuse.webp') }}" {!! \App\Support\ImageSize::attr(public_path('assets/images/hero-abuse.webp')) !!}
                             class="cmds-hero-img cmpp-hero-img" alt="What happens to a report: we receive it, investigate, ask if we need more, and act" fetchpriority="high" decoding="async">
                    </div>
                </div>
            </div>
        </section>

        <section class="cmds-section cmds-tint" aria-label="Abuse report form">
            <div class="cmds-container">
                <div class="cmpp-report" id="report">
                    <nav class="cmpp-types" aria-label="What are you reporting?">
                        <p>What are you reporting?</p>
                        @foreach ($types as $key => $item)
                            <a href="{{ route('abuse', ['type' => $key]) }}#report" @if ($key === $type) aria-current="page" @endif>
                                <i class="{{ $item['icon'] }}" aria-hidden="true"></i> {{ $item['name'] }}
                            </a>
                        @endforeach
                    </nav>

                    <form class="cmpp-form" method="post" action="{{ route('abuse.store') }}" novalidate>
                        @csrf
                        <input type="hidden" name="type" value="{{ $type }}">

                        @if (session('abuse') === 'sent')
                            <div class="cmpp-notice is-done" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Report sent. Our team will look into it and reply by email if we need more from you.</div>
                        @elseif (session('abuse') === 'failed')
                            <div class="cmpp-notice is-error" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> Your report could not be sent. Your answers are still below: try again, or email them to {{ config('abuse.to') }}.</div>
                        @elseif ($errors->any())
                            <div class="cmpp-notice is-error" role="alert"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> Check the highlighted fields, then send the report again.</div>
                        @endif

                        <div class="cmpp-form-head">
                            <span class="cmco-link-icon"><i class="{{ $report['icon'] }}" aria-hidden="true"></i></span>
                            <div>
                                <h2>{{ $report['name'] }}</h2>
                                <p>{{ $report['text'] }}</p>
                            </div>
                        </div>

                        <div class="cmpp-fields">
                            @foreach ($fields as [$name, $label, $kind, $autocomplete])
                                <div @class(['cmpp-field', 'is-wide' => $kind === 'area'])>
                                    <label for="abuse-{{ $name }}">{{ $label }}</label>
                                    @if ($kind === 'area')
                                        <textarea id="abuse-{{ $name }}" name="{{ $name }}" maxlength="10000" required @error($name) aria-invalid="true" aria-describedby="abuse-{{ $name }}-error" @enderror>{{ old($name) }}</textarea>
                                    @else
                                        <input id="abuse-{{ $name }}" name="{{ $name }}" type="{{ $kind }}" value="{{ old($name) }}" autocomplete="{{ $autocomplete }}" required @error($name) aria-invalid="true" aria-describedby="abuse-{{ $name }}-error" @enderror>
                                    @endif
                                    @error($name)
                                        <p class="cmpp-error" id="abuse-{{ $name }}-error">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach

                            <div class="cmpp-check">
                                <input id="abuse-confirm" name="confirm" type="checkbox" value="1" required @error('confirm') aria-invalid="true" @enderror>
                                <label for="abuse-confirm">{{ $report['statement'] ?? config('abuse.statement') }}
                                    @error('confirm')
                                        <span class="cmpp-error">{{ $message }}</span>
                                    @enderror
                                </label>
                            </div>
                        </div>

                        <div class="cmpp-trap" aria-hidden="true">
                            <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                        </div>

                        <button type="submit" class="cmds-btn cmds-btn-primary">Send Report</button>
                    </form>
                </div>
            </div>
        </section>

    </div>
@endsection
