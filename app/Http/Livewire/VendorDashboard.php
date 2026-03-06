<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\Vendor\Models\Vendor;

class VendorDashboard extends Component
{
    public int $vendorId;

    public function mount()
    {
        $vendor = Vendor::where('user_id', auth()->user()->id)->firstOrFail();
        $this->vendorId = $vendor->id;
    }

    public function render()
    {
        $vendor = Vendor::with('earnings.order')->findOrFail($this->vendorId);
        $earnings = $vendor->earnings()->latest()->get();
        $total = $earnings->sum('commission_amount');
        return view('livewire.vendor-dashboard', compact('earnings', 'total'));
    }
}
