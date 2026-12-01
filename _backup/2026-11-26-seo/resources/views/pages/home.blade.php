
@extends('layouts.app')

{{-- PRIMARY SEO --}}

@section('title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('meta_description', 'Get reliable web hosting, VPS, dedicated servers and WordPress hosting in India with CloudMate. NVMe SSD storage, secure infrastructure and 24/7 support.')

@section('canonical', 'https://cloudmate.in/')

{{-- OPEN GRAPH --}}

@section('og_title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('og_description', 'Discover reliable web hosting, VPS, dedicated servers and WordPress hosting in India. Secure, scalable hosting infrastructure backed by 24/7 support.')

@section('og_url', 'https://cloudmate.in/')

{{-- TWITTER / X --}}

@section('twitter_title', 'Web Hosting, VPS & Dedicated Servers in India | CloudMate')

@section('twitter_description', 'Fast, reliable hosting for Indian businesses. Explore web hosting, VPS, dedicated servers and WordPress hosting.')

{{-- ADDITIONAL SEO AND STRUCTURED DATA --}}

@push('seo')

    <meta name="keywords"
          content="web hosting India, best web hosting India, cloud hosting India, VPS hosting India, dedicated server India, WordPress hosting India, NVMe hosting, business web hosting, CloudMate">

@verbatim
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Organization",
      "@id": "https://cloudmate.in/#organization",
      "name": "CloudMate",
      "url": "https://cloudmate.in/"
    },
    {
      "@type": "WebSite",
      "@id": "https://cloudmate.in/#website",
      "name": "CloudMate",
      "url": "https://cloudmate.in/",
      "publisher": {
        "@id": "https://cloudmate.in/#organization"
      },
      "inLanguage": "en-IN"
    },
    {
      "@type": "WebPage",
      "@id": "https://cloudmate.in/#webpage",
      "name": "Web Hosting, VPS & Dedicated Servers in India | CloudMate",
      "url": "https://cloudmate.in/",
      "description": "Reliable web hosting, VPS, dedicated servers and WordPress hosting in India with CloudMate.",
      "isPartOf": {
        "@id": "https://cloudmate.in/#website"
      },
      "about": {
        "@id": "https://cloudmate.in/#organization"
      },
      "inLanguage": "en-IN"
    }
  ]
}
</script>
@endverbatim


@endpush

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
