<?php
namespace App\Domains\POS\Services;

use App\Domains\POS\Models\Order;
use App\Domains\POS\Models\OrderItem;
use App\Domains\Product\Models\ProductVariant;
use App\Domains\Product\Services\InventoryService;
use App\Domains\Vendor\Models\Vendor;
use App\Domains\Vendor\Models\VendorEarning;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

class CheckoutService
{
    protected InventoryService $inventory;
    protected PaymentService $paymentService;

    public function __construct(InventoryService $inventory, PaymentService $paymentService)
    {
        $this->inventory = $inventory;
        $this->paymentService = $paymentService;
    }

    /**
     * $cartItems: array of ['variant' => ProductVariant, 'quantity' => int, 'price' => float]
     * $payments: array of payments passed to PaymentService
     */
    public function checkout(array $cartItems, int $customerId = null, int $vendorId = null, float $discount = 0.0, array $payments = []): Order
    {
        return DB::transaction(function () use ($cartItems, $customerId, $vendorId, $discount, $payments) {
            $subtotal = 0;
            foreach ($cartItems as $ci) {
                $subtotal += $ci['price'] * $ci['quantity'];
            }

            $tax = round(($subtotal - $discount) * 0.05, 2);
            $total = round($subtotal - $discount + $tax, 2);

            $order = Order::create([
                'order_number' => strtoupper(Str::random(8)),
                'customer_id' => $customerId,
                'vendor_id' => $vendorId,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'status' => 'placed',
                'payment_status' => empty($payments) ? 'pending' : 'paid',
            ]);

            foreach ($cartItems as $ci) {
                /** @var ProductVariant $variant */
                $variant = $ci['variant'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $ci['quantity'],
                    'price' => $ci['price'],
                    'total' => $ci['price'] * $ci['quantity'],
                ]);

                // Deduct stock
                $this->inventory->decrementStock($variant, $ci['quantity'], $order->id, 'sale');

                // Commission calculation & vendor earnings
                $vendorUserId = $variant->product->vendor_id ?? null;
                if ($vendorUserId) {
                    $vendor = Vendor::where('user_id', $vendorUserId)->first();
                    $commissionAmount = 0;
                    if ($vendor) {
                        $rate = (float)$vendor->commission_rate / 100.0;
                        $commissionAmount = round($ci['price'] * $ci['quantity'] * $rate, 2);

                        VendorEarning::create([
                            'vendor_id' => $vendor->id,
                            'order_id' => $order->id,
                            'commission_amount' => $commissionAmount,
                            'payout_status' => 'pending',
                        ]);
                    }
                }
            }

            if (!empty($payments)) {
                $this->paymentService->recordPayments($order, $payments);
            }

            Event::dispatch('order.placed', [$order]);

            return $order;
        });
    }
}
