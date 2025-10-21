<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request){
        // 1. setup validator
        $validator = Validator::make($request->all(),[
            'name' =>  'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|min:8'

        ]);

        // 2 cek validator
        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }

        // 3 creater user
        $user = User::create([
            'name'=> $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        // 4 cek keberhasilan
        if($user){
            return response()->json([
                'success'=>true,
                'message'=> 'user created succesfully',
                'data'=>$user
            ],201);
        }

        // 5 cek gagal
        return response()->json([
            'success'=> false,
            'message'=> 'user created failed'
        ],409);
    }

    public function login(Request $request){
        //1 setup validator
        $validator = Validator::make($request->all(),[
            'email' => 'required|email',
            'password' => 'required'

        ]);

        //2 cek validator
        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }

        //3 get kredinsial dari request
        $credentials=$request->only('email','password');

        // 4 cek isfailed
        if(!$token = auth()->guard('api') ->attempt($credentials)){
            return response()->json([
                'success' => false,
                'message' => 'password yang anda masukan salah!'
            ],401);
        }
        //5 cek is sukses
        return response()->json([
            'success' => true,
            'message' => 'selamat anda berhasil login!',
            'user' => auth()->guard('api')->user(),
            'token'=> $token,
        ]);

    }

    public function logout(Request $request){
        // menggunakan try

        // 2 cek issuccess

        try {
            // 1 invalidate token
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json([
            'success' => true,
            'message' => 'selamat anda berhasil logout!',
            ],200);

        } catch (JWTException $e) {
            return response()->json([
                'success' => true,
            'message' => 'logout gagal!',
            ], 500);
        }
    }
}
