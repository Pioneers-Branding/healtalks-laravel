{{-- Top of a client's page: ways to contact them, and the tabs --}}
@section('intro')<a class="textlink" href="{{ route('admin.clients') }}">All clients</a>@endsection
@section('actions')<div class="ad-actions"><a class="btn btn-ghost sm" href="tel:{{ $client->client_phone }}">Call</a><a class="btn btn-ghost sm" href="{{ $client->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">WhatsApp</a><a class="btn btn-ghost sm" href="mailto:{{ $client->client_email }}">Email</a></div>@endsection


@section('tabs')
<p class="bk-muted">{{ $client->client_phone }} &middot; {{ $client->client_email }}</p>
<nav class="bk-tabs" aria-label="Client">
  <a href="{{ route('admin.client', $client) }}" @if (request()->routeIs('admin.client')) aria-current="page" @endif>Bookings</a>
  <a href="{{ route('admin.client.notes', $client) }}" @if (request()->routeIs('admin.client.notes')) aria-current="page" @endif>Notes</a>
</nav>
@endsection
