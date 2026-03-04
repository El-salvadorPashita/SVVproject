<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
});

Route::middleware(['auth'])->group(function () {
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/food', [App\Http\Controllers\FoodsController::class, 'index'])->name('food');
Route::get('/food/form', [App\Http\Controllers\FoodsController::class, 'create'])->name('foodForm');
Route::post('/food/store', [App\Http\Controllers\FoodsController::class, 'store'])->name('foodStore');
//
Route::get('/order', [App\Http\Controllers\OrdersController::class, 'index'])->name('order');
Route::get('/order/form', [App\Http\Controllers\OrdersController::class, 'create'])->name('orderForm');
Route::post('/order/store', [App\Http\Controllers\OrdersController::class, 'store'])->name('orderStore');
});
Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
