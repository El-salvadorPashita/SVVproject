<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
});

Route::middleware(['auth:sanctum'])->group(function () {
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('/');
Route::get('/food', [App\Http\Controllers\FoodsController::class, 'index'])->middleware('role:admin|agent')->name('food');
Route::get('/food/edit/{name}', [App\Http\Controllers\FoodsController::class, 'edit'])->middleware('role:admin|agent')->name('food.edit');
Route::put('/food/update', [App\Http\Controllers\FoodsController::class, 'update'])->middleware('role:admin|agent')->name('food.update');
Route::delete('/food/delete/{name}', [App\Http\Controllers\FoodsController::class, 'destroy'])->middleware('role:admin')->name('food.distroy');
Route::get('/food/form', [App\Http\Controllers\FoodsController::class, 'create'])->middleware('role:admin|agent')->name('foodForm');
Route::post('/food/store', [App\Http\Controllers\FoodsController::class, 'store'])->middleware('role:admin|agent')->name('foodStore');
//
Route::get('/order', [App\Http\Controllers\OrdersController::class, 'index'])->middleware('role:admin|agent')->name('order');
Route::get('/order/today', [App\Http\Controllers\HomeController::class, 'indexx'])->middleware('role:admin|agent')->name('order.today');
Route::get('/order/code', [App\Http\Controllers\HomeController::class, 'indexxx'])->middleware('role:admin|agent')->name('order.code');
Route::get('/order/view', [App\Http\Controllers\OrdersController::class, 'view'])->name('order.view');
Route::get('/order/my', [App\Http\Controllers\OrdersController::class, 'show'])->name('order.my');
Route::get('/order/form', [App\Http\Controllers\OrdersController::class, 'create'])->name('orderForm');
Route::post('/order/store', [App\Http\Controllers\OrdersController::class, 'store'])->name('orderStore');
Route::get('/order/formC', [App\Http\Controllers\OrdersController::class, 'createC'])->middleware('role:admin|agent')->name('orderFormC');
Route::post('/order/storeC', [App\Http\Controllers\OrdersController::class, 'storeC'])->middleware('role:admin|agent')->name('orderStoreC');
Route::get('/order/edit/{id}', [App\Http\Controllers\OrdersController::class, 'edit'])->name('order.edit');
Route::post('/order/update', [App\Http\Controllers\OrdersController::class, 'update'])->name('order.update');

Route::get('/clients', [App\Http\Controllers\UsersController::class, 'index'])->middleware('role:admin|agent')->name('clients');
Route::get('/client', [App\Http\Controllers\UsersController::class, 'show'])->middleware('role:admin')->name('client');
Route::get('/clientsU', [App\Http\Controllers\UsersController::class, 'shows'])->middleware('role:admin')->name('clientsU');
Route::post('/client/update', [App\Http\Controllers\UsersController::class, 'update'])->middleware('role:admin')->name('client.update');
Route::post('/client/cash', [App\Http\Controllers\UsersController::class, 'cash'])->middleware('role:admin')->name('client.cash');
Route::post('/clientsU/update', [App\Http\Controllers\UsersController::class, 'updates'])->middleware('role:admin')->name('clientsU.update');

});
Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
