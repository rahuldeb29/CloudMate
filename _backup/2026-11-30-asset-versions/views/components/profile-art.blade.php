{{-- Hero illustration card (HTML/CSS, no image). $art: icon, name, text, specs and foot ([icon, text] lists). --}}
<div class="cmco-profile">
    <div class="cmco-profile-head">
        <span class="cmco-profile-logo"><i class="{{ $art['icon'] }}"></i></span>
        <div>
            <strong>{{ $art['name'] }}</strong>
            <small>{{ $art['text'] }}</small>
        </div>
    </div>
    <div class="cmco-profile-services">
        @foreach ($art['specs'] as [$icon, $text])
            <span><i class="{{ $icon }}"></i> {{ $text }}</span>
        @endforeach
    </div>
    <div class="cmco-profile-foot">
        @foreach ($art['foot'] as [$icon, $text])
            <span><i class="{{ $icon }}"></i>{{ $text }}</span>
        @endforeach
    </div>
</div>
