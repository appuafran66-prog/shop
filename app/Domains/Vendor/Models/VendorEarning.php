<?php
namespace App\Domains\Vendor\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorEarning extends Model
{
    protected $table = 'vendor_earnings';

    protected $fillable = [
        'vendor_id',
        'order_id',
        'commission_amount',
        'payout_status',
    ];

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(\App\Domains\POS\Models\Order::class, 'order_id');
    }
}
