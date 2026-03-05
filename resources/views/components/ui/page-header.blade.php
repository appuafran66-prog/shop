@props(['title', 'description' => null, 'breadcrumbs' => null])

<div class="mb-8">
    @if($breadcrumbs)
        <div class="mb-3">
            <x-ui.breadcrumb :items="$breadcrumbs" />
        </div>
    @endif
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $title }}</h1>
            @if($description)
                <p class="mt-1 text-sm text-gray-500">{{ $description }}</p>
            @endif
        </div>
        @if(isset($actions))
            <div class="flex items-center gap-3">
                {{ $actions }}
            </div>
        @endif
    </div>
</div>
