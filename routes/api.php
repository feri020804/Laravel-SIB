<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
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
    
    // route untuk costumer menambahkan, merubah dan menampilkan detail data mereka 
    Route::apiResource('/transactions', TransactionController::class)->only([ 'store', 'show', 'update']);
    
    
    // middleware untuk akses admin , untuk menambah , update, dan delete data
    Route::middleware(['role:admin'])->group(function () {
        // admin hanya dapat menampilkan seluruh data dan menghapus data
        Route::apiResource('/transactions', TransactionController::class)->only(['index', 'destroy']);
        
        // hanya admin yang dapaat membuat crud 
        Route::apiResource('/books', BookController::class)->only(['store', 'update', 'delete']);
        
        Route::apiResource('/authors', AuthorController::class)->only(['store', 'update', 'delete']);
        
        Route::apiResource('/genres', GenreController::class)->only(['store', 'update', 'delete']);
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});
