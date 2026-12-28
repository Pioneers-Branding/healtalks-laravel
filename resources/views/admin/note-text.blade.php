{{-- One session's notes, filled-in parts only. Pass: n (the note's content) --}}
@php
    $moods = App\Models\SessionNote::MOODS;
    $lines = fn ($key) => array_filter($n[$key] ?? [], fn ($v) => $v !== '');
@endphp
<dl class="nt-text">
  @if ($n['dob'] ?? '')<div><dt>Date of birth</dt><dd>{{ Illuminate\Support\Carbon::parse($n['dob'])->format('j M Y') }}</dd></div>@endif
  @foreach (['mood_before' => 'Patient mood before', 'mood_after' => 'Patient mood after'] as $key => $label)
    @isset($moods[$n[$key] ?? ''])<div><dt>{{ $label }}</dt><dd>{{ $moods[$n[$key]][0] }} {{ $moods[$n[$key]][1] }}</dd></div>@endisset
  @endforeach
  @if ($lines('points'))<div class="wide"><dt>Main points of discussion</dt><dd><ul>@foreach ($lines('points') as $v)<li>{{ $v }}</li>@endforeach</ul></dd></div>@endif
  @foreach (['safeguarding' => 'Safeguarding concerns', 'observations' => 'Session notes and observations', 'resources' => 'Resources and techniques used', 'post_session' => 'Post session notes', 'homework_patient' => 'Homework: patient', 'homework_therapist' => 'Homework: therapist'] as $key => $label)
    @if (($n[$key] ?? '') !== '')<div @class(['wide', 'warn' => $key === 'safeguarding'])><dt>{{ $label }}</dt><dd class="pre">{{ $n[$key] }}</dd></div>@endif
  @endforeach
  @if ($lines('plan'))<div class="wide"><dt>Plan for next session</dt><dd><ul>@foreach ($lines('plan') as $v)<li>{{ $v }}</li>@endforeach</ul></dd></div>@endif
</dl>
