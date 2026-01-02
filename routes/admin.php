<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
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

Route::group(['middleware' => 'guest:admin'], function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login-action', 'loginAction')->name('login-action');
    });
});

Route::group(['middleware' => 'auth:admin'], function () {
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/', 'index')->name('dashboard');
    });

    Route::controller(CategoryController::class)->group(function () {
        Route::get('/category', 'index')->name('category');
        Route::get('/category/ajaxData', 'ajaxData')->name('category.ajaxData');
        Route::post('/category/store', 'store')->name('category.store');
        Route::post('/category/update', 'update')->name('category.update');
        Route::post('/category/destroy', 'destroy')->name('category.destroy');
    });

    Route::controller(ProductController::class)->group(function () {
        Route::get('/product', 'index')->name('product');
        Route::get('/product/ajaxData', 'ajaxData')->name('product.ajaxData');
        Route::get('/product/create', 'create')->name('product.create');
        Route::post('/product/store', 'store')->name('product.store');
        Route::get('/product/edit/{product}', 'edit')->name('product.edit');
        Route::post('/product/update/{id}', 'update')->name('product.update');
        Route::post('/product/destroy', 'destroy')->name('product.destroy');
        Route::get('/product/detail/{product}/{variant}', 'detail')->name('product.detail');
        Route::post('/product/imageDelete', 'imageDelete')->name('product.image.delete');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/user', 'index')->name('user');
        Route::get('/user/ajaxData', 'ajaxData')->name('user.ajaxData');
        Route::post('/user/update', 'update')->name('user.update');
        Route::post('/user/destroy', 'destroy')->name('user.destroy');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::get('/order', 'index')->name('order');
        Route::get('/order/ajaxData', 'ajaxData')->name('order.ajaxData');
        Route::post('/order/destroy', 'destroy')->name('order.destroy');
        Route::post('/order/update', 'update')->name('order.update');
        Route::get('/order/detail/{order}', 'detail')->name('order.detail');
    });

    Route::controller(AuthController::class)->group(function () {
        Route::get('/logout', 'logout')->name('logout');

        Route::post('/profile-update/{id}', 'profileUpdate')->name('profile.update');
        Route::post('/change-password/{id}', 'changePassword')->name('change.password');
    });
});
