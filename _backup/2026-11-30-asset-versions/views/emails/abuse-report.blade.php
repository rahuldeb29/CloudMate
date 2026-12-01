{{-- Plain text email: nothing is rendered as HTML, so answers are printed as they were typed. --}}
Abuse report: {!! $type !!}

@foreach ($lines as $label => $answer)
{!! $label !!}:
{!! $answer !!}

@endforeach
Sent from the Report Abuse page.
