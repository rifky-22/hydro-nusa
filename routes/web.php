<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [HomeController::class, 'products'])->name('products.index');
Route::get('/masuk', [HomeController::class, 'loginPage'])->name('login.page');
Route::post('/hubungi-kami', [HomeController::class, 'sendMessage'])->name('contact.send');
