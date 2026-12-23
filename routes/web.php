<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikesController;
use App\Http\Controllers\SavesController;


Route::get('/', [HomeController::class , 'getArticle']);
Route::get('/category', [categoryController::class, 'getCategoryName']);
Route::get('/explore', [ExploreController::class, 'getPublicArticle']);

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/main', fn () => view('dashboard.main-dashboard'))->name('dashboard.main-dashboard');
    Route::get('/manage', [ArticleController::class, 'index'])->name('dashboard.manage');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // /write dan /form tetap bisa dipakai supaya link lama tidak rusak
    Route::get('/write', [ArticleController::class, 'create']);
    Route::get('/article/{article}/edit', [ArticleController::class, 'edit'])->name('article.edit');
    Route::redirect('/form', '/write');

    Route::get('/article/{article}' , [ArticleController::class , 'show'])->whereNumber('article')->name('article.show');
    Route::resource('article', ArticleController::class)->except(['index', 'show']);
});


Route::middleware('auth')->group(function () {
    Route::post('/article/{article}/like', [LikesController::class, 'toggle'])->name('article.like');
    Route::post('/article/{article}/save', [SavesController::class, 'toggle'])->name('article.save');
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
