<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortalController::class, 'home'])->name('home');
Route::get('/news', [PortalController::class, 'news'])->name('news');
Route::get('/updates', [PortalController::class, 'updates'])->name('updates');
Route::get('/cards', [PortalController::class, 'cards'])->name('cards');
Route::get('/decks', [PortalController::class, 'decks'])->name('decks');
Route::get('/shop', [PortalController::class, 'shop'])->name('shop');
Route::get('/cart', [PortalController::class, 'cart'])->name('cart');
Route::post('/cart/{product}', [PortalController::class, 'addCart'])->name('cart.add');
Route::post('/cart/{product}/remove', [PortalController::class, 'removeCart'])->name('cart.remove');
Route::middleware('guest')->group(function () {
    Route::get('/register', [AccountController::class, 'registerForm'])->name('register');
    Route::post('/register', [AccountController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AccountController::class, 'loginForm'])->name('login');
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:10,1');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');
    Route::post('/decks', [PortalController::class, 'saveDeck'])->name('decks.save');
    Route::delete('/decks/{deck}', [PortalController::class, 'deleteDeck'])->name('decks.delete');
    Route::get('/admin', [PortalController::class, 'admin'])->name('admin');
    Route::post('/admin/articles', [PortalController::class, 'storeArticle'])->name('admin.articles.store');
    Route::delete('/admin/articles/{article}', [PortalController::class, 'deleteArticle'])->name('admin.articles.delete');
});
