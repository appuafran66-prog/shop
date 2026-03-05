<?php
namespace App\Domains\Product\Services;

use App\Domains\Product\Models\Product;
use App\Domains\Product\Models\ProductVariant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create([
                'vendor_id' => $data['vendor_id'] ?? null,
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['name'],
                'slug' => $data['slug'] ?? Str::slug($data['name']),
                'description' => $data['description'] ?? null,
                'base_price' => $data['base_price'] ?? 0,
                'sku' => $data['sku'] ?? null,
                'status' => $data['status'] ?? 'draft',
                'created_by' => $data['created_by'] ?? null,
            ]);

            if (!empty($data['variants']) && is_array($data['variants'])) {
                foreach ($data['variants'] as $variant) {
                    $product->variants()->create([
                        'sku' => $variant['sku'] ?? null,
                        'price' => $variant['price'] ?? 0,
                        'stock' => $variant['stock'] ?? 0,
                        'attributes' => $variant['attributes'] ?? null,
                        'barcode' => $variant['barcode'] ?? null,
                    ]);
                }
            }

            return $product;
        });
    }
}
