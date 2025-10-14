<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Authors extends Model
{
    // Data dummy (array statis)
    private $authors = [
        [
            'id' => 1,
            'name' => 'James Clear',
            'cover_photo' => 'james.jpg',
            'bio' => 'Penulis buku populer "Atomic Habits" yang membahas perubahan kebiasaan kecil untuk hasil besar.'
        ],
        [
            'id' => 2,
            'name' => 'Andrea Hirata',
            'cover_photo' => 'andrea.jpg',
            'bio' => 'Penulis novel terkenal "Laskar Pelangi" yang mengangkat kisah inspiratif anak-anak Belitong.'
        ],
        [
            'id' => 3,
            'name' => 'J.K. Rowling',
            'cover_photo' => 'rowling.jpg',
            'bio' => 'Penulis seri legendaris "Harry Potter" yang telah diterjemahkan ke puluhan bahasa.'
        ],
        [
            'id' => 4,
            'name' => 'Agatha Christie',
            'cover_photo' => 'agatha.jpg',
            'bio' => 'Ratu cerita detektif asal Inggris, terkenal lewat karakter Hercule Poirot dan Miss Marple.'
        ],
        [
            'id' => 5,
            'name' => 'Ernest Prakasa',
            'cover_photo' => 'ernest.jpg',
            'bio' => 'Komedian dan penulis Indonesia yang juga aktif sebagai sutradara dan produser film.'
        ],
    ];

    public function getAuthors()
    {
        return $this->authors;
    }
}
