@if(session('success') || session('error') || session('warning') || session('info'))
<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show"
     x-transition:enter="transform ease-out duration-300 transition"
     x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
     x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
     class="pointer-events-auto fixed right-4 top-20 z-50 w-full max-w-sm overflow-hidden rounded-xl bg-white shadow-lg ring-1 ring-gray-900/5">
    <div class="p-4">
        <div class="flex items-start gap-3">
            @if(session('success'))
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-gray-900">Success</p>
                    <p class="mt-1 text-sm text-gray-500">{{ session('success') }}</p>
                </div>
            @elseif(session('error'))
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100">
                    <svg class="h-5 w-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-gray-900">Error</p>
                    <p class="mt-1 text-sm text-gray-500">{{ session('error') }}</p>
                </div>
            @elseif(session('warning'))
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-amber-100">
                    <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-gray-900">Warning</p>
                    <p class="mt-1 text-sm text-gray-500">{{ session('warning') }}</p>
                </div>
            @elseif(session('info'))
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100">
                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-sm font-semibold text-gray-900">Info</p>
                    <p class="mt-1 text-sm text-gray-500">{{ session('info') }}</p>
                </div>
            @endif
            <button @click="show = false" class="shrink-0 rounded-md text-gray-400 hover:text-gray-500 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
</div>
@endif
