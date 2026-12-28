{{-- $button, $id (appointment to move, or null to schedule a new session) --}}
<form method="post" action="{{ route('booking.schedule', $order->token) }}" data-slot-form="ref={{ $order->token }}&amp;move={{ $id }}">
  @csrf
  <input type="hidden" name="id" value="{{ $id }}"><input type="hidden" name="date"><input type="hidden" name="time">
  <div data-slot-cal></div>
  <button class="btn btn-primary" type="submit" disabled>{{ $button }}</button>
</form>
