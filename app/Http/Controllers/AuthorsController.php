<?php

namespace App\Http\Controllers;
use App\Models\Authors;

class AuthorsController extends Controller
{
    public function index()
    {
        $authors = Authors::all();

         return response()->json([
            "success" => true,
            "message" => "get All Resource",
            "data" => $authors
        ], 200);
    }

}
