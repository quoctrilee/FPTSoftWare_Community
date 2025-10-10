<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;


Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/verify-email', [RegisterController::class, 'verifyEmail'])->name('verify.email');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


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

    // post manage
    Route::post('/post/{post}/update', [PostController::class, 'updatePost'])->name('post.update');
    Route::post('/post/{post}/delete', [PostController::class, 'deletePost'])->name('post.delete');

    // search
    Route::get('/search-view', [SearchController::class, 'index'])->name('search-view');
    Route::get('/search/{search?}', [SearchController::class, 'search'])->name('search');

    // friend
    Route::post('/manage-friend', [FriendController::class, 'manageFriend'])->name('manage-friend');

    // notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications-page', [NotificationController::class, 'page'])->name('notifications.page');
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'delete'])->name('notifications.delete');
    Route::delete('/notifications', [NotificationController::class, 'deleteAll'])->name('notifications.delete-all');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');

    // profile
    Route::get('/{username}/friends', [FriendController::class, 'index'])->name('friends');
    Route::get('/{username}/info', [ProfileController::class, 'info'])->name('profile.info');
    Route::get('/{username}/followers', [ProfileController::class, 'followers'])->name('profile.followers');
    Route::get('/{username}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::get('{username}', [ProfileController::class, 'index'])->name('profile');
});
