@props(['label' => null, 'for' => null, 'error' => null, 'required' => false, 'helpText' => null])

<div {{ $attributes->merge(['class' => 'space-y-1.5']) }}>
    @if($label)
        <label @if($for) for="{{ $for }}" @endif class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif
    {{ $slot }}
    @if($helpText)
        <p class="text-xs text-gray-500">{{ $helpText }}</p>
    @endif
    @if($error)
        <p class="text-sm text-rose-600">{{ $error }}</p>
    @endif
</div>
