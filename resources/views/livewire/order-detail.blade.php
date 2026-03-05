<div>
    <x-ui.page-header title="Order {{ $order->order_number }}"
        :breadcrumbs="[['label' => 'Orders', 'url' => route('orders.index')], ['label' => $order->order_number]]">
        <x-slot:actions>
            <x-ui.badge :status="$order->status" />
        </x-slot:actions>
    </x-ui.page-header>

    {{-- Order Summary Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
        <x-ui.stat-card title="Subtotal" :value="'$' . number_format($order->subtotal, 2)" color="blue"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>' />
        <x-ui.stat-card title="Tax" :value="'$' . number_format($order->tax, 2)" color="amber"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0c1.1.128 1.907 1.077 1.907 2.185zM9.75 9h.008v.008H9.75V9zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 4.5h.008v.008h-.008V13.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>' />
        <x-ui.stat-card title="Total" :value="'$' . number_format($order->total, 2)" color="green"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' />
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Order Items --}}
        <div class="lg:col-span-2">
            <x-ui.card title="Order Items" :noPadding="true">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Product</th>
                                <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Qty</th>
                                <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Price</th>
                                <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100">
                                                <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">{{ $item->variant->product->name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center text-sm text-gray-600">{{ $item->quantity }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm text-gray-600">${{ number_format($item->price, 2) }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-gray-900">${{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ui.card>
        </div>

        {{-- Payments & Status --}}
        <div class="space-y-6">
            {{-- Payments --}}
            <x-ui.card title="Payments" :noPadding="true">
                @if($order->payments->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($order->payments as $p)
                            <div class="flex items-center justify-between px-6 py-3.5">
                                <div>
                                    <p class="text-sm font-medium text-gray-900 capitalize">{{ $p->method }}</p>
                                    @if($p->reference)
                                        <p class="text-xs text-gray-500">Ref: {{ $p->reference }}</p>
                                    @endif
                                </div>
                                <span class="text-sm font-semibold text-gray-900">${{ number_format($p->amount, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="px-6 py-8 text-center text-sm text-gray-500">No payments recorded</div>
                @endif
            </x-ui.card>

            {{-- Status Updater --}}
            <x-ui.card title="Update Status">
                @livewire('order-status-updater', ['orderId' => $order->id])
            </x-ui.card>
        </div>
    </div>
</div>
