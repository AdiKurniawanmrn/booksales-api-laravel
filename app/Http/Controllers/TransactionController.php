<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index()
     {
        $transactions = Transaction::with('user','books')->get();

        if($transactions->isEmpty()){
            return response()->json([
                "seccess"=> true,
                "message"=> "resource data not found"
            ],200);
        }
         return response()->json([
            "success" => true,
            "message" => "get All Resource",
            "data" => $transactions
        ], 200);
    }

    public function store(Request $request){
        // 1 validator dan cek valiator
        $validator = Validator::make($request->all(),[
            'books_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success'=> false,
                'message' => 'Validation Erors',
                'data'=> $validator->errors()
            ], 422);
        }

        // 2 generate order number | unique | ORD_003
        $uniqueCode = "ORD." . strtoupper(uniqid());

        // 3 ambil user yang sedang login dan cek login (apakah ada data user?)
        $user = auth('api')->user();
         if (!$user) {
            return response()->json([
                'success'=> false,
                'message' => 'Unauthorization ',
            ], 401);
        }
        // 4 mencari data buku menggunakan request
        $books = Books::find($request->books_id);
        // 5 cek stock buku
        if($books->stock < $request->quantity) {
            return response()->json([
                'success'=> false,
                'message' => 'stok barang tidak cukup ',
            ], 401);
        }
        // 6 hitung total harga = pprice * quantity
        $TotalAmount = $books->price * $request->quantity;

        // 7 kurangi stock buku (upate)
        $books->stock -= $request->quantity;
        $books->save();
        // 8 timpan data transaksi
        $transactions = Transaction::create([
            'order_number' => $uniqueCode,
            'customer_id' => $user->id,
            'books_id' => $request->books_id,
            'total_amount'=> $TotalAmount,
        ]);
        return response()->json([
                'success'=> true,
                'message' => ' transaction successfully ',
                'data' => $transactions
            ], 201);
    }

    public function show($id)
    {
        $user = auth('api')->user();
        $transaction = Transaction::with('user', 'books')
            ->where('id', $id)
            ->where('customer_id', $user->id)
            ->first();

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found or not authorized'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaction detail retrieved successfully',
            'data' => $transaction
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'books_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success'=> false,
                'message' => 'Validation Errors',
                'data'=> $validator->errors()
            ], 422);
        }

        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        $books = Books::find($request->books_id);
        if ($books->stock < $request->quantity) {
            return response()->json([
                'success'=> false,
                'message' => 'Stock not sufficient'
            ], 400);
        }

        $totalAmount = $books->price * $request->quantity;
        $books->stock -= $request->quantity;
        $books->save();

        $transaction->update([
            'books_id' => $request->books_id,
            'total_amount' => $totalAmount,
        ]);

        return response()->json([
            'success'=> true,
            'message'=> 'Transaction updated successfully',
            'data'=> $transaction
        ], 200);
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ], 404);
        }

        $transaction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted successfully'
        ], 200);
    }
}
