<?php
namespace App\Domains\POS\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

use App\Domains\Customer\Models\Customer;
use App\Domains\Vendor\Models\Vendor;
use App\Models\User;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'customer_id',
        'customer_guest_id',
        'vendor_id',
        'subtotal',
        'tax',
        'discount',
        'total',
        'status',
        'payment_status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(\App\Domains\POS\Models\OrderStatusLog::class, 'order_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function customerGuest(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_guest_id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'user_id');
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(\App\Domains\Shipping\Models\Shipment::class, 'order_id');
    }
}
