<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\user\UserController;
use App\Http\Controllers\admin\ArticleController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\MediacenterController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Home Page
Route::get('/', function () {
    return view('index');
});

// User Authentication
Route::get('/login', [UserController::class, 'index'])->name('login');
Route::post('/login', [UserController::class, 'login']);

Route::get('/register', [UserController::class, 'registerForm'])->name('register');
Route::post('/register', [UserController::class, 'register']);

// Authenticated Routes
Route::middleware('auth')->group(function() {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});

// Admin CRUD Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function() {
    // Product CRUD
    Route::get('product', [ProductController::class, 'index'])->name('product.index');
    Route::get('product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('product', [ProductController::class, 'store'])->name('product.store');
    Route::get('product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('product/{product}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

    // Article CRUD
    Route::get('article', [ArticleController::class, 'index'])->name('admin.article.index');
    Route::get('article/create', [ArticleController::class, 'create'])->name('admin.article.create');
    Route::post('article', [ArticleController::class, 'store'])->name('admin.article.store');
    Route::get('article/{article}/edit', [ArticleController::class, 'edit'])->name('admin.article.edit');
    Route::put('article/{article}', [ArticleController::class, 'update'])->name('admin.article.update');
    Route::delete('article/{article}', [ArticleController::class, 'destroy'])->name('admin.article.destroy');

    // Mediacenter CRUD
    Route::get('mediacenter', [MediacenterController::class, 'index'])->name('mediacenter.index');
    Route::get('mediacenter/create', [MediacenterController::class, 'create'])->name('mediacenter.create');
    Route::post('mediacenter', [MediacenterController::class, 'store'])->name('mediacenter.store');
    Route::get('mediacenter/{mediacenter}/edit', [MediacenterController::class, 'edit'])->name('mediacenter.edit');
    Route::put('mediacenter/{mediacenter}', [MediacenterController::class, 'update'])->name('mediacenter.update');
    Route::delete('mediacenter/{mediacenter}', [MediacenterController::class, 'destroy'])->name('mediacenter.destroy');
    Route::get('mediacenter/{mediacenter}', [MediacenterController::class, 'show'])->name('mediacenter.show');
});