@props(['title', 'value', 'icon' => null, 'trend' => null, 'trendUp' => true, 'color' => 'indigo'])

@php
$colorClasses = match($color) {
    'indigo' => 'bg-indigo-50 text-indigo-600',
    'green' => 'bg-emerald-50 text-emerald-600',
    'blue' => 'bg-blue-50 text-blue-600',
    'amber' => 'bg-amber-50 text-amber-600',
    'red' => 'bg-rose-50 text-rose-600',
    'purple' => 'bg-purple-50 text-purple-600',
    default => 'bg-indigo-50 text-indigo-600',
};
@endphp

<div class="relative overflow-hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-200 hover:shadow-md">
    <div class="flex items-start justify-between">
        <div class="space-y-2">
            <p class="text-sm font-medium text-gray-500">{{ $title }}</p>
            <p class="text-3xl font-bold tracking-tight text-gray-900">{{ $value }}</p>
            @if($trend)
                <div class="flex items-center gap-1 text-sm font-medium {{ $trendUp ? 'text-emerald-600' : 'text-rose-600' }}">
                    @if($trendUp)
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/></svg>
                    @endif
                    <span>{{ $trend }}</span>
                </div>
            @endif
        </div>
        @if($icon)
            <div class="flex h-12 w-12 items-center justify-center rounded-lg {{ $colorClasses }}">
                {!! $icon !!}
            </div>
        @endif
    </div>
    @if(isset($footer))
        <div class="mt-4 border-t border-gray-50 pt-3">
            {{ $footer }}
        </div>
    @endif
</div>
