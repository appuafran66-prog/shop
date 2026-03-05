<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Tracking</title>
    <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}</style>
    </head>
<body>
    <h2>Order {{ $order->order_number }}</h2>
    <div>Status: <strong>{{ $order->status }}</strong></div>
    <div>Total: {{ number_format($order->total,2) }}</div>

    <h3>Items</h3>
    <ul>
        @foreach($order->items as $item)
            <li>{{ $item->variant->product->name }} — {{ $item->quantity }} × {{ number_format($item->price,2) }}</li>
        @endforeach
    </ul>

    <h4>Tracking History</h4>
    <ul>
        @foreach($order->statusLogs as $log)
            <li>{{ $log->created_at }}: {{ $log->old_status }} → {{ $log->new_status }}</li>
        @endforeach
    </ul>
</body>
</html>
