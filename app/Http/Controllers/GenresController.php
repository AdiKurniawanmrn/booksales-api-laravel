<?php

namespace App\Http\Controllers;
use App\Models\Genres;
class GenresController extends Controller
{
    public function index()
    {
        $genres = Genres::all();

        return response()->json([
            "success" => true,
            "message" => "get All Resource",
            "data" => $genres
        ], 200);
    }
}
