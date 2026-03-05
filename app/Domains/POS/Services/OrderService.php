<?php
namespace App\Domains\POS\Services;

use App\Domains\POS\Models\Order;
use App\Domains\POS\Models\OrderStatusLog;
use App\Enums\OrderStatus;
use Illuminate\Support\Facades\Auth;
use App\Services\ActivityLogger;
use InvalidArgumentException;

class OrderService
{
    /**
     * Define allowed transitions map.
     * current => [allowed next statuses]
     */
    protected array $transitions;

    public function __construct()
    {
        $this->transitions = [
            OrderStatus::Pending->value    => [OrderStatus::Confirmed->value, OrderStatus::Cancelled->value],
            OrderStatus::Confirmed->value  => [OrderStatus::Packed->value, OrderStatus::Cancelled->value],
            OrderStatus::Packed->value     => [OrderStatus::Shipped->value, OrderStatus::Cancelled->value],
            OrderStatus::Shipped->value    => [OrderStatus::Delivered->value, OrderStatus::Returned->value],
            OrderStatus::Delivered->value  => [OrderStatus::Returned->value],
            OrderStatus::Returned->value   => [],
            OrderStatus::Cancelled->value  => [],
        ];
    }

    public function allowedNext(string $current): array
    {
        return $this->transitions[$current] ?? [];
    }

    public function changeStatus(Order $order, string $newStatus, ?int $changedBy = null): Order
    {
        $current = $order->status;

        if ($current === $newStatus) {
            return $order;
        }

        $allowed = $this->allowedNext($current);
        if (!in_array($newStatus, $allowed, true)) {
            throw new InvalidArgumentException("Status transition from {$current} to {$newStatus} not allowed");
        }

        $order->status = $newStatus;
        $order->save();

        OrderStatusLog::create([
            'order_id' => $order->id,
            'old_status' => $current,
            'new_status' => $newStatus,
            'changed_by' => $changedBy ?? Auth::id(),
        ]);

        // Log activity for auditing
        ActivityLogger::log(Auth::user(), 'order.status_changed', $order, ['old' => $current, 'new' => $newStatus]);

        return $order->fresh();
    }
}
