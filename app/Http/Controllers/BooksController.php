<?php

namespace App\Http\Controllers;
use App\Models\Books;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function index()
     {
        $data = new Books();
        $books = $data->getBooks();

        return view('books', ['books' => $books]);
    }
}
