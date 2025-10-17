<?php

namespace App\Http\Controllers;
use App\Models\Authors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class AuthorsController extends Controller
{
    public function index()
    {
        $authors = Authors::all();

         if($authors->isEmpty()){
            return response()->json([
                "seccess"=> true,
                "message"=> "resource data not found"
            ],200);
        }
         return response()->json([
            "success" => true,
            "message" => "get All Resource",
            "data" => $authors
        ], 200);
    }

    public function store(Request $request){
        //validator
        $validator = Validator::make($request->all(),[
            'name'=> 'required|string|max:255',
            'bio'=> 'required|string',

        ]);
        // cek validator eror

        if ($validator->fails()) {
            return response()->json([
                'success'=> false,
                'message'=> $validator->errors()
            ], 422);
        }
        //isert data
        $authors = Authors::create([
            'name' => $request->name,
            'bio' => $request->bio,
        ]);

        //menampilkan pesan (response)
        return response()->json([
            'success' => true,
            'message' => 'Authors created successfully',
            'data' => $authors
        ], 200);

    }
}
