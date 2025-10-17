<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genres extends Model
{
    protected $table = 'genres';

    //membuat villable untuk menambah data genres
    protected $fillable=[
        'name',
        'description',
    ];
}

