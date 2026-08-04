<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Shop\HomeController;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::delete('product-images/{image}', [\App\Http\Controllers\Admin\ProductController::class, 'deleteImage'])->name('product-images.destroy');
    Route::post('product-images/reorder', [\App\Http\Controllers\Admin\ProductController::class, 'reorderImages'])->name('product-images.reorder');
    Route::get('orders', [\App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// Customer-facing (public) routes
Route::get('/shop', [HomeController::class, 'index'])->name('shop.home');
Route::get('/shop/products', [\App\Http\Controllers\Shop\ProductController::class, 'index'])->name('shop.products');
Route::get('/shop/search', [\App\Http\Controllers\Shop\ProductController::class, 'search'])->name('shop.search');
Route::get('/shop/products/{product}', [\App\Http\Controllers\Shop\ProductController::class, 'show'])->name('shop.product.show');

Route::middleware('auth')->group(function () {
    Route::get('/shop/cart', [\App\Http\Controllers\Shop\CartController::class, 'index'])->name('shop.cart');
    Route::post('/shop/cart/add', [\App\Http\Controllers\Shop\CartController::class, 'add'])->name('shop.cart.add');
    Route::patch('/shop/cart/{cartItem}', [\App\Http\Controllers\Shop\CartController::class, 'update'])->name('shop.cart.update');
    Route::delete('/shop/cart/{cartItem}', [\App\Http\Controllers\Shop\CartController::class, 'remove'])->name('shop.cart.remove');
    Route::get('/shop/checkout', [\App\Http\Controllers\Shop\OrderController::class, 'checkout'])->name('shop.checkout');
    Route::post('/shop/checkout', [\App\Http\Controllers\Shop\OrderController::class, 'placeOrder'])->name('shop.checkout.place');
    Route::get('/shop/orders', [\App\Http\Controllers\Shop\OrderController::class, 'myOrders'])->name('shop.orders');
    Route::get('/shop/orders/{order}', [\App\Http\Controllers\Shop\OrderController::class, 'show'])->name('shop.orders.show');
    Route::get('/shop/wishlist', [\App\Http\Controllers\Shop\WishlistController::class, 'index'])->name('shop.wishlist');
    Route::post('/shop/wishlist/{product}/toggle', [\App\Http\Controllers\Shop\WishlistController::class, 'toggle'])->name('shop.wishlist.toggle');
});
Route::get('/debug-categories', function () {
    return \App\Models\Category::pluck('image', 'name');
});

Route::get('/order-success/{order}', function (\App\Models\Order $order) {
    return view('shop.order-success', compact('order'));
})->name('order.success');

Route::post('/checkout/create-order', [PaymentController::class, 'createOrder'])->name('payment.create');
Route::post('/checkout/verify', [PaymentController::class, 'verify'])->name('payment.verify');
Route::post('/razorpay/webhook', [PaymentController::class, 'webhook'])->name('razorpay.webhook');
require __DIR__.'/auth.php';