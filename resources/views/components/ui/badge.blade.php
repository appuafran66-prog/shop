@props(['status'])

@php
$styles = match(strtolower($status)) {
    'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
    'processing', 'in_progress' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
    'completed', 'delivered', 'approved', 'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
    'shipped', 'dispatched' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
    'cancelled', 'rejected', 'failed' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
    'refunded', 'returned' => 'bg-gray-50 text-gray-700 ring-gray-600/20',
    default => 'bg-gray-50 text-gray-700 ring-gray-600/20',
};

$dot = match(strtolower($status)) {
    'pending' => 'bg-amber-500',
    'processing', 'in_progress' => 'bg-blue-500',
    'completed', 'delivered', 'approved', 'paid' => 'bg-emerald-500',
    'shipped', 'dispatched' => 'bg-indigo-500',
    'cancelled', 'rejected', 'failed' => 'bg-rose-500',
    default => 'bg-gray-500',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-x-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset $styles"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ ucfirst(str_replace('_', ' ', $status)) }}
</span>
