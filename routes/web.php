<?php

use Illuminate\Support\Facades\Route;
use App\Models\Order;
use App\Models\Product;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| 1. GUEST
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('landing');

/*
|--------------------------------------------------------------------------
| 2. MEMBER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:member'])->group(function () {

    Route::get('/member', [OrderController::class, 'index'])->name('member.home');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::post('/cart/update/{id}', [CartController::class, 'updateQty'])->name('cart.update');
    Route::post('/order/process', [OrderController::class, 'process'])->name('order.process');

    Route::get('/order/history', [OrderController::class, 'history'])->name('member.history');

    // 🔥 INVOICE PDF
    Route::get('/order/invoice/{id}', [OrderController::class, 'invoice'])->name('order.invoice');

    Route::get('/order/success', function () {
        return view('member.success');
    })->name('order.success');
});

/*
|--------------------------------------------------------------------------
| 3. ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {

        $orders = Order::with('user')->latest()->get();
        $products = Product::with('category')->latest()->get();

        $stats = [
            'total_revenue' => Order::where('status', 'success')->sum('total_price'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_orders' => Order::count(),
        ];

        return view('admin.dashboard', compact('orders', 'products', 'stats'));
    })->name('admin.dashboard');

    // PRODUCT CRUD
    Route::get('/product', [ProductController::class, 'viewProduct'])->name('tampilProduk');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

    // CATEGORY CRUD
    Route::resource('category', CategoryController::class);

    // CONFIRM ORDER
    Route::post('/orders/{id}/confirm', [OrderController::class, 'confirmOrder'])
        ->name('admin.orders.confirm');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';