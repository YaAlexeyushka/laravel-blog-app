<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

Route::get('/', [PostController::class, 'index'])->name('home');

Route::resource('posts', PostController::class);

Route::post('posts/{post}/publish', [PostController::class, 'publish'])
    ->name('posts.publish');

Route::post('posts/{post}/unpublish', [PostController::class, 'unpublish'])
    ->name('posts.unpublish');

Route::post('posts/{post}/comments', [CommentController::class, 'store'])
    ->name('comments.store');

Route::get('comments/moderate', [CommentController::class, 'moderate'])
    ->name('comments.moderate');

Route::post('comments/{comment}/approve', [CommentController::class, 'approve'])
    ->name('comments.approve');

Route::post('comments/{comment}/reject', [CommentController::class, 'reject'])
    ->name('comments.reject');

Route::delete('comments/{comment}', [CommentController::class, 'destroy'])
    ->name('comments.destroy');
