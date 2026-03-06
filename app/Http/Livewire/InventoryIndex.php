<?php

namespace App\Http\Livewire;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\InventoryLog;
use Livewire\Component;
use Livewire\WithPagination;

class InventoryIndex extends Component
{
    use WithPagination;

    public $search = '';
    public $stockFilter = 'all'; // all, low, out, in_stock
    public $sortBy = 'name';
    public $sortDirection = 'asc';

    // Inventory adjustment modal
    public $showAdjustmentModal = false;
    public $selectedVariant = null;
    public $adjustmentType = 'add'; // add, remove, set
    public $adjustmentQuantity = 0;
    public $adjustmentReason = '';

    protected $queryString = ['search', 'stockFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function openAdjustmentModal($variantId)
    {
        $this->selectedVariant = ProductVariant::with('product')->findOrFail($variantId);
        $this->showAdjustmentModal = true;
        $this->adjustmentType = 'add';
        $this->adjustmentQuantity = 0;
        $this->adjustmentReason = '';
    }

    public function closeAdjustmentModal()
    {
        $this->showAdjustmentModal = false;
        $this->selectedVariant = null;
        $this->adjustmentQuantity = 0;
        $this->adjustmentReason = '';
    }

    public function saveAdjustment()
    {
        $this->validate([
            'adjustmentQuantity' => 'required|integer|min:1',
            'adjustmentReason' => 'required|string|max:255',
        ]);

        if (!$this->selectedVariant) {
            return;
        }

        $oldQuantity = $this->selectedVariant->stock;
        $newQuantity = $oldQuantity;

        switch ($this->adjustmentType) {
            case 'add':
                $newQuantity = $oldQuantity + $this->adjustmentQuantity;
                break;
            case 'remove':
                $newQuantity = max(0, $oldQuantity - $this->adjustmentQuantity);
                break;
            case 'set':
                $newQuantity = $this->adjustmentQuantity;
                break;
        }

        // Update variant stock
        $this->selectedVariant->update([
            'stock' => $newQuantity
        ]);

        // Log the adjustment
        InventoryLog::create([
            'product_variant_id' => $this->selectedVariant->id,
            'change_type' => 'adjustment',
            'quantity' => $newQuantity - $oldQuantity,
            'reference_id' => auth()->id(),
            'meta' => [
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'adjustment_type' => $this->adjustmentType,
                'reason' => $this->adjustmentReason,
            ],
        ]);

        session()->flash('message', 'Inventory adjusted successfully.');
        $this->closeAdjustmentModal();
    }

    public function render()
    {
        $query = ProductVariant::with(['product', 'product.category'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('sku', 'like', '%' . $this->search . '%')
                      ->orWhereHas('product', function ($productQuery) {
                          $productQuery->where('name', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->stockFilter === 'low', function ($query) {
                $query->where('stock', '<=', 10);
            })
            ->when($this->stockFilter === 'out', function ($query) {
                $query->where('stock', 0);
            })
            ->when($this->stockFilter === 'in_stock', function ($query) {
                $query->where('stock', '>', 0);
            });

        // Apply sorting
        if ($this->sortBy === 'name') {
            $query->join('products', 'product_variants.product_id', '=', 'products.id')
                  ->orderBy('products.name', $this->sortDirection)
                  ->select('product_variants.*');
        } elseif ($this->sortBy === 'stock') {
            $query->orderBy('stock', $this->sortDirection);
        } elseif ($this->sortBy === 'sku') {
            $query->orderBy('sku', $this->sortDirection);
        }

        $variants = $query->paginate(20);

        // Calculate stats
        $totalVariants = ProductVariant::count();
        $lowStockCount = ProductVariant::where('stock', '<=', 10)->count();
        $outOfStockCount = ProductVariant::where('stock', 0)->count();
        $totalValue = ProductVariant::selectRaw('SUM(stock * price) as total')->value('total') ?? 0;

        // Get recent inventory logs
        $recentLogs = InventoryLog::with(['variant.product'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('livewire.inventory-index', [
            'variants' => $variants,
            'totalVariants' => $totalVariants,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'totalValue' => $totalValue,
            'recentLogs' => $recentLogs,
        ]);
    }
}
