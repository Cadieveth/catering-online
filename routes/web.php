<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CateringMenuController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/menus', [CateringMenuController::class, 'index'])->name('menus.index');
    Route::get('/menus/create', [CateringMenuController::class, 'create'])->name('menus.create');
    Route::post('/menus', [CateringMenuController::class, 'store'])->name('menus.store');

    Route::get('/menus/{id}/edit', [CateringMenuController::class, 'edit'])->name('menus.edit');
    Route::put('/menus/{id}', [CateringMenuController::class, 'update'])->name('menus.update');
    Route::delete('/menus/{id}', [CateringMenuController::class, 'destroy'])->name('menus.destroy');

    Route::get('/pesan-katering', [CustomerOrderController::class, 'index'])->name('customer.orders.index');

    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

});

Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {

    Route::get('/purchase-orders', [OrderController::class, 'index'])
    ->name('purchase-orders.index');

    Route::get('/purchase-orders/{id}', [OrderController::class, 'show'])
    ->name('purchase-orders.show');

    Route::post('/checkout', [CheckoutController::class, 'checkout'])
    ->name('checkout');

    Route::post('/purchase-orders/{id}/pay', [OrderController::class, 'pay'])
    ->name('purchase-orders.pay');

});

require __DIR__.'/auth.php';
