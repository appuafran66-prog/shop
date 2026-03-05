<div>
    <x-ui.page-header title="Admin Dashboard" description="Overview of your store performance and activity." />

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <x-ui.stat-card
            title="Total Sales"
            :value="'$' . number_format($totalSales, 2)"
            color="green"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
        />
        <x-ui.stat-card
            title="Orders Today"
            :value="(string)$ordersToday"
            color="blue"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>'
        />
        <x-ui.stat-card
            title="Top Products"
            :value="(string)count($topProducts)"
            color="purple"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>'
        />
        <x-ui.stat-card
            title="Active Vendors"
            :value="(string)count($vendorPerformance)"
            color="amber"
            icon='<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72"/></svg>'
        />
    </div>

    {{-- Content Grid --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 mb-8">
        {{-- Top Products --}}
        <x-ui.card title="Top Products" description="Best selling products by quantity" :noPadding="true">
            @if(count($topProducts) > 0)
                <div class="divide-y divide-gray-100">
                    @foreach($topProducts as $index => $p)
                        <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-sm font-bold text-indigo-600">
                                #{{ $index + 1 }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-900">{{ $p['name'] }}</p>
                                <p class="text-sm text-gray-500">{{ $p['qty_sold'] }} units sold</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900">${{ number_format($p['revenue'], 2) }}</p>
                                <p class="text-xs text-gray-500">revenue</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-ui.empty-state title="No products yet" description="Sales data will appear here once orders are processed." />
            @endif
        </x-ui.card>

        {{-- Vendor Performance --}}
        <x-ui.card title="Vendor Performance" description="Commission earnings by vendor" :noPadding="true">
            @if(count($vendorPerformance) > 0)
                <div class="divide-y divide-gray-100">
                    @foreach($vendorPerformance as $v)
                        <div class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-50">
                                <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-gray-900">{{ $v['vendor_name'] }}</p>
                                <p class="text-sm text-gray-500">{{ $v['orders_count'] }} orders</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-emerald-600">${{ number_format($v['total_commission'], 2) }}</p>
                                <p class="text-xs text-gray-500">commission</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-ui.empty-state title="No vendor data" description="Vendor performance data will appear once vendors are active." />
            @endif
        </x-ui.card>
    </div>

    {{-- Recent Activity --}}
    <x-ui.card title="Recent Activity" description="Latest orders across the platform" :noPadding="true">
        @if(count($recentActivity) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($recentActivity as $o)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="text-sm font-medium text-gray-900">{{ $o['order_number'] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <x-ui.badge :status="$o['status']" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-semibold text-gray-900">
                                    ${{ number_format($o['total'], 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-ui.empty-state title="No recent activity" description="Orders will show up here as they come in." />
        @endif
    </x-ui.card>

    {{-- System Settings Section --}}
    <div class="mt-8">
        @livewire('system-settings')
    </div>
</div>
