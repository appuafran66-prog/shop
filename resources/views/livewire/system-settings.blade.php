<div>
    <x-ui.card title="System Settings" description="Configure your store's global settings.">
        <form wire:submit.prevent="save" class="max-w-lg space-y-5">
            <x-ui.form-group label="Store Name" for="store_name" :error="$errors->first('store_name')">
                <input wire:model="store_name" id="store_name" type="text" placeholder="My Store"
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
            </x-ui.form-group>

            <x-ui.form-group label="Currency" for="currency" :error="$errors->first('currency')">
                <input wire:model="currency" id="currency" type="text" placeholder="USD"
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
            </x-ui.form-group>

            <x-ui.form-group label="Tax Rate" for="tax_rate" helpText="Enter as a percentage (e.g. 10 for 10%)" :error="$errors->first('tax_rate')">
                <div class="relative">
                    <input wire:model="tax_rate" id="tax_rate" type="number" step="0.01" placeholder="0.00"
                        class="block w-full rounded-lg border-gray-300 pr-8 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" />
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                        <span class="text-gray-500 sm:text-sm">%</span>
                    </div>
                </div>
            </x-ui.form-group>

            <div class="border-t border-gray-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-x-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Settings
                </button>
            </div>
        </form>
    </x-ui.card>
</div>
