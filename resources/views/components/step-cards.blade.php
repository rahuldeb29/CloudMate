{{-- Numbered step cards (same as Managed Hosting). $steps: [icon, title, text] list. --}}
<ol class="cmds-steps cmds-steps-cards cmpp-steps" style="--steps: {{ count($steps) }}">
    @foreach ($steps as [$icon, $title, $text])
        <li class="cmds-step cm-scene-card">
            @include('components.card-scene', ['scene' => \App\Support\CardScene::pick($icon, $title, 'checklist')])
            <span class="cmds-step-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
            <h3>{{ $title }}</h3>
            <p>{{ $text }}</p>
        </li>
    @endforeach
</ol>
