<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class TrackingController extends Controller
{
    public function track($orderNumber)
    {
        $order = Order::with('items.variant.product', 'statusLogs')->where('order_number', $orderNumber)->firstOrFail();
        return view('tracking', compact('order'));
    }
}
