<?php
namespace App\Livewire;

use Livewire\Component;
use App\Domains\Settings\Models\Setting;

class SystemSettings extends Component
{
    public $store_name;
    public $currency;
    public $tax_rate;

    public function mount()
    {
        $settings = Setting::getValue('store', ['store_name' => config('app.name'), 'currency' => 'USD', 'tax_rate' => 5]);
        $this->store_name = $settings['store_name'] ?? config('app.name');
        $this->currency = $settings['currency'] ?? 'USD';
        $this->tax_rate = $settings['tax_rate'] ?? 5;
    }

    public function save()
    {
        Setting::setValue('store', [
            'store_name' => $this->store_name,
            'currency'   => $this->currency,
            'tax_rate'   => $this->tax_rate,
        ]);

        \App\Services\ActivityLogger::sensitive(auth()->user(), 'settings.updated', null, [
            'store_name' => $this->store_name,
            'currency'   => $this->currency,
            'tax_rate'   => $this->tax_rate,
        ]);

        session()->flash('success', 'Settings saved');
    }

    public function render()
    {
        return view('livewire.system-settings');
    }
}
