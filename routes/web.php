<?php

use App\Presentation\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Presentation\Http\Controllers\Admin\DashboardController;
use App\Presentation\Http\Controllers\Admin\FollowController as AdminFollowController;
use App\Presentation\Http\Controllers\Admin\LikeController as AdminLikeController;
use App\Presentation\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Presentation\Http\Controllers\Admin\PostController as AdminPostController;
use App\Presentation\Http\Controllers\Admin\UserController as AdminUserController;
use App\Presentation\Http\Controllers\CommentController;
use App\Presentation\Http\Controllers\FeedController;
use App\Presentation\Http\Controllers\MessageController;
use App\Presentation\Http\Controllers\PostController;
use App\Presentation\Http\Controllers\ProfileController;
use App\Presentation\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome', ['canLogin' => true, 'canRegister' => true]))->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [FeedController::class, 'index'])->name('dashboard');
    Route::get('/feed', [FeedController::class, 'index'])->name('feed');

    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::post('/posts/photo-preview', [PostController::class, 'photoPreview'])->middleware('throttle:30,1')->name('posts.photo-preview');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/posts/{post}/like', [PostController::class, 'like'])->name('posts.like');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/follow', [UserController::class, 'follow'])->name('users.follow');
    Route::delete('/users/{user}/follow', [UserController::class, 'unfollow'])->name('users.unfollow');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{user}/read', [MessageController::class, 'read'])->name('messages.read');
    Route::post('/messages/{user}', [MessageController::class, 'store'])->name('messages.store');

    Route::middleware('role:admin,manager')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
        Route::get('/posts/{post}/edit', [AdminPostController::class, 'edit'])->name('posts.edit');
        Route::put('/posts/{post}', [AdminPostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
        Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
        Route::get('/comments/{comment}/edit', [AdminCommentController::class, 'edit'])->name('comments.edit');
        Route::put('/comments/{comment}', [AdminCommentController::class, 'update'])->name('comments.update');
        Route::delete('/comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::get('/follows/{follow}/edit', [AdminFollowController::class, 'edit'])->name('follows.edit');
        Route::put('/follows/{follow}', [AdminFollowController::class, 'update'])->name('follows.update');
        Route::get('/follows', [AdminFollowController::class, 'index'])->name('follows.index');
        Route::delete('/follows/{follow}', [AdminFollowController::class, 'destroy'])->name('follows.destroy');
        Route::get('/likes/{like}/edit', [AdminLikeController::class, 'edit'])->name('likes.edit');
        Route::put('/likes/{like}', [AdminLikeController::class, 'update'])->name('likes.update');
        Route::get('/likes', [AdminLikeController::class, 'index'])->name('likes.index');
        Route::delete('/likes/{like}', [AdminLikeController::class, 'destroy'])->name('likes.destroy');
        Route::get('/messages/{message}/edit', [AdminMessageController::class, 'edit'])->name('messages.edit');
        Route::put('/messages/{message}', [AdminMessageController::class, 'update'])->name('messages.update');
        Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    });
});

require __DIR__.'/auth.php';
