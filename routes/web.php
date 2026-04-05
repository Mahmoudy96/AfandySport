<?php

use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'store.index')->name('store.index');
Route::view('/cart', 'store.cart')->name('cart.index');
Route::view('/checkout', 'store.checkout')->name('checkout');
Route::view('/order/success', 'store.order-success')->name('order.success');
Route::view('/terms', 'store.terms')->name('terms');
Route::view('/privacy', 'store.privacy')->name('privacy');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

Route::middleware('auth')->group(function (): void {
    Route::get('/account/orders', function () {
        $orders = Auth::user()->orders()
            ->with(['items' => fn ($q) => $q->orderBy('id')])
            ->latest()
            ->limit(50)
            ->get();

        return view('store.account-orders', ['orders' => $orders]);
    })->name('account.orders');

    Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');
});
