<?php

namespace App\Livewire;

use Livewire\Component;
use App\Domains\POS\Models\Order;
use App\Domains\Product\Models\Product;
use App\Domains\Customer\Models\Customer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardIndex extends Component
{
    public $todaysSales = 0;
    public $yesterdaySales = 0;
    public $salesGrowth = 0;
    
    public $todayTransactions = 0;
    public $yesterdayTransactions = 0;
    public $transactionsGrowth = 0;
    
    public $totalProducts = 0;
    public $yesterdayProducts = 0;
    public $productsDifference = 0;
    
    public $totalCustomers = 0;
    public $lastMonthCustomers = 0;
    public $customersGrowth = 0;
    
    public $recentSales = [];
    public $lowStockProducts = [];

    public function mount()
    {
        $this->calculateStats();
        $this->loadRecentSales();
        $this->loadLowStockProducts();
    }

    public function calculateStats()
    {
        // Today's Sales
        $this->todaysSales = Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        
        $this->yesterdaySales = Order::whereDate('created_at', Carbon::yesterday())
            ->where('status', '!=', 'cancelled')
            ->sum('total');
        
        if ($this->yesterdaySales > 0) {
            $this->salesGrowth = (($this->todaysSales - $this->yesterdaySales) / $this->yesterdaySales) * 100;
        }

        // Transactions
        $this->todayTransactions = Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'cancelled')
            ->count();
        
        $this->yesterdayTransactions = Order::whereDate('created_at', Carbon::yesterday())
            ->where('status', '!=', 'cancelled')
            ->count();
        
        if ($this->yesterdayTransactions > 0) {
            $this->transactionsGrowth = (($this->todayTransactions - $this->yesterdayTransactions) / $this->yesterdayTransactions) * 100;
        }

        // Total Products
        $this->totalProducts = Product::count();
        $this->yesterdayProducts = Product::whereDate('created_at', '<=', Carbon::yesterday())->count();
        $this->productsDifference = $this->yesterdayProducts - $this->totalProducts;

        // Customers
        $this->totalCustomers = Customer::count();
        $this->lastMonthCustomers = Customer::whereDate('created_at', '<=', Carbon::now()->subMonth())->count();
        
        if ($this->lastMonthCustomers > 0) {
            $this->customersGrowth = (($this->totalCustomers - $this->lastMonthCustomers) / $this->lastMonthCustomers) * 100;
        }
    }

    public function loadRecentSales()
    {
        $this->recentSales = Order::with(['customer', 'customerGuest'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($order) {
                $customerName = 'Guest Customer';
                if ($order->customer) {
                    $customerName = $order->customer->name;
                } elseif ($order->customerGuest) {
                    $customerName = $order->customerGuest->name;
                }
                
                return [
                    'id' => $order->id,
                    'customer_name' => $customerName,
                    'amount' => $order->total,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'time' => $order->created_at->format('g:i A'),
                ];
            })
            ->toArray();
    }

    public function loadLowStockProducts()
    {
        $this->lowStockProducts = Product::where('stock', '<', 10)
            ->where('stock', '>', 0)
            ->orderBy('stock', 'asc')
            ->take(4)
            ->get()
            ->map(function ($product) {
                $percentage = ($product->stock / 10) * 100;
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'stock' => $product->stock,
                    'percentage' => round($percentage),
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('livewire.dashboard-index');
    }
}
