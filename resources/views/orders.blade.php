<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>

<h1>Orders</h1>

@foreach($orders as $order)
    <div style="border:1px solid #ccc;padding:10px;margin:10px;">
        <p>Phone: {{ $order->phone }}</p>
        <p>Address: {{ $order->address }}</p>
        <p>Total: {{ $order->total }}</p>
        <p>Payment: {{ $order->payment_method }}</p>
    </div>
@endforeach

</body>
</html>
