<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Domains\Product\Models\Product;

class ProductIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with('variants')->orderBy('created_at', 'desc');

        if (!empty($this->search)) {
            $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('sku', 'like', '%'.$this->search.'%');
        }

        $products = $query->paginate($this->perPage);

        return view('livewire.product-index', compact('products'));
    }
}
