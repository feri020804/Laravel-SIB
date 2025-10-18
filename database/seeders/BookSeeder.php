<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'Pulang',
            'description' => 'Petualangan seorang pemuda yang kembali ke desa kelahirannya.',
            'price' => 55000,
            'stock' => 10,
            'cover_photo' => 'Pulang.jpg',
            'genre_id' => 1,
            'author_id' =>1,
        ]);

        Book::create([
            'title' => 'Tenggelamnya Kapal Van der Wijck',
            'description' => 'Menyelami cinta yang tak sampai bukan karena kurang cinta, tapi karena dunia yang tak memberi ruang.',
            'price' => 85000,
            'stock' => 15,
            'cover_photo' => 'kapal_tenggelam.jpg',
            'genre_id' => 2,
            'author_id' =>2,
        ]);

        Book::create([
            'title' => 'Kimchi Confessions',
            'description' => 'Perjalan hidup selama di kuliah di universitas internasional di korea.',
            'price' => 95000,
            'stock' => 5,
            'cover_photo' => 'Kimchi_confessions.jpg',
            'genre_id' => 3,
            'author_id' =>3,
        ]);

        Book::create([
            'title' => 'Laskar Pelangi',
            'description' => 'Perjuangan anak untuk mendapatkan pendidikan di tengah keterbatasan.',
            'price' => 115000,
            'stock' => 10,
            'cover_photo' => 'Pulang.jpg',
            'genre_id' => 4,
            'author_id' =>4,
        ]);

        Book::create([
            'title' => 'Dilan 1998',
            'description' => 'Perjalanan cinta tentang 2 remaja dengan segala dinamamika dan tantangannya.',
            'price' => 65000,
            'stock' => 3,
            'cover_photo' => 'Pulang.jpg',
            'genre_id' => 5,
            'author_id' =>5,
        ]);
    }

    
}
