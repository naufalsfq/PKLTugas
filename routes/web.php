<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Route utama diarahkan ke daftar buku
Route::get('/', [BookController::class, 'index']);

// Resource routes untuk semua operasi CRUD
Route::resource('books', BookController::class);
