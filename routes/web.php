<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/public/search', [SearchController::class, 'index'])->name('public.search');
Route::get('/public.profile', function () {
    return view('public.profile');
})->name('public.profile');

Route::get('/auth.login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/admin.dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard')->middleware('auth');
Route::resource('/admin', AdminController::class);

Route::resource('/posts', PostController::class);
Route::resource('/tags', TagController::class);
Route::resource('/categories', CategoryController::class);
Route::resource('/public', HomeController::class);
