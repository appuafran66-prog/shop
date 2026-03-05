<?php
namespace App\Domains\Product\Services;

use App\Domains\Product\Models\ProductVariant;
use App\Domains\Product\Models\InventoryLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventoryService
{
    protected int $lowStockThreshold = 5;

    public function decrementStock(ProductVariant $variant, int $quantity, $referenceId = null, string $changeType = 'sale') : ProductVariant
    {
        return DB::transaction(function () use ($variant, $quantity, $referenceId, $changeType) {
            if ($quantity <= 0) {
                throw new \InvalidArgumentException('Quantity must be greater than zero');
            }

            if ($variant->stock < $quantity) {
                throw new \RuntimeException('Insufficient stock');
            }

            $variant->decrement('stock', $quantity);

            InventoryLog::create([
                'product_variant_id' => $variant->id,
                'change_type' => $changeType,
                'quantity' => $quantity * -1,
                'reference_id' => $referenceId,
            ]);

            if ($variant->stock <= $this->lowStockThreshold) {
                Log::warning("Low stock for variant {$variant->id}: {$variant->stock}");
            }

            return $variant->fresh();
        });
    }

    public function restock(ProductVariant $variant, int $quantity, $referenceId = null, string $changeType = 'restock') : ProductVariant
    {
        return DB::transaction(function () use ($variant, $quantity, $referenceId, $changeType) {
            $variant->increment('stock', $quantity);

            InventoryLog::create([
                'product_variant_id' => $variant->id,
                'change_type' => $changeType,
                'quantity' => $quantity,
                'reference_id' => $referenceId,
            ]);

            return $variant->fresh();
        });
    }
}
