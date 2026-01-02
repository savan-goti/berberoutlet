<?php

use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
//    return view('welcome');
//});

Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/collections/{slug}', 'collections')->name('collections');
    Route::get('/collection/{slug}/{color}', 'collection')->name('collection');
    Route::get('/cart', 'cart')->name('cart');
    Route::get('/cart/modal', 'cartModal')->name('cart.modal');
    Route::post('/cart/add', 'addToCart')->name('add.to.cart');
    Route::post('/cart/update', 'updateCart')->name('cart.update');
    Route::delete('/cart/remove', 'removeFromCart')->name('remove.from.cart');
    Route::get('/about', 'about')->name('about');
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/checkout/action', 'checkoutAction')->name('checkout.action');
    Route::post('/checkout/payment', 'stripePayment')->name('checkout.stripe.payment');
    Route::post('/checkout/paypal', 'paypalPayment')->name('checkout.paypal.payment');
    Route::post('/checkout/update/order', 'updateOrder')->name('update.order');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/product', 'product')->name('product');
});

Route::group(['middleware' => 'guest:web'], function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login-action', 'loginAction')->name('login-action');
        Route::get('/register', 'register')->name('register');
        Route::post('/register-action', 'registerAction')->name('register-action');
        Route::get('/forgot-password', 'forgotPassword')->name('forgot-password');
        Route::post('/forget-password-action', 'forgetPasswordAction')->name('forget-password-action');
        Route::get('/reset-password/{token}', 'resetPassword')->name('reset-password');
        Route::post('/reset-password-action/{token}', 'resetPasswordAction')->name('reset-password-action');
    });
});

Route::group(['middleware' => 'auth:web'], function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');
    });
    Route::controller(HomeController::class)->group(function () {
        Route::get('/order-tracking', 'orderTracking')->name('order.tracking');
        Route::get('/profile', 'profile')->name('profile');
    });
});
