<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware(['auth'])->group(function () {
    Route::resource('posts', PostController::class);
});
Route::get('/blogs', [PostController::class, 'blogs'])->name('blogs');
Route::get('/blogs/{id}', [PostController::class, 'blog'])->name('blog.view');
