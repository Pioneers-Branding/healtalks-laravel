{{-- Search box. Pass: search, label, and optionally keep (query values to carry along) --}}
<form class="ad-search" method="get" role="search">
  @foreach (array_filter($keep ?? []) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
  <input type="search" name="q" value="{{ $search }}" placeholder="Name, email or phone" aria-label="{{ $label }}"><button class="btn btn-ghost sm">Search</button>
</form>
