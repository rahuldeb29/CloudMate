@extends('layouts.app')

{{--
| PAGE: Home
| URL:  /   (routes/web.php)
|
| Where the content comes from (edit these, not the markup, to change text or prices):
|   Hero, domain search .. components/hero.blade.php (domain prices + Trustpilot: config/cloudmate.php)
|   Products ............. components/product-category.blade.php
|   Pricing .............. components/pricing.blade.php -> plans: config/cloudmate.php "plans.home"
|   Why CloudMate ........ components/why-choose.blade.php
|   Reviews .............. components/testimonials.blade.php (rating: config/cloudmate.php "trustpilot")
|   Case studies, blog ... components/case-study.blade.php, components/blog.blade.php (text is in the file)
|   Final call to action . components/cta-section.blade.php
|
| Shared sections used here:
|   FAQ section .......... components/faq.blade.php, questions in config/faq.php
|
| Theme:   Home is not themed (no entry in config/theme.php); each section brings its own CSS.
--}}

{{-- PRIMARY SEO --}}

@section('title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('meta_description', 'Get reliable web hosting, VPS, dedicated servers and WordPress hosting in India with CloudMate. NVMe SSD storage, secure infrastructure and 24/7 support.')

{{-- OPEN GRAPH --}}

@section('og_title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('og_description', 'Discover reliable web hosting, VPS, dedicated servers and WordPress hosting in India. Secure, scalable hosting infrastructure backed by 24/7 support.')

{{-- TWITTER / X --}}

@section('twitter_title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('twitter_description', 'Fast, reliable hosting for Indian businesses. Explore web hosting, VPS, dedicated servers and WordPress hosting.')

{{-- HOMEPAGE SECTIONS --}}

@section('content')

    <hr class="cm-divider">

    {{-- HERO --}}
    @include('components.hero')

    {{-- TESTIMONIALS --}}
    @include('components.testimonials')

    {{-- PRICING --}}
    @include('components.pricing')

    {{-- WHY CHOOSE CLOUDMATE --}}
    @include('components.why-choose')

    {{-- CASE STUDIES --}}
    @include('components.case-study')

    {{-- PRODUCTS AND SERVICES --}}
    @include('components.product-category')

    {{-- BLOG --}}
    @include('components.blog')

    {{-- CTA SECTION --}}
    @include('components.cta-section')

    {{-- FAQ --}}
    @include('components.faq')

@endsection
