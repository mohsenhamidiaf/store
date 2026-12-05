<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Auth\PhoneAuthController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminSliderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\HesabPayWebhookController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Route::group([
//     'prefix'    => LaravelLocalization::setLocale(),
//     'middleware'    => [
//         'localeSessionRedirect',
//         'localizationRedirect',
//     ],
// ], function () {

    
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (){
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('products')->name('products.')->group(function(){
        Route::get('/', [AdminProductController::class, 'index'])->name('index');
        Route::get('/create', [AdminProductController::class, 'create'])->name('create');
        Route::post('/', [AdminProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [AdminProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [AdminProductController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('orders')->name('orders.')->group(function(){
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::post('/{order}/status', [OrderController::class, 'updateStatus'])->name('status');
    });

    Route::prefix('categories')->name('categories.')->group(function(){
        Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
        Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
        Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('users')->name('users.')->group(function(){
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::get('/{user}/edit', [AdminUserController::class, 'edit'])->name('edit');
        Route::put('/{user}', [AdminUserController::class, 'update'])->name('update');
        Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('coupons')->name('coupons.')->group(function(){
        Route::get('/', [AdminCouponController::class, 'index'])->name('index');
        Route::get('/create', [AdminCouponController::class, 'create'])->name('create');
        Route::post('/', [AdminCouponController::class, 'store'])->name('store');
        Route::get('/{coupon}/edit', [AdminCouponController::class, 'edit'])->name('edit');
        Route::put('/{coupon}', [AdminCouponController::class, 'update'])->name('update');
        Route::delete('/{coupon}', [AdminCouponController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('settings')->name('settings.')->group(function() {
        Route::get('/', [AdminSettingController::class, 'index'])->name('index');
        Route::post('/', [AdminSettingController::class, 'update'])->name('update');
    });

    Route::prefix('sliders')->name('sliders.')->group(function () {
        Route::get('/', [AdminSliderController::class, 'index'])->name('index');
        Route::get('/create', [AdminSliderController::class, 'create'])->name('create');
        Route::post('/', [AdminSliderController::class, 'store'])->name('store');
        Route::get('/{slider}/edit', [AdminSliderController::class, 'edit'])->name('edit');
        Route::put('/{slider}', [AdminSliderController::class, 'update'])->name('update');
        Route::delete('/{slider}', [AdminSliderController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', [AdminReviewController::class, 'index'])->name('index');
        Route::post('/{review}/status', [AdminReviewController::class, 'updateStatus'])->name('status');
        Route::delete('/{review}', [AdminReviewController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [ContactMessageController::class, 'index'])->name('index');
        Route::get('/{message}', [ContactMessageController::class, 'show'])->name('show');
        Route::delete('/{message}', [ContactMessageController::class, 'destroy'])->name('destroy');
    });

});



            // users routes -------------------------------


Route::middleware('guest')->group(function(){
    Route::post('/auth/otp/send', [PhoneAuthController::class, 'sendOtp'])->name('otp.send');
    Route::post('/auth/otp/verify', [PhoneAuthController::class, 'verifyOtp'])->name('otp.verify');
});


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
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');


Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('pages.contact.submit');

Route::get('/products', [ProductController::class, 'index'])->name('product.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::middleware('auth')->prefix('profile')->name('profile.')->group(function (){
    Route::get('/', [ProfileController::class, 'index'])->name('index');
    Route::post('/info', [ProfileController::class, 'updateInfo'])->name('info');
    Route::post('/password', [ProfileController::class, 'updatePassword'])->name('password');

    Route::get('/orders', [ProfileController::class, 'orders'])->name('orders');
    Route::get('/orders/{orderNumber}', [ProfileController::class, 'showOrder'])->name('orders.show');

    Route::get('/addresses', [ProfileController::class, 'addresses'])->name('addresses');
    Route::post('/addresses', [ProfileController::class, 'storeAddress'])->name('addresses.store');
    Route::post('/addresses/{address}', [ProfileController::class, 'updateAddress'])->name('addresses.update');
    Route::post('addresses/{address}/delete', [ProfileController::class, 'deleteAddress'])->name('addresses.delete');
    Route::post('addresses/{address}/default', [ProfileController::class, 'setDefaultAddress'])->name('addresses.default');

    Route::post('/products/{slug}/reviews', [ReviewController::class, 'store'])->middleware('throttle:5,10')->name('reviews.store');
    Route::put('/products/{slug}/reviews', [ReviewController::class, 'update'])->middleware('throttle:5,10')->name('reviews.update');

});






// });
Route::post('/webhooks/hesabpay', [HesabPayWebhookController::class, 'handle'])->name('webhooks.hesabpay');