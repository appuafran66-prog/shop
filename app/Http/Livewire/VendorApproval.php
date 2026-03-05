<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\Vendor\Models\Vendor;

class VendorApproval extends Component
{
    public function render()
    {
        $vendors = Vendor::where('status', 'pending')->with('user')->get();
        return view('livewire.vendor-approval', compact('vendors'));
    }

    public function approve($id)
    {
        $v = Vendor::findOrFail($id);
        $v->status = 'approved';
        $v->save();
        session()->flash('success', 'Vendor approved');
    }

    public function reject($id)
    {
        $v = Vendor::findOrFail($id);
        $v->status = 'rejected';
        $v->save();
        session()->flash('success', 'Vendor rejected');
    }
}
