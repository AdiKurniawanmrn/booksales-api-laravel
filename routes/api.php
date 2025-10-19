<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\GenresController;
use App\Models\Authors;
use App\Models\Books;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//menggunakan route apiresurce untuk mendeklarasikan route books secara otomatis(get, post, put, show , delete)
Route::apiResource('books', BooksController::class);

//menggunakan route apiresurce untuk mendeklarasikan route authors secara otomatis(get, post, put, show , delete)
Route::apiResource('authors', AuthorsController::class);

//menggunakan route apiresurce untuk mendeklarasikan route genrres secara otomatis(get, post, put, show , delete)
Route::apiResource('genres', GenresController::class);
