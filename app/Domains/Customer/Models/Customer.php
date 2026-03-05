<?php
namespace App\Domains\Customer\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'tier',
        'loyalty_points',
        'total_spent',
        'total_orders',
        'last_visit_at',
    ];

    protected $casts = [
        'total_spent' => 'decimal:2',
        'loyalty_points' => 'integer',
        'total_orders' => 'integer',
        'last_visit_at' => 'datetime',
    ];

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class, 'customer_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(\App\Domains\POS\Models\Order::class, 'customer_guest_id');
    }
}
