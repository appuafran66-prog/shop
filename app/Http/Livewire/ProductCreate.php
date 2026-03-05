<?php
namespace App\Http\Livewire;

use Livewire\Component;
use App\Domains\Product\Services\ProductService;
use App\Domains\Product\Models\Category;
use Illuminate\Support\Str;

class ProductCreate extends Component
{
    public $name;
    public $description;
    public $base_price = 0;
    public $category_id;
    public $variants = [];

    public function mount()
    {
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

    public function save(ProductService $service)
    {
        $this->validate([
            'name' => 'required|string',
            'base_price' => 'nullable|numeric',
            'variants.*.price' => 'nullable|numeric',
            'variants.*.stock' => 'nullable|integer',
        ]);

        $product = $service->create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'base_price' => $this->base_price,
            'category_id' => $this->category_id,
            'variants' => $this->variants,
            'created_by' => auth()->id(),
        ]);

        session()->flash('success', 'Product created');

        return redirect()->route('products.index');
    }

    public function render()
    {
        $categories = Category::orderBy('name')->get();
        return view('livewire.product-create', compact('categories'));
    }
}
