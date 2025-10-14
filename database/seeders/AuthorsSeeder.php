<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Authors;
class AuthorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Authors::create([
            'name' => 'James Clear',
            'bio' => 'Penulis buku populer "Atomic Habits" yang membahas perubahan kebiasaan kecil untuk hasil besar.'
        ]);
        Authors::create([
            'name' => 'Andrea Hirata',
            'bio' => 'Penulis novel terkenal "Laskar Pelangi" yang mengangkat kisah inspiratif anak-anak Belitong.'
        ]);
        Authors::create([
            'name' => 'J.K. Rowling',
            'bio' => 'Penulis seri legendaris "Harry Potter" yang telah diterjemahkan ke puluhan bahasa.'
        ]);
        Authors::create([
            'name' => 'Agatha Christie',
            'bio' => 'Ratu cerita detektif asal Inggris, terkenal lewat karakter Hercule Poirot dan Miss Marple.'
        ]);
        Authors::create([
            'name' => 'Ernest Prakasa',
            'bio' => 'Komedian dan penulis Indonesia yang juga aktif sebagai sutradara dan produser film.'
        ]);
    }
}
