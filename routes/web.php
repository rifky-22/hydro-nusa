<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [HomeController::class, 'products'])->name('products.index');
Route::post('/masuk', [HomeController::class, 'loginDemo'])->name('login.demo');
Route::post('/hubungi-kami', [HomeController::class, 'sendMessage'])->name('contact.send');
