<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\RiceCategoryController;
use App\Models\RiceCategory;
use App\Http\Controllers\RiceProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/Rice-store', [AuthController::class, 'login'])->name('login');
Route::post('/Rice-store', [AuthController::class, 'authenticate'])->name('login.post');
Route::get('/home', [RiceProductController::class, 'home'])->name('home');
Route::get('/rice/create', [RiceProductController::class, 'create'])->name('rice.create');
Route::post('/rice/store', [RiceProductController::class, 'store'])->name('rice.store');
Route::get('/rice/edit/{id}', [RiceProductController::class, 'edit'])->name('rice.edit');
Route::put('/rice/update/{id}', [RiceProductController::class, 'update'])->name('rice.update');
Route::delete('/rice/delete/{id}', [RiceProductController::class, 'destroy'])->name('rice.delete');


//Route::get('/order', [OrderItemController::class, 'index'])->name('order');

Route::get('/shop', [RiceProductController::class, 'shop'])->name('shop');
Route::post('/order/select/{id}', [OrderController::class, 'selectRice'])->name('order.store');