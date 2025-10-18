<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Romance',
            'description' => 'Genre yang berfokus pada hubungan dan perasaan cinta antar tokoh.',
        ]);

        
        Genre::create([
            'name' => 'Fantasy',
            'description' => 'Genre yang berisi kisah tentang dunia imajinatif dengan unsur sihir dan makhluk mitologis.',
        ]);


        Genre::create([
            'name' => 'Science Fiction',
            'description' => 'Genre yang mengeksplorasi teknologi masa depan, luar angkasa, dan sains spekulatif.',
        ]);


        Genre::create([
            'name' => 'Horror',
            'description' => 'Genre yang dirancang untuk menimbulkan rasa takut, tegang, dan ngeri.',
        ]);


        Genre::create([
            'name' => 'Comedy',
            'description' => 'Genre yang bertujuan menghibur dengan situasi lucu dan dialog humoris.',
        ]);


        Genre::create([
            'name' => 'Comedy',
            'description' => 'Genre yang bertujuan menghibur dengan situasi lucu dan dialog humoris.',
        ]);
    }
}
