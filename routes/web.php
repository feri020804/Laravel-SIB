<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// route books
Route::get('/books', [BookController::class, 'index']);

// route author
Route::get('/authors', [AuthorController::class, 'index']);

// route genre 
Route::get('/genres', [GenreController::class, 'index']);
