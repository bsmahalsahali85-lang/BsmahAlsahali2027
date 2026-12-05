@props(['status'])

@php
    $classes = match ($status) {
        'borrowed' => 'bg-amber-100 text-amber-800',
        'returned' => 'bg-emerald-100 text-emerald-800',
        'available' => 'bg-emerald-100 text-emerald-800',
        'unavailable' => 'bg-rose-100 text-rose-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {$classes}"]) }}>
    {{ $status }}
</span>
