<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/checkout', [FrontendController::class, 'checkout'])->name('checkout');
    Route::post('/place-order', [FrontendController::class, 'placeOrder'])->name('place.order');

    Route::get('/my-orders', [FrontendController::class, 'myOrders'])->name('my.orders');
    Route::get('/orders-details/{id}', [FrontendController::class, 'orderDetails'])->name('order.details');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});

Route::get('/product/{slug}', [FrontendController::class, 'productDetail'])->name('product.detail');

Route::post('/add-to-cart/{id}', [FrontendController::class, 'addToCart'])->name('add.to.cart');

Route::get('/cart', [FrontendController::class, 'cart'])->name('cart');

Route::post('/update-cart', [FrontendController::class, 'updateCart'])->name('update.cart');

Route::get('/remove-cart/{id}', [FrontendController::class, 'removeCart'])->name('remove.cart');

Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders');
Route::get('/admin/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
Route::post('/admin/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
require __DIR__ . '/auth.php';
