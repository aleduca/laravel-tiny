<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'create'])
	->name('post.create');

Route::post('/post', [PostController::class, 'store'])
	->name('post.store');

Route::post('/upload-image', [PostController::class, 'upload'])
	->name('post.upload');
