{{--
| Colourful bento grid (same layout as the WordPress, Domains and SSL pages).
| Used by About Us, Help Center, Knowledge Base and Contact.
| Styles: public/assets/css/ssl-domains.css (6d. BENTO GRID).
|
| $cards: four cards from config/pages.php. Each has label, title, text, points, cta,
| 'route' (a page on this site) or 'href', and 'art' (see the notes in config/pages.php).
| Optional 'image' (path under public/): shown instead of the HTML art when the file exists.
--}}
<div class="cmds-bento-grid">
    @foreach ($cards as $card)
        @php
            $href = isset($card['route']) ? route($card['route']) : $card['href'];
            $external = str_starts_with($href, 'http') && ! str_starts_with($href, url('/'));
            $art = $card['art'];
        @endphp

        <article class="cmds-bento-card cmds-bento-{{ $loop->iteration }} cm-scene-card">
            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick(null, $card['label'] . ' ' . $card['title'], 'checklist'), 'place' => 'top'])
            <div class="cmds-bento-content">
                <span class="cmds-bento-number">{{ $card['label'] }}</span>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['text'] }}</p>

                <ul class="cmds-bento-list">
                    @foreach ($card['points'] as $point)
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> {{ $point }}</li>
                    @endforeach
                </ul>

                <a href="{{ $href }}" class="cmds-bento-btn" @if ($external) target="_blank" rel="noopener" @endif>
                    {{ $card['cta'] }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            {{-- Card artwork: the image if there is one, otherwise the HTML/CSS art --}}
            <div class="cmds-bento-art" aria-hidden="true">
                @if (! empty($card['image']) && file_exists(public_path($card['image'])))
                    <img src="{{ asset($card['image']) }}" {!! \App\Support\ImageSize::attr(public_path($card['image'])) !!}
                         class="cmds-bento-img" alt="" loading="lazy" decoding="async">
                @else
                @switch($art[0])
                    @case('panel')
                        @php [, $icon, $head, [$barIcon, $bar], $lines, $status] = $art; @endphp
                        <div class="cmds-art-dns">
                            <div class="cmds-art-dns-head"><i class="{{ $icon }}"></i> {{ $head }}</div>
                            <div class="cmds-art-dv-url"><i class="{{ $barIcon }}"></i>{{ $bar }}</div>
                            <div class="cmds-art-dv-steps">
                                @foreach ($lines as $line)
                                    <span><i class="fa-solid fa-circle-check"></i> {{ $line }}</span>
                                @endforeach
                            </div>
                            <div class="cmds-art-dns-status"><i class="fa-solid fa-bolt"></i> {{ $status }}</div>
                        </div>
                        @break

                    @case('details')
                        @php [, $icon, $head, $rows, $chipIcon, $chip] = $art; @endphp
                        <div class="cmds-art-cert">
                            <div class="cmds-art-cert-head"><i class="{{ $icon }}"></i> {{ $head }}</div>
                            <dl>
                                @foreach ($rows as [$label, $value])
                                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                                @endforeach
                            </dl>
                            <span class="cmds-art-lock-chip"><i class="{{ $chipIcon }}"></i> {{ $chip }}</span>
                        </div>
                        @break

                    @case('meter')
                        @php [, $head, $icon, $text] = $art; @endphp
                        <div class="cmds-art-renew">
                            <div class="cmds-art-renew-head">{{ $head }} <span class="cmds-art-meter"><i></i><i></i><i></i></span></div>
                            <strong><i class="{{ $icon }}"></i> {{ $text }}</strong>
                        </div>
                        @break

                    @case('chat')
                        @php [, $icon, $message, $replyIcon, $reply] = $art; @endphp
                        <div class="cmds-art-mail">
                            <span><i class="{{ $icon }}"></i> {{ $message }}</span>
                            <span class="is-reply"><i class="{{ $replyIcon }}"></i> {{ $reply }}</span>
                        </div>
                        @break
                @endswitch
                @endif
            </div>
        </article>
    @endforeach
</div>
