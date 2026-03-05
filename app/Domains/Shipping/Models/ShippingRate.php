<?php
namespace App\Domains\Shipping\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingRate extends Model
{
    protected $table = 'shipping_rates';

    protected $fillable = [
        'zone_id',
        'name',
        'service',
        'min_weight',
        'max_weight',
        'price',
        'conditions',
    ];

    protected $casts = [
        'conditions' => 'array',
    ];

    public function zone(): BelongsTo
    {
        return $this->belongsTo(ShippingZone::class, 'zone_id');
    }
}
