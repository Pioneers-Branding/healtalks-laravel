{{-- What the client filled in on the booking form. $o: the newest booking that has it --}}
@php($i = $o->intake)
<section class="bk-card"><h2>{{ empty($i['ec_name']) ? 'Client details' : 'Client details and emergency contact' }}</h2>
  <table class="ad-table"><tbody>
    <tr><th scope="row">Date of birth</th><td>{{ \Illuminate\Support\Carbon::parse($i['dob'])->format('j M Y') }} (age {{ $o->age() }})</td></tr>
    <tr><th scope="row">Attends from</th><td>{{ $i['city'] }}</td></tr>
    @if (! empty($i['ec_name']))<tr><th scope="row">Emergency contact</th><td>{{ $i['ec_name'] }} ({{ $i['ec_relation'] }}), <a class="textlink" href="tel:{{ $i['ec_phone'] }}">{{ $i['ec_phone'] }}</a></td></tr>@else<tr><th scope="row">Emergency contact</th><td>Not asked for a free Discovery Call</td></tr>@endif
    @if (! empty($i['ec2_name']))<tr><th scope="row">Secondary contact</th><td>{{ $i['ec2_name'] }}, <a class="textlink" href="tel:{{ $i['ec2_phone'] }}">{{ $i['ec2_phone'] }}</a></td></tr>@endif
    @if (! empty($i['g_name']))<tr><th scope="row">Guardian</th><td>{{ $i['g_name'] }} ({{ $i['g_relation'] }}), <a class="textlink" href="tel:{{ $i['g_phone'] }}">{{ $i['g_phone'] }}</a>, {{ $i['g_email'] }}</td></tr>
    <tr><th scope="row">Guardian consent</th><td>{{ $o->guardian_consent_at ? 'Signed by '.$i['consent']['name'].' on '.$o->guardian_consent_at->format('j M Y, g:i a') : 'Not signed yet' }}</td></tr>@endif
  </tbody></table>
  @if (! empty($i['ec_name']))<p class="bk-muted">The emergency contact is for a safety crisis only, for example if a call drops while the client is at risk.</p>@endif
</section>
