<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BooksController;
use App\Http\Controllers\AuthorsController;
use App\Http\Controllers\GenresController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/books',[BooksController::class, 'index']);
Route::post('/books',[BooksController::class, 'store']);

Route::get('/authors', [AuthorsController::class, 'index']);
Route::post('/authors', [AuthorsController::class, 'store']);

Route::get('/genres', [GenresController::class, 'index']);
Route::post('/genres', [GenresController::class, 'store']);
