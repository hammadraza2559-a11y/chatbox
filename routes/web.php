<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ChatImageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SubscriptionOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');

Route::post('/chat', ChatController::class)->name('chat.store');
Route::post('/chat/image', ChatImageController::class)->name('chat.image.store');
Route::post('/subscription-orders', SubscriptionOrderController::class)->name('subscription-orders.store');

Route::get('/checkout', [PaymentController::class, 'index'])->name('payment.checkout');
Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/payment/success/{order}', [PaymentController::class, 'success'])->name('payment.success');
Route::post('/payment/{order}/resend-receipt', [PaymentController::class, 'resendReceipt'])->name('payment.resend-receipt');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
