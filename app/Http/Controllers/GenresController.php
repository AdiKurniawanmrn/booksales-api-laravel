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

    public function show(string $id){
        $genres = Genres::find($id);
        if(!$genres){
            return response()->json([
            'success'=>false,
            'message'=>'resource not found',

        ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'genres created successfully',
            'data' => $genres
        ], 200);
    }

    public function update(string $id,Request $request )
    {

        //mencari data genres berdasarkan id
        $genres = Genres::find($id);

        if (!$genres) {
            return response()->json([
                'success' => false,
                'message' => 'Genres not found',
            ], 404);
        }
        // validasi: jika data tidak ditemukan
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description'=> 'required|string',
        ]);

         if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ], 422);
        }
        //menyimpan data yang akan di update
         $data=[
            'name' => $request->name,
            'description' => $request->description,

        ];
        //update data baru
        $genres->update($data);
         return response()->json([
            'success' => true,
            'message' => 'Genres updated successfully',
            'data' => $genres
        ], 200);

    }

    public function destroy(string $id){
        $genres = Genres::find($id);
         //delete from storage
        if(!$genres){
        return response()->json([
            'success'=>false,
            'message'=>'resource not found',

        ], 404);
       }

        $genres ->delete();

        return response()->json([
        'success'=> true,
        'message' => 'delete resource successfull',

       ], 200);
    }

}
