<div class="h-[calc(100vh-8rem)]">
    <div class="flex h-full gap-6">
        {{-- Left: Product Browser --}}
        <div class="flex flex-1 flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            {{-- Search bar --}}
            <div class="border-b border-gray-100 p-4">
                <x-ui.search-input wireModel="search" placeholder="Search products or scan barcode..." />
            </div>

            {{-- Product Grid --}}
            <div class="flex-1 overflow-y-auto p-4">
                @if(count($variants) > 0)
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-4">
                        @foreach($variants as $v)
                            <button wire:click.prevent="addToCart({{ $v->id }})"
                                    class="group flex flex-col items-center rounded-xl border border-gray-200 bg-white p-4 text-center transition-all duration-150 hover:border-indigo-300 hover:shadow-md active:scale-95 active:bg-indigo-50">
                                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100 text-gray-400 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-gray-900 line-clamp-2">{{ $v->product->name }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $v->sku }}</p>
                                <p class="mt-2 text-lg font-bold text-indigo-600">${{ number_format($v->price, 2) }}</p>
                            </button>
                        @endforeach
                    </div>
                @else
                    <x-ui.empty-state title="No products found" description="Try adjusting your search terms." />
                @endif
            </div>
        </div>

        {{-- Right: Cart Panel --}}
        <div class="flex w-96 flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm xl:w-[420px]">
            {{-- Cart Header --}}
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                    <h3 class="text-base font-semibold text-gray-900">Cart</h3>
                </div>
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-600">
                    {{ count($cart) }} {{ count($cart) === 1 ? 'item' : 'items' }}
                </span>
            </div>

            {{-- Cart Items --}}
            <div class="flex-1 overflow-y-auto divide-y divide-gray-100">
                @forelse($cart as $i => $item)
                    <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition-colors">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-gray-900">{{ $item['product_name'] }}</p>
                            <p class="text-xs text-gray-500">{{ $item['sku'] }} &middot; ${{ number_format($item['price'], 2) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="number"
                                   value="{{ $item['quantity'] }}"
                                   wire:change="updateQuantity({{ $i }}, $event.target.value)"
                                   min="1"
                                   class="h-9 w-16 rounded-lg border-gray-300 text-center text-sm font-medium focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>
                        <p class="w-20 text-right text-sm font-semibold text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                        <p class="mt-3 text-sm text-gray-500">Cart is empty</p>
                        <p class="text-xs text-gray-400">Add products to get started</p>
                    </div>
                @endforelse
            </div>

            {{-- Cart Summary & Checkout --}}
            <div class="border-t border-gray-200 bg-gray-50 p-5">
                @php
                    $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
                    $taxAmount = round(($subtotal - $discount) * $taxRate, 2);
                    $grandTotal = round($subtotal - $discount + $taxAmount, 2);
                @endphp

                <div class="space-y-2">
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-medium">${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>Discount</span>
                        <div class="flex items-center gap-1">
                            <span class="text-gray-400">$</span>
                            <input wire:model="discount" type="number" step="0.01" min="0"
                                   class="h-7 w-20 rounded border-gray-300 text-right text-sm focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600">
                        <span>Tax ({{ $taxRate * 100 }}%)</span>
                        <span class="font-medium">${{ number_format($taxAmount, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-200 pt-3">
                        <span class="text-base font-bold text-gray-900">Total</span>
                        <span class="text-xl font-bold text-gray-900">${{ number_format($grandTotal, 2) }}</span>
                    </div>
                </div>

                {{-- Payment Buttons --}}
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button wire:click.prevent="addPayment('cash', {{ $grandTotal }})"
                            class="flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition-all hover:bg-emerald-500 active:scale-95">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                        Cash
                    </button>
                    <button wire:click.prevent="$dispatch('openPaymentModal')"
                            class="flex items-center justify-center gap-2 rounded-xl bg-white px-4 py-3 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 transition-all hover:bg-gray-50 active:scale-95">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                        Other
                    </button>
                </div>

                <button wire:click.prevent="checkout"
                        class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-bold text-white shadow-lg shadow-indigo-600/25 transition-all hover:bg-indigo-500 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed"
                        {{ count($cart) === 0 ? 'disabled' : '' }}>
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Complete Checkout
                </button>
            </div>
        </div>
    </div>
</div>
