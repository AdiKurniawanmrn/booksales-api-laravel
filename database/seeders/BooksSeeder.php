<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Books;
class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Books::create([
            'title' => 'Harry Potter and the Sorcerers Stone',
            'description' => 'The first book in the Harry Potter series',
            'price' => 50000,
            'stock' => 50,
            'cover_photo'=>'harry_photer.jpg',
            'genres_id' => 1,
            'authors_id' => 1
        ]);
        Books::create([
            'title' => 'The Lord of the Rings',
            'description' => 'A classic fantasy novel by J.R.R Tolkien',
            'price' => 60000,
            'stock' => 60,
            'cover_photo'=> 'rings.jpg',
            'genres_id' => 2,
            'authors_id' => 2
        ]);
        Books::create([
            'title' => '1984',
            'description' => 'A dystopian novel by George Orwell',
            'price' => 40000,
            'stock' => 90,
            'cover_photo'=> 'dystopian.jpg',
            'genres_id' => 3,
            'authors_id' => 3
        ]);
        Books::create([
             'title' => 'The Hobbit',
            'description' => 'A fantasy novel by J.R.R Tolkien',
            'price' => 50000,
            'stock' => 50,
            'cover_photo'=> 'JJR.jpg',
            'genres_id' => 4,
            'authors_id' => 4
        ]);
        Books::create([
            'title' => 'The Hitchhikers Guide to the Galaxy',
            'description' => 'A comedy science fiction novel by Douglas Adams',
            'price' => 30000,
            'stock' => 20,
            'cover_photo'=> 'comedy_science.jpg',
            'genres_id' => 5,
            'authors_id' => 5
        ]);
    }
}
