@extends('layouts.app')

{{--
| PAGE: Coming soon placeholder
| URL:  menu pages not built yet (list in routes/web.php)   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Heading .............. passed in from routes/web.php
|
--}}

{{-- Shared placeholder for menu pages that aren't built yet (see routes/web.php). --}}

@section('title', $heading . ' | CloudMate')
@section('meta_description', $heading . ' from CloudMate is coming soon. Contact our team for help in the meantime.')
@section('robots', 'noindex, follow')

@section('content')
    <section class="cm-soon" aria-labelledby="cm-soon-heading">
        <div class="cm-soon-inner">
            <span class="cm-soon-tag">COMING SOON</span>

            <h1 id="cm-soon-heading">{{ $heading }}</h1>

            <p>We're still putting this page together. In the meantime, our team is happy to help with
                anything you need.</p>

            <div class="cm-soon-actions">
                <a href="{{ route('home') }}" class="cm-soon-btn cm-soon-btn-primary">Back to home</a>
                <a href="{{ route('contact') }}" class="cm-soon-btn">Contact support</a>
                <a href="tel:+919461043473" class="cm-soon-btn">Call +91 94610 43473</a>
            </div>
        </div>
    </section>
@endsection
