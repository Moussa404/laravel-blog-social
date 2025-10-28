<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use PHPUnit\Framework\Attributes\PostCondition;
use App\Http\Controllers\NotificationController;

// Home page
Route::get('/', [PostController::class, 'index'])->name('home');

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
//Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
//Route::post('/login', [AuthController::class, 'login']);
//Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Post routes (public)
Route::get('/profile/{user}', [PostController::class, 'profile'])->name('profile');
// Post routes (protected)
Route::middleware('auth')->group(function () {
    Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('posts', [PostController::class, 'store'])->name('posts.store');

    Route::get('posts/{post}/edit', [PostController::class, 'edit'])
        ->middleware('can:update,post')->name('posts.edit');
    Route::put('posts/{post}', [PostController::class, 'update'])
        ->middleware('can:update,post')->name('posts.update');
    Route::delete('posts/{post}', [PostController::class, 'destroy'])
        ->middleware('can:delete,post')->name('posts.destroy');
    Route::get('posts/{post}', [PostController::class, 'show'])
        ->middleware('can:view,post')->name('posts.show');
    Route::get('media/{post}', [PostController::class, 'getMedia'])
        ->middleware('can:view,post')->name('posts.getMedia');
    // Comment routes
    Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('comments/{comment}', [CommentController::class, 'destroy'])
        ->middleware('can:delete,comment')->name('comments.destroy');

    // Like routes
    Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->name('posts.like');
});
Route::resource('posts', PostController::class)->only(['index']);

Route::get('/settings', [UserController::class, 'settings'])->middleware('auth')->name('settings');

Route::put('/settings/privacy', [UserController::class, 'updatePrivacy'])->middleware('auth');

Route::get('/notifications', [NotificationController::class, 'show']);
//Route by a specific user, by  a general condition
//Specific Action, on a Specific Object, by a Specific User

Route::put('/post/{post}/privacy', [PostController::class, 'changePrivacy'])->middleware(['auth', 'can:changePrivacy,post']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile2', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile2', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile2', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';