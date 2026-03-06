<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsIndex extends Component
{
    use WithPagination;

    public $dateFrom;
    public $dateTo;
    public $reportType = 'sales';
    
    public $totalSales = 0;
    public $totalOrders = 0;
    public $avgOrderValue = 0;
    public $topProducts = [];
    public $stats = [];
    public $paymentMethods = [];
    public $salesData = ['labels' => [], 'totals' => []];

    public function mount()
    {
        $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = Carbon::now()->format('Y-m-d');
        $this->loadReport();
    }

    public function loadReport()
    {
        $query = Order::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->where('status', '!=', 'cancelled');

        $this->totalSales = $query->sum('total');
        $this->totalOrders = $query->count();
        $this->avgOrderValue = $this->totalOrders > 0 ? $this->totalSales / $this->totalOrders : 0;

        // Top products (by quantity & revenue)
        $top = DB::table('order_items')
            ->join('product_variants', 'order_items.product_variant_id', '=', 'product_variants.id')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->whereBetween('order_items.created_at', [$this->dateFrom, $this->dateTo])
            ->select('products.id', 'products.name', DB::raw('SUM(order_items.quantity) as qty'), DB::raw('SUM(order_items.total) as revenue'))
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        $this->topProducts = $top->map(function ($row) {
            return [
                'name' => $row->name,
                'qty' => (int) $row->qty,
                'revenue' => (float) $row->revenue,
            ];
        })->toArray();

        // Summary stats and growth vs previous period
        $from = Carbon::parse($this->dateFrom);
        $to = Carbon::parse($this->dateTo)->endOfDay();
        $days = $from->diffInDays($to) + 1;

        $prevTo = $from->copy()->subDay();
        $prevFrom = $prevTo->copy()->subDays($days - 1)->startOfDay();

        $prevQuery = Order::whereBetween('created_at', [$prevFrom->format('Y-m-d'), $prevTo->format('Y-m-d')])
            ->where('status', '!=', 'cancelled');

        $prevSales = $prevQuery->sum('total');
        $prevOrders = $prevQuery->count();
        $prevAvg = $prevOrders > 0 ? $prevSales / $prevOrders : 0;

        $customersCount = \App\Models\Customer::whereBetween('created_at', [$this->dateFrom, $this->dateTo])->count();
        $prevCustomersCount = \App\Models\Customer::whereBetween('created_at', [$prevFrom->format('Y-m-d'), $prevTo->format('Y-m-d')])->count();

        $this->stats = [
            'revenue' => (float) $this->totalSales,
            'revenueGrowth' => $prevSales > 0 ? (($this->totalSales - $prevSales) / max(1, $prevSales)) * 100 : 0,
            'orders' => (int) $this->totalOrders,
            'ordersGrowth' => $prevOrders > 0 ? (($this->totalOrders - $prevOrders) / max(1, $prevOrders)) * 100 : 0,
            'customers' => (int) $customersCount,
            'customersGrowth' => $prevCustomersCount > 0 ? (($customersCount - $prevCustomersCount) / max(1, $prevCustomersCount)) * 100 : 0,
            'avgOrderValue' => (float) $this->avgOrderValue,
            'avgOrderGrowth' => $prevAvg > 0 ? (($this->avgOrderValue - $prevAvg) / max(1, $prevAvg)) * 100 : 0,
        ];

        // Payment methods breakdown for the period
        $this->paymentMethods = DB::table('payments')
            ->select('method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->groupBy('method')
            ->get();

        // Daily sales data for chart
        $dailySales = DB::table('orders')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total) as revenue'))
            ->whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->where('status', '!=', 'cancelled')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $totals = [];
        
        // Fill in all days in the range (including days with zero sales)
        $currentDate = Carbon::parse($this->dateFrom);
        $endDate = Carbon::parse($this->dateTo);
        
        $salesByDate = $dailySales->keyBy('date');
        
        while ($currentDate->lte($endDate)) {
            $dateKey = $currentDate->format('Y-m-d');
            $labels[] = $currentDate->format('M d');
            $totals[] = isset($salesByDate[$dateKey]) ? (float) $salesByDate[$dateKey]->revenue : 0;
            $currentDate->addDay();
        }

        $this->salesData = [
            'labels' => $labels,
            'totals' => $totals,
        ];
    }

    public function updatedDateFrom()
    {
        $this->loadReport();
    }

    public function updatedDateTo()
    {
        $this->loadReport();
    }

    public function render()
    {
        return view('livewire.reports-index');
    }
}
