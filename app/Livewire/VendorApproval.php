<?php
namespace App\Livewire;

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

        \App\Services\ActivityLogger::sensitive(auth()->user(), 'vendor.approved', $v);

        session()->flash('success', 'Vendor approved');
    }

    public function reject($id)
    {
        $v = Vendor::findOrFail($id);
        $v->status = 'rejected';
        $v->save();

        \App\Services\ActivityLogger::sensitive(auth()->user(), 'vendor.rejected', $v);

        session()->flash('success', 'Vendor rejected');
    }
}
