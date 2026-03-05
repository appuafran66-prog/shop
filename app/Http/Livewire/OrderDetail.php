<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\POS\Models\Order as PosOrder;

class OrderDetail extends Component
{
    public PosOrder $order;

    public function mount($order)
    {
        $this->order = PosOrder::with('items.variant.product', 'payments')->findOrFail($order);
    }

    public function render()
    {
        return view('livewire.order-detail', ['order' => $this->order]);
    }
}
