<?php

use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\FolderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookmarkController::class, 'index'])->name('home');

Route::resource('bookmarks', BookmarkController::class);
Route::resource('folders', FolderController::class);
