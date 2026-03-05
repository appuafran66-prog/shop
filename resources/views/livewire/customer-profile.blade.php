<div>
    <x-ui.page-header :title="$customer->name"
        :breadcrumbs="[['label' => 'Customers', 'url' => route('customers.index')], ['label' => $customer->name]]">
        <x-slot:actions>
            <a href="{{ route('customers.edit', ['customer' => $customer->id]) }}"
                class="inline-flex items-center gap-x-1.5 rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition-colors">
                <svg class="-ml-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                Edit Customer
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Customer Info --}}
        <div>
            <x-ui.card>
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-xl font-bold text-indigo-600">
                        {{ strtoupper(substr($customer->name, 0, 2)) }}
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900">{{ $customer->name }}</h3>
                    <div class="mt-2 space-y-1">
                        <p class="flex items-center justify-center gap-1.5 text-sm text-gray-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            {{ $customer->email }}
                        </p>
                        @if($customer->phone)
                            <p class="flex items-center justify-center gap-1.5 text-sm text-gray-500">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                {{ $customer->phone }}
                            </p>
                        @endif
                    </div>
                </div>
            </x-ui.card>
        </div>

        {{-- Addresses & Orders --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Addresses --}}
            <x-ui.card title="Addresses" description="Manage shipping and billing addresses.">
                <x-slot:actions>
                    <button type="button" wire:click.prevent="addAddress"
                        class="inline-flex items-center gap-x-1.5 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition-colors">
                        <svg class="-ml-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add
                    </button>
                </x-slot:actions>

                <form wire:submit.prevent="saveAddresses">
                    @if(count($addresses) > 0)
                        <div class="space-y-4">
                            @foreach($addresses as $i => $a)
                                <div class="rounded-lg border border-gray-200 bg-gray-50/50 p-5">
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <input type="hidden" wire:model="addresses.{{ $i }}.id" />
                                        <x-ui.form-group label="Type">
                                            <input wire:model="addresses.{{ $i }}.type" type="text" placeholder="e.g. Home, Office"
                                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                        </x-ui.form-group>
                                        <x-ui.form-group label="Address">
                                            <input wire:model="addresses.{{ $i }}.address_line1" type="text" placeholder="Street address"
                                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                        </x-ui.form-group>
                                        <x-ui.form-group label="City">
                                            <input wire:model="addresses.{{ $i }}.city" type="text" placeholder="City"
                                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                        </x-ui.form-group>
                                        <x-ui.form-group label="Country">
                                            <input wire:model="addresses.{{ $i }}.country" type="text" placeholder="Country"
                                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                                        </x-ui.form-group>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 flex justify-end">
                            <button type="submit"
                                class="inline-flex items-center gap-x-1.5 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Save Addresses
                            </button>
                        </div>
                    @else
                        <div class="rounded-lg border-2 border-dashed border-gray-200 p-8 text-center">
                            <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            <p class="mt-2 text-sm text-gray-500">No addresses yet</p>
                        </div>
                    @endif
                </form>
            </x-ui.card>

            {{-- Order History --}}
            <x-ui.card title="Order History" :noPadding="true">
                @if($customer->orders && $customer->orders->count() > 0)
                    <div class="divide-y divide-gray-100">
                        @foreach($customer->orders as $order)
                            <a href="{{ route('orders.show', ['order' => $order->id]) }}" class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors group">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100 group-hover:bg-indigo-50 transition-colors">
                                        <svg class="h-4 w-4 text-gray-500 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">{{ $order->order_number }}</p>
                                        <x-ui.badge :status="$order->status" />
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm font-semibold text-gray-900">${{ number_format($order->total, 2) }}</span>
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-ui.empty-state title="No orders" description="This customer hasn't placed any orders yet." />
                @endif
            </x-ui.card>
        </div>
    </div>
</div>
