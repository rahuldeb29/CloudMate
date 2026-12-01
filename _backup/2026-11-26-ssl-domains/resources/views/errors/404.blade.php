@extends('layouts.app')

{{-- Shown for any URL that doesn't exist. Uses the coming-soon page styles (styles.css). --}}

@section('title', 'Page Not Found | CloudMate')
@section('meta_description', 'The page you were looking for could not be found. Explore CloudMate hosting plans or contact our support team.')
@section('robots', 'noindex, follow')

@section('content')
    <section class="cm-soon" aria-labelledby="cm-404-heading">
        <div class="cm-soon-inner">
            <span class="cm-soon-tag">ERROR 404</span>

            <h1 id="cm-404-heading">Page not found</h1>

            <p>The page you were looking for has moved or no longer exists. Try one of our hosting plans
                below, or contact our team and we'll point you in the right direction.</p>

            <div class="cm-soon-actions">
                <a href="{{ route('home') }}" class="cm-soon-btn cm-soon-btn-primary">Back to home</a>
                <a href="{{ route('shared-hosting') }}" class="cm-soon-btn">Shared Hosting</a>
                <a href="{{ route('wordpress-hosting') }}" class="cm-soon-btn">WordPress Hosting</a>
                <a href="{{ route('vps-hosting') }}" class="cm-soon-btn">VPS Hosting</a>
                <a href="{{ route('dedicated-server') }}" class="cm-soon-btn">Dedicated Servers</a>
                <a href="mailto:{{ config('cloudmate.support_email') }}" class="cm-soon-btn">Email support</a>
            </div>
        </div>
    </section>
@endsection
