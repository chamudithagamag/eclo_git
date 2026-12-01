{{-- Usage: @include('partials._status_badge', ['status' => $order->status]) where $status is a backed enum with label()/badgeClass() --}}
<span class="badge {{ $status->badgeClass() }}">{{ $status->label() }}</span>
