<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|min:10',
            'order_type' => 'nullable|in:delivery,pickup',
            'payment_method' => 'required|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1|max:20',
        ]);

        $order = DB::transaction(function () use ($data) {
            $products = Product::whereIn('id', collect($data['items'])->pluck('id'))
                ->get()->keyBy('id');

            // رسوم التوصيل: 10 ريال للتوصيل، 0 للاستلام من الفرع
            $total = ($data['order_type'] ?? 'delivery') === 'delivery' ? 10 : 0;

            $order = Order::create([
                'user_id' => auth()->id(),
                'phone' => $data['phone'],
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
                'total' => 0,
            ]);

            foreach ($data['items'] as $it) {
                $p = $products[$it['id']];
                $total += $p->price * $it['qty'];
                $order->items()->create([
                    'product_id' => $p->id,
                    'qty' => $it['qty'],
                    'price' => $p->price,
                ]);
            }

            $order->update(['total' => $total]);

            return $order;
        });

        return response()->json(['id' => $order->id], 201);
    }

    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders', compact('orders'));
    }
}
