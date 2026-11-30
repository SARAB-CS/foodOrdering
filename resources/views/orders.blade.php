<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلباتي | My Orders</title>
    <style>
        body { font-family: 'Noto Naskh Arabic', Tahoma, sans-serif; background:#f7f1e8; color:#1a1a1a; margin:0; padding:24px; }
        h1 { text-align:center; }
        .order { max-width:640px; margin:14px auto; background:#fff; border:1px solid #e3d6c0; border-right:5px solid #b3261e; border-radius:8px; padding:14px 18px; }
        .order ul { padding-right:18px; }
        .total { font-weight:700; color:#b3261e; }
        a { color:#b3261e; }
        .empty { text-align:center; margin-top:40px; }
    </style>
</head>
<body>

<h1>طلباتي | My Orders</h1>

@forelse($orders as $order)
    <div class="order">
        <p><strong>طلب رقم #{{ $order->id }}</strong> — {{ $order->created_at->format('Y-m-d H:i') }}</p>
        <p>الجوال | Phone: <span dir="ltr">{{ $order->phone }}</span></p>
        <p>العنوان | Address: {{ $order->address }}</p>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->product->name_ar }} | {{ $item->product->name_en }} × {{ $item->qty }} = {{ $item->price * $item->qty }} SAR</li>
            @endforeach
        </ul>
        <p class="total">الإجمالي | Total: {{ $order->total }} SAR</p>
        <p>الدفع | Payment: {{ $order->payment_method }}</p>
    </div>
@empty
    <p class="empty">ما عندك طلبات للحين | No orders yet<br><a href="{{ url('/') }}#menu">تصفح القائمة | Browse Menu</a></p>
@endforelse

<p style="text-align:center;margin-top:24px;"><a href="{{ url('/') }}">← الرئيسية | Home</a></p>

</body>
</html>
