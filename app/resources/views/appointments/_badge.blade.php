@php
    $color = match ($status) {
        'done'      => 'success',
        'cancelled' => 'secondary',
        default     => 'warning',
    };
@endphp
<span class="badge text-bg-{{ $color }}">{{ ucfirst($status) }}</span>
