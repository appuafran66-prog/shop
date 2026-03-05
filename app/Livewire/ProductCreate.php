<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Domains\Product\Services\ProductService;
use App\Domains\Product\Models\Category;
use App\Domains\Product\Models\Product;
use Illuminate\Support\Str;

class ProductCreate extends Component
{
    use WithPagination;

    public $name;
    public $description;
    public $base_price = 0;
    public $category_id;
    public $variants = [];
    public $search = '';

    protected $queryString = ['search'];

    public function mount()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->base_price = 0;
        $this->category_id = null;
        $this->variants = [
            ['sku' => '', 'price' => 0, 'stock' => 0, 'attributes' => []]
        ];
    }

    public function addVariant()
    {
        $this->variants[] = ['sku' => '', 'price' => 0, 'stock' => 0, 'attributes' => []];
    }

    public function removeVariant($index)
    {
        unset($this->variants[$index]);
        $this->variants = array_values($this->variants);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function save(ProductService $service)
    {
        $this->validate([
            'name' => 'required|string|min:2',
            'base_price' => 'nullable|numeric|min:0',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'nullable|integer|min:0',
        ]);

        $product = $service->create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'base_price' => $this->base_price ?? 0,
            'category_id' => $this->category_id,
            'variants' => $this->variants,
            'created_by' => auth()->id(),
        ]);

        $this->resetForm();
        $this->dispatch('product-created');

        session()->flash('success', 'Product "' . $product->name . '" created successfully!');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->variants()->delete();
        $product->delete();

        session()->flash('success', 'Product deleted successfully!');
    }

    public function render()
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with('variants', 'category')->orderBy('created_at', 'desc');

        if (!empty($this->search)) {
            $query->where(function($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                  ->orWhere('sku', 'like', '%'.$this->search.'%');
            });
        }

        $products = $query->paginate(10);

        return view('livewire.product-create', compact('categories', 'products'));
    }
}
