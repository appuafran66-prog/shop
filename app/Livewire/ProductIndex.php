<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Domains\Product\Models\Product;
use App\Domains\Product\Models\Category;
use Illuminate\Support\Facades\DB;

class ProductIndex extends Component
{
    use WithPagination;

    #[Url(except: '')]
    public $search = '';
    
    #[Url(except: '')]
    public $categoryFilter = '';
    
    public $perPage = 10;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filterByCategory(string $categoryId): void
    {
        $this->categoryFilter = $categoryId;
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with(['category'])->orderBy('created_at', 'desc');

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('sku', 'like', '%'.$this->search.'%')
                  ->orWhere('barcode', 'like', '%'.$this->search.'%')
                  ->orWhere('supplier', 'like', '%'.$this->search.'%');
            });
        }

        if (!empty($this->categoryFilter)) {
            $query->where('category_id', $this->categoryFilter);
        }

        $products = $query->paginate($this->perPage);

        // Calculate stats
        $totalProducts = Product::count();
        $categories = Category::count();
        $lowStockItems = Product::where('stock', '<', 10)->count();
        $totalValue = Product::sum(DB::raw('price * stock'));

        return view('livewire.product-index', [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'categories' => $categories,
            'lowStockItems' => $lowStockItems,
            'totalValue' => $totalValue,
            'allCategories' => Category::all(),
        ]);
    }
}
