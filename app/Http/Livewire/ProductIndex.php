<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;

class ProductIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;
    public $categoryFilter = '';

    protected $queryString = ['search', 'categoryFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function filterByCategory($categoryId)
    {
        $this->categoryFilter = $categoryId;
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with('variants', 'category')->orderBy('created_at', 'desc');

        if (!empty($this->search)) {
            $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('sku', 'like', '%'.$this->search.'%');
        }

        if (!empty($this->categoryFilter)) {
            $query->where('category_id', $this->categoryFilter);
        }

        $products = $query->paginate($this->perPage);

        // Calculate statistics
        $totalProducts = Product::count();
        $categories = Category::count();
        $lowStockItems = ProductVariant::where('stock', '<=', 10)->count();
        $totalValue = ProductVariant::selectRaw('SUM(stock * price) as total')->value('total') ?? 0;

        return view('livewire.product-index', [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'categories' => $categories,
            'lowStockItems' => $lowStockItems,
            'totalValue' => $totalValue,
        ]);
    }
}
