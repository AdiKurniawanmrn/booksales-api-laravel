<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genres;
class GenresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genres::create([
            'name' => 'Fiksi',
            'description' => 'Genre yang berisi cerita hasil imajinasi penulis, tidak berdasarkan kisah nyata.'
        ]);

         Genres::create([
            'name' => 'Non-Fiksi',
            'description' => 'Genre yang berisi tulisan berdasarkan fakta, data, dan kejadian nyata.'
        ]);

         Genres::create([
            'name' => 'Fantasi',
            'description' => 'Genre yang menampilkan dunia khayalan dengan unsur sihir, makhluk ajaib, atau kekuatan supranatural.'
        ]);

         Genres::create([
             'name' => 'Romansa',
            'description' => 'Genre yang berfokus pada kisah cinta dan hubungan antar tokoh.'
        ]);

         Genres::create([
            'name' => 'Petualangan',
            'description' => 'Genre yang menggambarkan perjalanan seru penuh tantangan dan pengalaman baru bagi tokohnya.'  
        ]);
    }
}
