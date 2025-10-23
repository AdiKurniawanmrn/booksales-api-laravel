<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\TransactionController;
use App\Models\Authors;
use App\Models\Books;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

//menggunakan route apiresurce untuk mendeklarasikan route books secara otomatis(get, post, put, show , delete)

Route::apiResource('books', BooksController::class)->only(['index','show']);
Route::apiResource('genres', GenresController::class)->only(['index','show']);
Route::apiResource('authors', AuthorsController::class)->only(['index','show']);


Route::middleware(['auth:api'])->group(function(){
    Route::middleware(['role:admin'])->group(function(){
        Route::apiResource('books', BooksController::class)->only(['store','update','destroy']);
    });

});

Route::middleware(['apiauth:'])->group(function(){
    Route::middleware(['role:admin'])->group(function(){
        Route::apiResource('genres', GenresController::class)->only(['store','update','destroy']);
    });
});
Route::middleware(['auth:api'])->group(function(){
    Route::middleware(['role:admin'])->group(function(){
        Route::apiResource('authors', AuthorsController::class)->only(['store','update','destroy']);
    });
});

Route::middleware(['role:customer'])->group(function(){
    Route::apiResource('transactions', TransactionController::class)->only(['update','store','show']);
});

    Route::middleware(['role:admin'])->group(function(){
    Route::apiResource('transactions', TransactionController::class)->only(['index','destroy']);
});

