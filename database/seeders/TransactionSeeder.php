<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::create([
            'order_number'=> 'ORD_001',
            'customer_id'=> 2,
            'books_id'=> 2,
            'total_amount'=> 250000.00,

        ]);
        Transaction::create([
            'order_number'=> 'ORD_002',
            'customer_id'=> 2,
            'books_id'=> 2,
            'total_amount'=> 300000.00,

        ]);
    }
}
