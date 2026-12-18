<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Buyer\HomeController as BuyerHomeController;
use App\Http\Controllers\Buyer\MenuController as BuyerMenuController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;

/*
|--------------------------------------------------------------------------
| PROWEB - E-Kantin routes
|--------------------------------------------------------------------------
| Tampilan starter menggunakan data contoh. Nantinya controller dapat
| dihubungkan ke database dan proses autentikasi.
*/

Route::get('/', [BuyerHomeController::class, 'index'])->name('home');

Route::prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/', [BuyerHomeController::class, 'index'])->name('home');
    Route::get('/menu', [BuyerMenuController::class, 'index'])->name('menu.index');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/orders', [BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [BuyerOrderController::class, 'show'])->name('orders.show');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/menus', [AdminMenuController::class, 'index'])->name('menus.index');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.general');
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
