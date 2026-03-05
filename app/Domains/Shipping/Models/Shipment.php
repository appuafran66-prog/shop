<?php
namespace App\Domains\Shipping\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    protected $table = 'shipments';

    protected $fillable = [
        'order_id',
        'courier',
        'tracking_number',
        'status',
        'label_path',
        'meta',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\POS\Models\Order::class, 'order_id');
    }
}
