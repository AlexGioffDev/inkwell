<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


// Only if not authenticated can see this page!
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});


// Page Private Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('posts', PostController::class)->except(['index', 'show']);
});

// Page Private
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('posts/{post}/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});



// Everyone
Route::get('/', [PostController::class, 'index'])->name('index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
