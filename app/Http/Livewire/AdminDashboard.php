<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\Admin\AdminService;

class AdminDashboard extends Component
{
    public $totalSales;
    public $ordersToday;
    public $topProducts = [];
    public $vendorPerformance = [];
    public $recentActivity = [];

    public function mount(AdminService $svc)
    {
        $this->totalSales = $svc->totalSales();
        $this->ordersToday = $svc->ordersToday();

        // Convert to plain arrays for Livewire serialization
        $this->topProducts = $svc->topProducts()->map(function ($item) {
            return [
                'name' => $item['variant']->product->name ?? '—',
                'sku' => $item['variant']->sku ?? '—',
                'qty_sold' => $item['qty_sold'],
                'revenue' => $item['revenue'],
            ];
        })->toArray();

        $this->vendorPerformance = $svc->vendorPerformance()->map(function ($item) {
            return [
                'vendor_name' => $item['vendor']->user->name ?? '—',
                'total_commission' => $item['total_commission'],
                'orders_count' => $item['orders_count'],
            ];
        })->toArray();

        $this->recentActivity = $svc->recentActivity()->map(function ($order) {
            return [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'total' => $order->total,
            ];
        })->toArray();
    }

    public function render()
    {
        return view('livewire.admin-dashboard');
    }
}
