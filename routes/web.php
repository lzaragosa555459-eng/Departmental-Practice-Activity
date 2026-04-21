<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RiceCategoryController;
use App\Models\RiceCategory;
use App\Http\Controllers\RiceProductController;
use Illuminate\Support\Facades\Route;

Route::get('/Rice-store', [AuthController::class, 'login'])->name('rice');  
Route::post('/home', [RiceProductController::class, 'home'])->name('login');
Route::get('/rice/create', [RiceProductController::class, 'create'])->name('rice.create');
Route::post('/rice/store', [RiceProductController::class, 'store'])->name('rice.store');
Route::get('/rice/edit/{id}', [RiceProductController::class, 'edit'])->name('rice.edit');
Route::put('/rice/update/{id}', [RiceProductController::class, 'update'])->name('rice.update');
Route::delete('/rice/delete/{id}', [RiceProductController::class, 'destroy'])->name('rice.delete');