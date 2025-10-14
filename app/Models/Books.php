<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    private $books = [
        [
            'title' => 'Harry Potter and the Sorcerers Stone',
            'description' => 'The first book in the Harry Potter series',
            'price' => 50000,
            'stock' => 50,
            'cover_photo' => 'harry_potter.jpg',
            'genre_id' => 1,
            'authors_id' => 1
        ],
        [
            'title' => 'The Lord of the Rings',
            'description' => 'A classic fantasy novel by J.R.R Tolkien',
            'price' => 60000,
            'stock' => 60,
            'cover_photo' => 'the_lords_of_the_rings.jpg',
            'genre_id' => 1,
            'authors_id' => 2
        ],
        [
            'title' => '1984',
            'description' => 'A dystopian novel by George Orwell',
            'price' => 40000,
            'stock' => 90,
            'cover_photo' => '1984.jpg',
            'genre_id' => 2,
            'authors_id' => 3
        ],
        [
            'title' => 'The Hobbit',
            'description' => 'A fantasy novel by J.R.R Tolkien',
            'price' => 50000,
            'stock' => 50,
            'cover_photo' => 'the_hobbit.jpg',
            'genre_id' => 3,
            'authors_id' => 3
        ],
        [
            'title' => 'The Hitchhikers Guide to the Galaxy',
            'description' => 'A comedy science fiction novel by Douglas Adams',
            'price' => 30000,
            'stock' => 20,
            'cover_photo' => 'the_hitchhiker_guide_to_the_galaxy.jpg',
            'genre_id' => 1,
            'authors_id' => 2
        ],
    ];

    public function getBooks()
    {
        return $this->books;
    }
}
