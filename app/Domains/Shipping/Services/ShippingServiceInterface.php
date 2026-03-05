<?php
namespace App\Domains\Shipping\Services;

use App\Domains\POS\Models\Order;

interface ShippingServiceInterface
{
    /**
     * Create a shipment for an order and return shipment data (tracking, label path...)
     */
    public function createShipment(Order $order, array $options = []): array;

    /**
     * Handle webhook payloads or status updates
     */
    public function handleWebhook(array $payload): bool;
}
