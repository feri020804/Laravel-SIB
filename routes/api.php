<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// route books
Route::apiResource ('/books', BookController::class);

// route author
Route::apiResource('/authors', AuthorController::class);

// route genre 
Route::apiResource('/genres', GenreController::class);