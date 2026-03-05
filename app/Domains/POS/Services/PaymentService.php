<?php
namespace App\Domains\POS\Services;

use App\Domains\POS\Models\Payment;
use App\Domains\POS\Models\Order;

class PaymentService
{
    /**
     * Accepts an Order and an array of payments like:
     * [ ['method' => 'cash', 'amount' => 10, 'reference' => null], ... ]
     */
    public function recordPayments(Order $order, array $payments): void
    {
        foreach ($payments as $p) {
            Payment::create([
                'order_id' => $order->id,
                'method' => $p['method'] ?? 'cash',
                'amount' => $p['amount'] ?? 0,
                'reference' => $p['reference'] ?? null,
            ]);
        }
    }
}
