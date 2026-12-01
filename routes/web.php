<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/home', [PageController::class, 'home']);
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/menu/{menu}', [PageController::class, 'productDetail'])->name('product-detail');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/{itemKey}', [CartController::class, 'update'])->name('update');
    Route::delete('/{itemKey}', [CartController::class, 'remove'])->name('remove');
});

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/orders/{orderNumber}', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');
Route::post('/orders/{orderNumber}/simulate-qris-paid', [CheckoutController::class, 'simulateQrisPaid'])
    ->name('orders.simulate_qris_paid');

Route::post('/webhooks/midtrans', [PaymentWebhookController::class, 'handle'])->name('webhooks.midtrans');