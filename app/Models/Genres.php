<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genres extends Model
{
    private $genres = [
        [
            'id' => 1,
            'name' => 'Fiksi',
            'description' => 'Genre yang berisi cerita hasil imajinasi penulis, tidak berdasarkan kisah nyata.'
        ],
        [
            'id' => 2,
            'name' => 'Non-Fiksi',
            'description' => 'Genre yang berisi tulisan berdasarkan fakta, data, dan kejadian nyata.'
        ],
        [
            'id' => 3,
            'name' => 'Fantasi',
            'description' => 'Genre yang menampilkan dunia khayalan dengan unsur sihir, makhluk ajaib, atau kekuatan supranatural.'
        ],
        [
            'id' => 4,
            'name' => 'Romansa',
            'description' => 'Genre yang berfokus pada kisah cinta dan hubungan antar tokoh.'
        ],
        [
            'id' => 5,
            'name' => 'Petualangan',
            'description' => 'Genre yang menggambarkan perjalanan seru penuh tantangan dan pengalaman baru bagi tokohnya.'
        ],
    ];

    public function getGenres()
    {
        return $this->genres;
    }
}

