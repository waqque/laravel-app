<?php

use App\Http\Controllers\Api\PostApiController;
use Illuminate\Support\Facades\Route;

Route::get('/posts', [PostApiController::class, 'index'])->name('api.posts.index');
Route::post('/posts', [PostApiController::class, 'store'])->name('api.posts.store');
Route::get('/posts/{id}', [PostApiController::class, 'show'])->name('api.posts.show');
Route::put('/posts/{id}', [PostApiController::class, 'update'])->name('api.posts.update');
Route::delete('/posts/{id}', [PostApiController::class, 'destroy'])->name('api.posts.destroy');
Route::post('/posts/{id}/restore', [PostApiController::class, 'restore'])->name('api.posts.restore');
