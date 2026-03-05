<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\Customer\Models\Customer;

class CustomerProfile extends Component
{
    public Customer $customer;

    public $addresses = [];

    public function mount($customer)
    {
        $this->customer = Customer::with('addresses', 'orders.items.variant.product')->findOrFail($customer);
        $this->addresses = $this->customer->addresses->toArray();
    }

    public function addAddress()
    {
        $this->addresses[] = ['type' => 'shipping', 'address_line1' => '', 'city' => '', 'country' => ''];
    }

    public function saveAddresses()
    {
        foreach ($this->addresses as $addr) {
            if (isset($addr['id'])) {
                $a = \App\Domains\Customer\Models\Address::find($addr['id']);
                $a->update($addr);
            } else {
                $this->customer->addresses()->create($addr);
            }
        }

        $this->customer = $this->customer->fresh('addresses', 'orders.items.variant.product');
        session()->flash('success', 'Addresses saved');
    }

    public function render()
    {
        return view('livewire.customer-profile', ['customer' => $this->customer]);
    }
}
