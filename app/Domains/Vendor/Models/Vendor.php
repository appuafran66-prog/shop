<?php
namespace App\Domains\Vendor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    protected $table = 'vendors';

    protected $fillable = [
        'user_id',
        'commission_rate',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function earnings(): HasMany
    {
        return $this->hasMany(VendorEarning::class, 'vendor_id');
    }

    public function products(): HasMany
    {
        // products.vendor_id currently stores user id
        return $this->hasMany(\App\Domains\Product\Models\Product::class, 'vendor_id', 'user_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(\App\Domains\POS\Models\Order::class, 'vendor_id', 'user_id');
    }
}
