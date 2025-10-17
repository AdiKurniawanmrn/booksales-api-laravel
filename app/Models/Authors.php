<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Authors extends Model
{
    protected $table = 'authors';

     //membuat villable untuk menambah data authors
    protected $fillable=[
        'name',
        'bio',
    ];
}
