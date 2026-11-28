{{--
    Consistent status pill for bookings (and cars).
    Usage: <x-status-badge :status="$booking->status" />
--}}
@props(['status' => 'pending'])

@php
    $status = strtolower($status ?? 'pending');

    $styles = [
        // Booking statuses
        'pending'     => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500'],
        'approved'    => ['bg-blue-50 text-blue-700 border-blue-200', 'bg-blue-500'],
        'completed'   => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
        'rejected'    => ['bg-red-50 text-red-700 border-red-200', 'bg-red-500'],
        'cancelled'   => ['bg-slate-100 text-slate-600 border-slate-200', 'bg-slate-400'],
        // Car statuses
        'available'   => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500'],
        'rented'      => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500'],
        'maintenance' => ['bg-slate-100 text-slate-600 border-slate-200', 'bg-slate-400'],
    ];

    [$pill, $dot] = $styles[$status] ?? $styles['cancelled'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-3 py-1 text-xs font-semibold $pill"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}" aria-hidden="true"></span>
    {{ ucfirst($status) }}
</span>
