<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $table = 'books';

    //membuat villable untuk menambah data books
    protected $fillable=[
        'title',
        'description',
        'price',
        'stock',
        'cover_photo',
        'genres_id',
        'authors_id'
    ];
}
