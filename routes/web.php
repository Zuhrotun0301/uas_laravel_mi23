<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;

// home page shows product catalog
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// about page
Route::get('/about', [PageController::class, 'about'])->name('pages.about');

// authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// admin dashboard
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// category management
Route::resource('categories', CategoryController::class)->only(['index','store','destroy']);
