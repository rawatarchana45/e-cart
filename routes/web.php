<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboradController;
use App\Http\Controllers\Formcontroller;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RagisterCntroller;
use App\Http\Controllers\ToggleStatus;
use App\Http\Controllers\togglestatusController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('login', [AuthController::class, 'loginUser'])->name('auth.login');

    Route::get('register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('register', [AuthController::class, 'registerUser'])->name('auth.register');
});

Route::middleware('auth')->group(function () {

    Route::get('add/cart/{product_id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('cart', [CartController::class, 'cart'])->name('pages.cart');
    Route::get('checkout', [CartController::class, 'checkout'])->name('cart.checkout');

    Route::get('orders', [CartController::class, 'myOrders'])->name('user.orders');
    Route::get('logout', [AuthController::class, 'logoutUser'])->name('auth.logout');

    Route::get('dashboard', [DashboradController::class, 'dashborad'])->name('pages.dashborad');
});
Route::get('home', [WebController::class, 'home'])->name('pages.home');



Route::prefix('admin')->group(function () {


    Route::resource('products', ProductController::class);
    Route::get('admin-dashboard', function () {
        return view('admin.app.app');
    });

    Route::resource('categories', CategoryController::class);
    Route::get('togglestatus/{uuid}', [CategoryController::class, 'toggleStatus'])->name('admin.togglestatus');

    Route::get('toggleproduct/{uuid}', [ProductController::class, 'toggleproduct'])->name('admin.toggleproduct');

    Route::get('user', [UserController::class, 'user'])->name('user');

    Route::get('order', [OrderController::class, 'order'])->name('admin.order');
});
