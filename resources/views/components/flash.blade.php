@php
    $types = [
        'success' => 'border-green-300 bg-green-50 text-green-800',
        'error' => 'border-red-300 bg-red-50 text-red-800',
        'warning' => 'border-amber-300 bg-amber-50 text-amber-800',
        'info' => 'border-sky-300 bg-sky-50 text-sky-800',
    ];
@endphp

@foreach ($types as $type => $classes)
    @if (session($type))
        <div role="{{ $type === 'error' ? 'alert' : 'status' }}" data-flash class="mb-4 flex items-start justify-between gap-3 rounded-md border px-4 py-3 text-sm {{ $classes }}">
            <p>{{ session($type) }}</p>
            <button type="button" class="font-bold leading-none" data-flash-dismiss aria-label="Dismiss">&times;</button>
        </div>
    @endif
@endforeach
