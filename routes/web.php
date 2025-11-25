<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\LikeController;
use Illuminate\Support\Facades\Route;

// Redirect root to tweets index
Route::get('/', function () {
    return redirect()->route('tweets.index');
});

// Public routes - anyone can view tweets
Route::get('/tweets', [TweetController::class, 'index'])->name('tweets.index');
Route::get('/tweets/{tweet}', [TweetController::class, 'show'])->name('tweets.show');
Route::get('/users/{userId}/tweets', [TweetController::class, 'userTweets'])->name('users.tweets');

// Protected routes - only authenticated users
Route::middleware('auth')->group(function () {
    // Dashboard redirects to tweets
    Route::get('/dashboard', function () {
        return redirect()->route('tweets.index');
    })->name('dashboard');

    // Tweet routes
    Route::get('/tweets/create/new', [TweetController::class, 'create'])->name('tweets.create');
    Route::post('/tweets', [TweetController::class, 'store'])->name('tweets.store');
    Route::get('/tweets/{tweet}/edit', [TweetController::class, 'edit'])->name('tweets.edit');
    Route::put('/tweets/{tweet}', [TweetController::class, 'update'])->name('tweets.update');
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy'])->name('tweets.destroy');

    // Like routes
    Route::post('/tweets/{tweet}/like', [LikeController::class, 'toggle'])->name('tweets.like');

    // User profile routes
    Route::get('/my-profile', [TweetController::class, 'userTweets'])->name('profile.tweets');

    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
