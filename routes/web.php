<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

Route::view('/faq', 'faq')->name('faq');

Route::get('/products/category/{name}', [ProductController::class, 'category'])
    ->whereIn('name', ['accessories', 'audio', 'smart'])
    ->name('products.category');

Route::resource('products', ProductController::class)->only(['index', 'show']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [ProductController::class, 'adminProducts'])->name('products');
});

Route::fallback(function () {
    return response()->view('not-found', [], 404);
});
