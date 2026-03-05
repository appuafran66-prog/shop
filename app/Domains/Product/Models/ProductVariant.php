<?php
namespace App\Domains\Product\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    protected $fillable = [
        'product_id',
        'sku',
        'price',
        'stock',
        'attributes',
        'barcode',
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($variant) {
            if (empty($variant->sku)) {
                $variant->sku = self::generateSku($variant->product_id);
            }
        });
    }

    public static function generateSku(int $productId = null): string
    {
        $prefix = 'VAR';
        if ($productId) {
            $product = Product::find($productId);
            $prefix = $product?->sku ?? 'VAR';
        }

        do {
            $sku = $prefix . '-' . strtoupper(Str::random(4));
        } while (self::where('sku', $sku)->exists());

        return $sku;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class, 'product_variant_id');
    }
}
