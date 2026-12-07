{{-- resources/views/components/faq.blade.php
Include with: @include('components.faq')
Questions and answers live in config/faq.php. --}}

@pushOnce('styles')
    <link rel="stylesheet" href="{{ \App\Support\Asset::url('assets/css/faq.css') }}">
@endPushOnce

@pushOnce('scripts')
    <script src="{{ \App\Support\Asset::url('assets/js/faq-accordion.js') }}" defer></script>
@endPushOnce

@php
    $categories = config('faq.categories');
    $first = reset($categories);
@endphp

<!-- CLOUDMATE FAQ SECTION -->
<section class="cm-faq-section" id="faq">

    <div class="cm-faq-container">

        <!-- HEADER -->
        <div class="cm-faq-header">

            <span class="cm-faq-eyebrow">Frequently Asked Questions</span>

            <h2>
                Got questions?
                <span>Well, we've got answers.</span>
            </h2>

            <p>
                Find answers to common questions about CloudMate
                hosting, domains, servers, support and more.
            </p>

        </div>

        <!-- FAQ CONTENT -->
        <div class="cm-faq-layout">

            <!-- LEFT CATEGORY NAVIGATION -->
            <aside class="cm-faq-sidebar">

                @foreach ($categories as $key => $cat)
                    <button type="button" class="cm-faq-category cm-scene-card {{ $loop->first ? 'active' : '' }}"
                        data-category="{{ $key }}" aria-controls="faq-group-{{ $key }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($cat['icon'], $cat['title'], 'support')])

                        <span class="cm-faq-category-icon {{ $cat['color'] }}">
                            <i class="{{ $cat['icon'] }}" aria-hidden="true"></i>
                        </span>

                        <span class="cm-faq-category-text">
                            <strong>{{ $cat['title'] }}</strong>
                            <small>{{ $cat['summary'] }}</small>
                        </span>

                        <i class="fa-solid fa-arrow-right category-arrow" aria-hidden="true"></i>

                    </button>
                @endforeach

                <!-- SUPPORT BOX -->
                <div class="cm-faq-help cm-scene-card">
                    @include('components.card-scene', ['scene' => 'support'])

                    <div class="cm-faq-help-icon">
                        <i class="fa-solid fa-headset"></i>
                    </div>

                    <div>
                        <strong>Still need help?</strong>
                        <p>Talk to a real person from our team.</p>
                    </div>

                    <a href="{{ route('contact') }}">
                        Contact Support
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </aside>

            <!-- FAQ QUESTIONS -->
            <div class="cm-faq-panel">

                <!-- RIGHT PANEL HEADER -->
                <div class="cm-faq-panel-header">

                    <div>
                        <span class="cm-faq-panel-label" id="faqPanelLabel">{{ $first['label'] }}</span>

                        <h3 id="faqPanelTitle">{{ $first['title'] }}</h3>

                        <p id="faqPanelDescription">{{ $first['description'] }}</p>
                    </div>

                    <div class="cm-faq-count" id="faqPanelCount">
                        {{ str_pad(count($first['questions']), 2, '0', STR_PAD_LEFT) }}</div>

                </div>

                {{-- Every category is in the HTML; faq-accordion.js shows one group at a time. --}}
                <div class="cm-faq-questions" id="faqQuestions">

                    @foreach ($categories as $key => $cat)
                        <div class="cm-faq-group" id="faq-group-{{ $key }}" data-category="{{ $key }}"
                            data-label="{{ $cat['label'] }}" data-title="{{ $cat['title'] }}"
                            data-description="{{ $cat['description'] }}" @unless ($loop->first) hidden @endunless>

                            @foreach ($cat['questions'] as $i => $item)
                                <div class="cm-faq-item">

                                    <button type="button" class="cm-faq-question" aria-expanded="false"
                                        aria-controls="faq-{{ $key }}-{{ $i }}">
                                        <span>{{ $item['question'] }}</span>

                                        <span class="cm-faq-plus" aria-hidden="true">
                                            <i class="fa-solid fa-plus"></i>
                                        </span>
                                    </button>

                                    <div class="cm-faq-answer" id="faq-{{ $key }}-{{ $i }}">
                                        {{-- Answers are trusted site content from config/faq.php and may contain HTML --}}
                                        @if (str_starts_with($item['answer'], '<'))
                                            {!! $item['answer'] !!}
                                        @else
                                            <p>{!! $item['answer'] !!}</p>
                                        @endif
                                    </div>

                                </div>
                            @endforeach

                        </div>
                    @endforeach

                </div>

            </div>

        </div>

    </div>

</section>