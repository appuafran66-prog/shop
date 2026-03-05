<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Domains\Shipping\Services\DummyCourierService;

class ShippingWebhookController extends Controller
{
    public function handle(Request $request, DummyCourierService $service)
    {
        $payload = $request->all();
        $ok = $service->handleWebhook($payload);
        return response()->json(['ok' => $ok]);
    }
}
