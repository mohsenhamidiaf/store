<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;


Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (){
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::Post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon');
Route::post('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::get('/products', [ProductController::class, 'index'])->name('product.index');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::middleware('auth')->prefix('profile')->name('profile')->group(function (){
    Route::get('/', [ProfileController::class, 'index'])->name('.index');
    Route::post('/info', [ProfileController::class, 'updateInfo'])->name('.info');
    Route::post('/password', [ProfileController::class, 'updatePassword'])->name('.password');

    Route::get('/orders', [ProfileController::class, 'orders'])->name('.orders');
    Route::get('/orders/{orderNumber}', [ProfileController::class, 'showOrder'])->name('.orders.show');

    Route::get('/addresses', [ProfileController::class, 'addresses'])->name('.addresses');
    Route::post('/addresses', [ProfileController::class, 'storeAddress'])->name('.addresses.store');
    Route::post('/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('.addresses.update');
    Route::post('addresses/{address}/delete', [ProfileController::class, 'deleteAddress'])->name('.addresses.delete');
    Route::post('addresses/{address}/default', [ProfileController::class, 'setDefaultAddress'])->name('.addresses.default');
});