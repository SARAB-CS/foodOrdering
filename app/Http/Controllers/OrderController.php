<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        Order::create([
            'phone' => $request->phone,
            'address' => $request->address,
            'total' => $request->total,
            'payment_method' => $request->payment_method,
        ]);

       return response()->json([
    'message' => 'Order saved successfully'
]);
    }

    public function index()
    {
        $orders = Order::all();

        return view('orders', compact('orders'));
    }
}

