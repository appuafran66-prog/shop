<?php
namespace App\Domains\Shipping\Services;

use App\Domains\POS\Models\Order;
use Illuminate\Support\Str;

class DummyCourierService implements ShippingServiceInterface
{
    public function createShipment(Order $order, array $options = []): array
    {
        // Generate a fake tracking number and a stub label path
        $tracking = 'DUMMY-' . strtoupper(Str::random(10));
        $labelPath = storage_path('app/labels/'.$tracking.'-label.pdf');

        // Note: actual label generation would go here. We'll just create an empty file stub.
        if (!file_exists(dirname($labelPath))) {
            @mkdir(dirname($labelPath), 0755, true);
        }
        if (!file_exists($labelPath)) {
            @file_put_contents($labelPath, "DUMMY LABEL for {$tracking}\nOrder: {$order->order_number}");
        }

        return [
            'courier' => 'dummy',
            'tracking_number' => $tracking,
            'label_path' => $labelPath,
            'status' => 'created',
        ];
    }

    public function handleWebhook(array $payload): bool
    {
        // Expected minimal payload: ['tracking_number' => '...', 'status' => 'shipped']
        if (empty($payload['tracking_number']) || empty($payload['status'])) {
            return false;
        }

        $shipment = \App\Domains\Shipping\Models\Shipment::where('tracking_number', $payload['tracking_number'])->first();
        if (!$shipment) {
            return false;
        }

        $shipment->status = $payload['status'];
        if (!empty($payload['shipped_at'])) {
            $shipment->shipped_at = $payload['shipped_at'];
        }
        if ($payload['status'] === 'delivered') {
            $shipment->delivered_at = now();
        }
        $shipment->meta = $payload['meta'] ?? $shipment->meta;
        $shipment->save();

        return true;
    }
}
