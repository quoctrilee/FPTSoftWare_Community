<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Profiler\Profile;

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);

// Route::middleware('guest')->group(function () {
//     Route::get('/login', function () {
//         return view('login');
//     })->name('login');

//     Route::post('/login', [LoginController::class, 'login']);
// });

Route::middleware('auth')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('home');
    Route::get('/load-more-posts', [PostController::class, 'loadMorePosts'])->name('load-more-posts');
    Route::get('/load-more-posts-profile', [ProfileController::class, 'loadMorePosts'])->name('load-more-posts-profile');
    Route::post('/like-post', [PostController::class, 'likePost'])->name('like-post');
    Route::get('/post/{post_id}', [PostController::class, 'getCommentPost'])->name('get-comment-post');
    Route::post('/comment', [PostController::class, 'comment'])->name('comment');
    Route::post('/create-post', [PostController::class, 'createPost'])->name('create-post');
    Route::get('{username}', [ProfileController::class, 'index'])->name('profile');
});
