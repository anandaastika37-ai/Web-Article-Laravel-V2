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
Route::get('/login' , function() {
    return view('auth.login');
});
Route::get('/signUp' , function() {
    return view('auth.signup');
});

Route::middleware('guest')->group(function(){
    Route::get('/register' , [AuthController::class , 'showRegister'])->name('register');
    Route::post('/register' , [AuthController::class , 'register']);
    Route::get('/login' , [AuthController::class , 'showLogin'])->name('login');
    Route::post('/login' , [AuthController::class , 'login']);
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard' , fn() => view('dashboard.main-dashboard'))->name('dashboard');
    Route::post('/logout' , [AuthController::class , 'logout'])->name('logout');
});
