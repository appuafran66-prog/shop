<?php
namespace App\Domains\Admin;

use App\Domains\POS\Models\Order;
use App\Domains\POS\Models\OrderItem;
use App\Domains\Vendor\Models\VendorEarning;
use Illuminate\Support\Facades\DB;

class AdminService
{
    public function totalSales()
    {
        return Order::sum('total');
    }

    public function ordersToday()
    {
        return Order::whereDate('created_at', now()->toDateString())->count();
    }

    public function topProducts($limit = 5)
    {
        return OrderItem::select('product_variant_id', DB::raw('SUM(quantity) as qty_sold'), DB::raw('SUM(total) as revenue'))
            ->groupBy('product_variant_id')
            ->orderByDesc('qty_sold')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $variant = \App\Domains\Product\Models\ProductVariant::with('product')->find($row->product_variant_id);
                return [
                    'variant' => $variant,
                    'qty_sold' => $row->qty_sold,
                    'revenue' => $row->revenue,
                ];
            });
    }

    public function vendorPerformance($limit = 10)
    {
        return VendorEarning::select('vendor_id', DB::raw('SUM(commission_amount) as total_commission'), DB::raw('COUNT(*) as orders_count'))
            ->groupBy('vendor_id')
            ->orderByDesc('total_commission')
            ->limit($limit)
            ->get()
            ->map(function ($r) {
                $vendor = \App\Domains\Vendor\Models\Vendor::with('user')->find($r->vendor_id);
                return ['vendor' => $vendor, 'total_commission' => $r->total_commission, 'orders_count' => $r->orders_count];
            });
    }

    public function recentActivity($limit = 20)
    {
        return Order::with('items')->latest()->limit($limit)->get();
    }
}
