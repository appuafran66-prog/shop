@props(['href', 'icon' => null, 'active' => false, 'badge' => null])

@php
$classes = $active
    ? 'group flex items-center gap-x-3 rounded-lg bg-indigo-50 px-3 py-2.5 text-sm font-semibold text-indigo-600 transition-all duration-150'
    : 'group flex items-center gap-x-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 hover:text-indigo-600 transition-all duration-150';
$iconClasses = $active
    ? 'text-indigo-600'
    : 'text-gray-400 group-hover:text-indigo-600';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <span class="flex h-5 w-5 shrink-0 items-center justify-center {{ $iconClasses }}">{!! $icon !!}</span>
    @endif
    <span class="flex-1">{{ $slot }}</span>
    @if($badge)
        <span class="ml-auto flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-indigo-100 px-1.5 text-xs font-semibold text-indigo-600">{{ $badge }}</span>
    @endif
</a>
