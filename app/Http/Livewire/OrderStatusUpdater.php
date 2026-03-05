<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\POS\Models\Order as PosOrder;
use App\Domains\POS\Services\OrderService;

class OrderStatusUpdater extends Component
{
    public int $orderId;
    public PosOrder $order;
    public $available = [];
    public $newStatus;

    public function mount($orderId)
    {
        $this->orderId = $orderId;
        $this->order = PosOrder::findOrFail($orderId);
        $this->refreshAvailable();
    }

    public function refreshAvailable()
    {
        $service = app(OrderService::class);
        $this->available = $service->allowedNext($this->order->status);
    }

    public function changeStatus(OrderService $service)
    {
        $service->changeStatus($this->order, $this->newStatus);
        $this->order = $this->order->fresh();
        $this->refreshAvailable();
        session()->flash('success', 'Status updated');
    }

    public function render()
    {
        return view('livewire.order-status-updater', ['available' => $this->available]);
    }
}
