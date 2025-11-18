<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PosController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('pos.index');
});

// POS main screen
Route::get('/pos', [PoSController::class, 'index'])->name('pos.index');

// Order creation (your OrderController::store)
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');