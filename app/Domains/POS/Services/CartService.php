<?php
namespace App\Domains\POS\Services;

use App\Domains\Product\Models\ProductVariant;

class CartService
{
    protected array $cart = [];
    protected float $taxRate = 0.05; // default 5%

    public function setTaxRate(float $rate): void
    {
        $this->taxRate = $rate;
    }

    public function add(ProductVariant $variant, int $quantity = 1): void
    {
        $id = $variant->id;
        if (!isset($this->cart[$id])) {
            $this->cart[$id] = [
                'variant' => $variant,
                'quantity' => 0,
                'price' => (float)$variant->price,
            ];
        }

        $this->cart[$id]['quantity'] += $quantity;
    }

    public function updateQuantity(int $variantId, int $quantity): void
    {
        if (isset($this->cart[$variantId])) {
            $this->cart[$variantId]['quantity'] = max(0, $quantity);
            if ($this->cart[$variantId]['quantity'] === 0) {
                unset($this->cart[$variantId]);
            }
        }
    }

    public function remove(int $variantId): void
    {
        unset($this->cart[$variantId]);
    }

    public function clear(): void
    {
        $this->cart = [];
    }

    public function items(): array
    {
        return $this->cart;
    }

    public function subtotal(): float
    {
        return array_reduce($this->cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0.0);
    }

    public function tax(float $subtotal = null): float
    {
        $subtotal = $subtotal ?? $this->subtotal();
        return round($subtotal * $this->taxRate, 2);
    }

    public function total(float $discount = 0.0): float
    {
        $sub = $this->subtotal();
        $tax = $this->tax($sub - $discount);
        return round($sub - $discount + $tax, 2);
    }
}
