<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// -----------------------------------------------
// akses untuk semua orang bahkan yang belum melakukan autentikasi

Route::apiResource ('/books', BookController::class)->only(['index', 'show']);
    
Route::apiResource('/genres', GenreController::class)->only(['index', 'show']);

Route::apiResource('/authors', AuthorController::class)->only(['index', 'show']);


Route::middleware(['auth:api'])->group(function () {
    // akses untuk yang sudah login bisa mengakses logout 

    Route::post('/logout', [AuthController::class, 'logout']);

    
    // middleware untuk akses admin , untuk menambah , update, dan delete data
    Route::middleware(['role:admin'])->group(function () {
        

        Route::apiResource('/books', BookController::class)->only(['store', 'update', 'delete']);

        Route::apiResource('/authors', AuthorController::class)->only(['store', 'update', 'delete']);

        Route::apiResource('/genres', GenreController::class)->only(['store', 'update', 'delete']);
    });
});
