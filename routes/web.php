<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Models\Friend;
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
    // home
    Route::get('/', [PostController::class, 'index'])->name('home');
    Route::get('/load-more-posts', [PostController::class, 'loadMorePosts'])->name('load-more-posts');
    Route::get('/load-more-posts-profile', [ProfileController::class, 'loadMorePosts'])->name('load-more-posts-profile');

    // like, comment, create post
    Route::post('/like-post', [PostController::class, 'likePost'])->name('like-post');
    Route::get('/post/{post_id}', [PostController::class, 'getCommentPost'])->name('get-comment-post');
    Route::post('/comment', [PostController::class, 'comment'])->name('comment');
    Route::post('/create-post', [PostController::class, 'createPost'])->name('create-post');

    // search
    Route::get('/search-view', [SearchController::class, 'index'])->name('search-view');
    Route::get('/search/{search?}', [SearchController::class, 'search'])->name('search');

    // friend
    Route::post('/manage-friend', [FriendController::class, 'manageFriend'])->name('manage-friend');

    // profile
    Route::get('{username}', [ProfileController::class, 'index'])->name('profile');
    Route::get('/{username}/friends', [FriendController::class, 'index'])->name('friends');
});
