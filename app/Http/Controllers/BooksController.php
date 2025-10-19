<?php

namespace App\Http\Controllers;
use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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

     public function show(string $id) {
       $books = Books::find($id);

       if(!$books){
        return response()->json([
            'success'=>false,
            'message'=>'resource not found',

        ], 404);
       }

       return response()->json([
        'success'=> true,
        'message' => 'get detail resource',
        'data'=> $books

       ], 200);
    }

    public function update(string $id, Request $request){
        //1 mencari data

        $books = Books::find($id);

        if(!$books){
        return response()->json([
            'success'=>false,
            'message'=>'resource not found',

        ], 404);
       }
        //2 Melakukan validasi untuk update

        $validator = Validator::make($request->all(),[
            'title'=> 'required|string|max:255',
            'description'=> 'required|string',
            'price'=> 'required|numeric',
            'stock'=> 'required|integer',
            'cover_photo'=> 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'genres_id'=> 'required|exists:genres,id',
            'authors_id'=> 'required|exists:authors,id',
        ]);

         if ($validator->fails()) {
            return response()->json([
                'success'=> false,
                'message'=> $validator->errors()
            ], 422);
        }

        // 3 siapkan data yang akan di update
         $data=[
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'genres_id' => $request->genres_id,
            'authors_id' => $request->authors_id,
        ];
        //4 handle image(uploud dan delete)

        if($request->hasFile('cover_photo')){
            $image= $request->file('cover_photo');
            $image->store('books','public');

            if($books->cover_photo){
            Storage::disk('public') ->delete('books/' . $books->cover_photo);
            }

            $data['cover_photo'] = $image->hashName();
        }
        // 5 update sata baru ke dalam database
        $books->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Book update successfully',
            'data' => $books
        ], 200);
    }

    public function destroy(string $id){
        $books = Books::find($id);
         //delete from storage
        if(!$books){
        return response()->json([
            'success'=>false,
            'message'=>'resource not found',

        ], 404);
       }

       if($books->cover_photo){
        Storage::disk('public') ->delete('books/' . $books->cover_photo);
       }

        $books ->delete();

        return response()->json([
        'success'=> true,
        'message' => 'delete resource successfull',

       ], 200);
    }
}
