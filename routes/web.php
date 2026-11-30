<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Models\Order;

Route::get('/', [MenuController::class, 'index'])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // لوحة الحساب + قائمة طلبات المستخدم
    Route::get('dashboard', function () {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard', compact('orders'));
    })->name('dashboard');
});

require __DIR__.'/settings.php';

Route::view('/cart', 'cart')->name('cart');

// حفظ الطلب: للمسجّلين فقط
Route::post('/order', [OrderController::class, 'store'])
    ->middleware('auth')
    ->name('order.store');

// صفحة الطلبات القديمة تحوّل لقسم "طلباتي" في لوحة الحساب
Route::get('/orders', fn () => redirect(route('dashboard') . '#orders'))
    ->middleware('auth')
    ->name('orders');

// يحوّل الزائر لصفحة الدخول ويرجعه للسلة بعد ما يدخل
Route::get('/checkout-login', function () {
    session(['url.intended' => url('/cart')]);
    return redirect()->route('login');
})->name('checkout.login');