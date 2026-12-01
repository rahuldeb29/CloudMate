{{--
| Design-system call-to-action block: replaces the blue CTA bar and the
| "Need help choosing a hosting plan?" banner with a single block.
| <x-ds.cta title="Ready to launch?" text="…">
|     <x-ds.button href="…" variant="white" size="lg">Get started</x-ds.button>
| </x-ds.cta>
| contact: show the phone, email and office hours row (from config/cloudmate.php).
--}}
@props(['title', 'text' => null, 'contact' => true])

@php
    $phone = config('cloudmate.support_phone');
    $email = config('cloudmate.support_email');
    $hours = config('cloudmate.company.office_hours');
@endphp

<div {{ $attributes->class(['ds-cta']) }}>
    <div>
        <h2 class="ds-cta__title">{{ $title }}</h2>
        @if ($text)
            <p class="ds-cta__text">{{ $text }}</p>
        @endif
    </div>

    <div class="ds-cta__actions">{{ $slot }}</div>

    @if ($contact)
        <ul class="ds-cta__contact">
            <li><i class="fa-solid fa-phone" aria-hidden="true"></i> <a href="tel:{{ str_replace(' ', '', $phone) }}">{{ $phone }}</a></li>
            <li><i class="fa-solid fa-envelope" aria-hidden="true"></i> <a href="mailto:{{ $email }}">{{ $email }}</a></li>
            @if ($hours)
                <li><i class="fa-solid fa-clock" aria-hidden="true"></i> {{ $hours }}</li>
            @endif
        </ul>
    @endif
</div>
