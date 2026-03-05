<div>
    {{-- Page Header --}}
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Customers</h1>
                <p class="mt-1 text-sm text-gray-500">Manage your customer database</p>
            </div>
            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center gap-x-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-all duration-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add Customer
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        {{-- Total Customers --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Customers</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalCustomers }}</p>
                    <div class="mt-2 flex items-center gap-1">
                        <span class="inline-flex items-center gap-0.5 text-xs font-semibold text-emerald-600">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                            +12%
                        </span>
                        <span class="text-xs text-gray-400">from last month</span>
                    </div>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-blue-50">
                    <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Average Spent --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Average Spent</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">${{ number_format($averageSpent, 2) }}</p>
                    <div class="mt-2 flex items-center gap-1">
                        <span class="inline-flex items-center gap-0.5 text-xs font-semibold text-emerald-600">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/></svg>
                            +8%
                        </span>
                        <span class="text-xs text-gray-400">from last month</span>
                    </div>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Loyalty Members --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Loyalty Members</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $loyaltyMembers }}</p>
                    <div class="mt-2 flex items-center gap-1">
                        @php $loyaltyPct = $totalCustomers > 0 ? round(($loyaltyMembers / $totalCustomers) * 100) : 0; @endphp
                        <span class="inline-flex items-center text-xs font-semibold text-purple-600">{{ $loyaltyPct }}%</span>
                        <span class="text-xs text-gray-400">of customers</span>
                    </div>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-purple-50">
                    <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Premium Customers --}}
        <div class="relative overflow-hidden rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Premium Customers</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $premiumCustomers }}</p>
                    <div class="mt-2 flex items-center gap-1">
                        <span class="inline-flex items-center text-xs font-semibold text-amber-600">Gold & Platinum</span>
                        <span class="text-xs text-gray-400">tier</span>
                    </div>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-50">
                    <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Search & Tier Filter --}}
    <div class="mb-6 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            {{-- Search --}}
            <div class="relative w-full sm:max-w-sm">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search customers..."
                       class="block w-full rounded-xl border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:bg-white focus:ring-indigo-500 transition-colors"/>
            </div>

            {{-- Tier Tabs --}}
            <div class="flex items-center gap-1 rounded-xl bg-gray-100 p-1">
                <button type="button" wire:click="filterByTier('')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition-all duration-200 {{ !$tierFilter ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    All <span class="ml-1 text-gray-400">({{ $tierCounts['all'] }})</span>
                </button>
                <button type="button" wire:click="filterByTier('bronze')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $tierFilter === 'bronze' ? 'bg-white text-amber-700 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Bronze <span class="ml-1 text-gray-400">({{ $tierCounts['bronze'] }})</span>
                </button>
                <button type="button" wire:click="filterByTier('silver')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $tierFilter === 'silver' ? 'bg-white text-gray-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Silver <span class="ml-1 text-gray-400">({{ $tierCounts['silver'] }})</span>
                </button>
                <button type="button" wire:click="filterByTier('gold')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $tierFilter === 'gold' ? 'bg-white text-yellow-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Gold <span class="ml-1 text-gray-400">({{ $tierCounts['gold'] }})</span>
                </button>
                <button type="button" wire:click="filterByTier('platinum')"
                        class="rounded-lg px-4 py-2 text-xs font-semibold transition-all duration-200 {{ $tierFilter === 'platinum' ? 'bg-white text-violet-600 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
                    Platinum <span class="ml-1 text-gray-400">({{ $tierCounts['platinum'] }})</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Customer List --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-gray-100">
        <div class="border-b border-gray-100 px-6 py-4">
            <h2 class="text-base font-semibold text-gray-900">Customer List</h2>
        </div>

        @if($customers->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead>
                        <tr class="bg-gray-50/60">
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Customer</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Contact</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Tier</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Total Spent</th>
                            <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Orders</th>
                            <th class="px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Loyalty Points</th>
                            <th class="px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Last Visit</th>
                            <th class="px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 bg-white">
                        @foreach($customers as $c)
                            <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                                {{-- Customer --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @php
                                            $avatarColors = [
                                                'bronze' => 'bg-amber-100 text-amber-700',
                                                'silver' => 'bg-gray-100 text-gray-700',
                                                'gold' => 'bg-yellow-100 text-yellow-700',
                                                'platinum' => 'bg-violet-100 text-violet-700',
                                            ];
                                            $color = $avatarColors[$c->tier] ?? 'bg-indigo-100 text-indigo-700';
                                        @endphp
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $color }} text-sm font-bold">
                                            {{ strtoupper(substr($c->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $c->name }}</p>
                                            <p class="text-xs text-gray-400">Member since {{ $c->created_at->format('M Y') }}</p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Contact --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div>
                                        <p class="text-sm text-gray-700">{{ $c->email }}</p>
                                        <p class="text-xs text-gray-400">{{ $c->phone ?? '—' }}</p>
                                    </div>
                                </td>

                                {{-- Tier Badge --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    @php
                                        $tierStyles = [
                                            'bronze' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                            'silver' => 'bg-gray-50 text-gray-600 ring-gray-200',
                                            'gold' => 'bg-yellow-50 text-yellow-700 ring-yellow-200',
                                            'platinum' => 'bg-violet-50 text-violet-700 ring-violet-200',
                                        ];
                                        $tierStyle = $tierStyles[$c->tier] ?? 'bg-gray-50 text-gray-600 ring-gray-200';
                                    @endphp
                                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $tierStyle }}">
                                        @if($c->tier === 'gold' || $c->tier === 'platinum')
                                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                                        @endif
                                        {{ ucfirst($c->tier) }}
                                    </span>
                                </td>

                                {{-- Total Spent --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <span class="text-sm font-semibold text-gray-900">${{ number_format($c->total_spent, 2) }}</span>
                                </td>

                                {{-- Orders --}}
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <span class="text-sm font-medium text-gray-700">{{ $c->total_orders }}</span>
                                </td>

                                {{-- Loyalty Points --}}
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1 text-sm font-medium text-gray-700">
                                        <svg class="h-4 w-4 text-orange-500" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12.356 2.082a.75.75 0 00-1.212 0C9.595 4.146 7.3 7.894 7.3 10.55c0 2.757 2.107 4.95 4.7 4.95s4.7-2.193 4.7-4.95c0-2.656-2.295-6.404-3.844-8.468z"/>
                                            <path d="M9.002 16.8c-.538-.402-1.4-.336-1.93.148l-.244.223C5.674 18.222 5 19.1 5 20.25c0 .966.784 1.75 1.75 1.75h10.5A1.75 1.75 0 0019 20.25c0-1.15-.674-2.028-1.828-3.078l-.244-.224c-.53-.484-1.392-.55-1.93-.148A5.42 5.42 0 0112 17.75a5.42 5.42 0 01-2.998-.95z"/>
                                        </svg>
                                        {{ $c->loyalty_points }}
                                    </span>
                                </td>

                                {{-- Last Visit --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="text-sm text-gray-500">{{ $c->last_visit_at ? $c->last_visit_at->diffForHumans() : '—' }}</span>
                                </td>

                                {{-- Actions --}}
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('customers.edit', ['customer' => $c->id]) }}"
                                           class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-indigo-600 transition-colors" title="Edit">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('customers.show', ['customer' => $c->id]) }}"
                                           class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-indigo-600 transition-colors" title="View">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $customers->links() }}
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
                <h3 class="mt-4 text-sm font-semibold text-gray-900">No customers found</h3>
                <p class="mt-1 text-sm text-gray-500">
                    @if($search || $tierFilter)
                        Try adjusting your search or filter.
                    @else
                        Get started by adding your first customer.
                    @endif
                </p>
                @if(!$search && !$tierFilter)
                    <div class="mt-6">
                        <a href="{{ route('customers.create') }}"
                           class="inline-flex items-center gap-x-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Customer
                        </a>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
