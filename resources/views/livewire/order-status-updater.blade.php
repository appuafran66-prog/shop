<div>
    <form wire:submit.prevent="changeStatus" class="flex items-end gap-3">
        <x-ui.form-group label="New Status" class="flex-1">
            <select wire:model="newStatus"
                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="">Select status</option>
                @foreach($available as $s)
                    <option value="{{ $s }}">{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </x-ui.form-group>
        <button type="submit"
            class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182"/></svg>
            Update
        </button>
    </form>

    @if($order->statusLogs()->count() > 0)
        <div class="mt-5">
            <h5 class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">Status History</h5>
            <div class="space-y-3">
                @foreach($order->statusLogs()->latest()->get() as $log)
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gray-100">
                            <svg class="h-3 w-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-gray-900">
                                <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $log->old_status)) }}</span>
                                <svg class="inline-block h-3 w-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                                <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $log->new_status)) }}</span>
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $log->created_at->format('M d, Y h:i A') }}
                                @if($log->changer)
                                    &middot; by {{ $log->changer->name }}
                                @endif
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
