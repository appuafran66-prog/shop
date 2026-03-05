<div>
    <x-ui.page-header title="Vendor Dashboard" description="Track your commissions and earnings." />

    {{-- Stats --}}
    <div class="mb-8">
        <x-ui.stat-card
            title="Total Commission Earned"
            :value="'$' . number_format($total, 2)"
            color="green"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        />
    </div>

    {{-- Recent Earnings --}}
    <x-ui.card title="Recent Earnings" description="Your latest commission payments" :noPadding="true">
        @if($earnings && $earnings->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Order</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Commission</th>
                            <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($earnings as $e)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="text-sm font-medium text-gray-900">{{ $e->order->order_number ?? '—' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <span class="text-sm font-semibold text-emerald-600">${{ number_format($e->commission_amount, 2) }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <x-ui.badge :status="$e->payout_status" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $e->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-ui.empty-state title="No earnings yet" description="Start selling to earn commissions." />
        @endif
    </x-ui.card>
</div>
