<div>
    <x-ui.page-header title="Orders" description="Track and manage all customer orders." />

    <x-ui.card :noPadding="true">
        <x-slot:actions>
            <div class="w-80">
                <x-ui.search-input wireModel="search" placeholder="Search orders..." />
            </div>
        </x-slot:actions>

        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Order</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Subtotal</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Total</th>
                            <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Date</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <a href="{{ route('orders.show', ['order' => $order->id]) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-900 transition-colors">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-600">
                                    ${{ number_format($order->subtotal, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                    ${{ number_format($order->total, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <x-ui.badge :status="$order->status" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                    {{ $order->created_at->format('M d, Y h:i A') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <a href="{{ route('orders.show', ['order' => $order->id]) }}"
                                        class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-900 transition-colors">
                                        View
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 px-6 py-4">
                {{ $orders->links() }}
            </div>
        @else
            <x-ui.empty-state title="No orders yet" description="Orders will appear here once customers start making purchases." />
        @endif
    </x-ui.card>
</div>
