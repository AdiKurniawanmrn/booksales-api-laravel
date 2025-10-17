<?php

namespace App\Http\Controllers;
use App\Models\Genres;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GenresController extends Controller
{
    public function index()
    {
        $genres = Genres::all();

         if($genres->isEmpty()){
            return response()->json([
                "seccess"=> true,
                "message"=> "resource data not found"
            ],200);
        }

        return response()->json([
            "success" => true,
            "message" => "get All Resource",
            "data" => $genres
        ], 200);
    }

     public function store(Request $request){
        //validator
        $validator = Validator::make($request->all(),[
            'name'=> 'required|string|max:255',
            'description'=> 'required|string',

        ]);
        // cek validator eror

        if ($validator->fails()) {
            return response()->json([
                'success'=> false,
                'message'=> $validator->errors()
            ], 422);
        }
        //isert data
        $genres = Genres::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        //menampilkan pesan (response)
        return response()->json([
            'success' => true,
            'message' => 'genres created successfully',
            'data' => $genres
        ], 200);

    }
}
