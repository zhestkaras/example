<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});
////Route::get('/posts', [\App\Http\Controllers\FrontController::class, 'showPosts']);
//Route::get('/category/{id}', [\App\Http\Controllers\FrontController::class, 'showCategoryPosts']);
//Route::get('/post/{id}', [\App\Http\Controllers\FrontController::class, 'showPost']);


Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware(['auth'])->group(function () {
    Route::get('/home', [PostController::class, 'index'])->name('home');
    Route::resource('posts', PostController::class)->except(['index', 'show']);
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
});
