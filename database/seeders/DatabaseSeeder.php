<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $this->call([
        GenresSeeder::class,
        BooksSeeder::class,
        AuthorsSeeder::class,
        UserSeeder::class,
        TransactionSeeder::class,
       ]);
    }
}
