<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\categoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/category', [categoryController::class, 'getCategoryName']);
Route::get('/explore', [ArticleController::class , 'index']);
Route::get('/write', function() {
    return view('dashboard.form.create');
});

Route::middleware('guest')->group(function(){
    Route::get('/register' , [AuthController::class , 'showRegister'])->name('register');
    Route::post('/register' , [AuthController::class , 'register']);
    Route::get('/login' , [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login' , [AuthController::class , 'login']);
});

Route::middleware('auth')->group(function(){
    Route::get('/main' , fn() => view('dashboard.main-dashboard'))->name('dashboard.main-dashboard');
    Route::get('/manage' , fn() => view('dashboard.manage'))->name('dashboard.manage');
    Route::post('/logout' , [AuthController::class , 'logout'])->name('logout');

    route::get('/manage' , fn() => redirect()->route('dashboard.manage'));
    Route::resource('article' , ArticleController::class)->except(['show']);
});

