<?php
namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Domains\Product\Models\ProductVariant;
use App\Domains\POS\Services\CartService;
use App\Domains\POS\Services\CheckoutService;

class PosTerminal extends Component
{
    use WithPagination;

    public $search = '';
    public $cart = [];
    public $discount = 0.0;
    public $taxRate = 0.05;
    public $payments = [];

    protected $queryString = ['search'];

    public function mount()
    {
        $this->cart = [];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function searchVariants()
    {
        $term = $this->search;
        return ProductVariant::with('product')
            ->where('sku', 'like', "%{$term}%")
            ->orWhereHas('product', function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%");
            })
            ->limit(20)
            ->get();
    }

    public function addToCart($variantId)
    {
        $variant = ProductVariant::with('product')->findOrFail($variantId);

        // find existing
        foreach ($this->cart as &$item) {
            if ($item['variant_id'] == $variant->id) {
                $item['quantity']++;
                return;
            }
        }

        $this->cart[] = [
            'variant_id' => $variant->id,
            'sku' => $variant->sku,
            'product_name' => $variant->product->name ?? 'Unknown',
            'price' => (float)$variant->price,
            'quantity' => 1,
        ];
    }

    public function updateQuantity($index, $qty)
    {
        $qty = max(0, (int)$qty);
        if ($qty === 0) {
            array_splice($this->cart, $index, 1);
            return;
        }
        $this->cart[$index]['quantity'] = $qty;
    }

    public function applyDiscount($amount)
    {
        $this->discount = max(0, (float)$amount);
    }

    public function addPayment($method, $amount, $reference = null)
    {
        $this->payments[] = ['method' => $method, 'amount' => (float)$amount, 'reference' => $reference];
    }

    public function checkout(CheckoutService $checkout)
    {
        // prepare cart items for service — resolve variant models from IDs
        $items = [];
        foreach ($this->cart as $c) {
            $variant = ProductVariant::findOrFail($c['variant_id']);
            $items[] = ['variant' => $variant, 'quantity' => $c['quantity'], 'price' => $c['price']];
        }

        $order = $checkout->checkout($items, null, null, $this->discount, $this->payments);

        $this->dispatch('receipt.generate', orderId: $order->id);
        $this->cart = [];
        $this->payments = [];
        $this->discount = 0.0;

        session()->flash('success', 'Order placed: '.$order->order_number);
    }

    public function render()
    {
        $variants = $this->search ? $this->searchVariants() : collect();
        return view('livewire.pos-terminal', compact('variants'));
    }
}
