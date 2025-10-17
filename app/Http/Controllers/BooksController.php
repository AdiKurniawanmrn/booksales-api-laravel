<?php

namespace App\Http\Controllers;
use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class BooksController extends Controller
{
    public function index()
     {
        $books = Books::all();

        if($books->isEmpty()){
            return response()->json([
                "seccess"=> true,
                "message"=> "resource data not found"
            ],200);
        }
         return response()->json([
            "success" => true,
            "message" => "get All Resource",
            "data" => $books
        ], 200);
    }

       public function store(Request $request){
        //validator
        $validator = Validator::make($request->all(),[
            'title'=> 'required|string|max:255',
            'description'=> 'required|string',
            'price'=> 'required|numeric',
            'stock'=> 'required|integer',
            'cover_photo'=> 'required|image|mimes:jpeg,jpg,png|max:2048',
            'genres_id'=> 'required|exists:genres,id',
            'authors_id'=> 'required|exists:authors,id',


        ]);
        // cek validator eror

        if ($validator->fails()) {
            return response()->json([
                'success'=> false,
                'message'=> $validator->errors()
            ], 422);
        }

        // uploud imagee
        $image= $request->file('cover_photo');
        $image->store('books','public');
        //isert data
        $books = Books::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'cover_photo' => $image->hashName(),    
            'genres_id' => $request->genres_id,
            'authors_id' => $request->authors_id,
        ]);

        //menampilkan pesan (response)
        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
            'data' => $books
        ], 200);

    }
}
