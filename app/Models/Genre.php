<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    private $genres = [
        [
            'name' => 'Romance',
            'description' => 'Genre yang berfokus pada hubungan dan perasaan cinta antar tokoh.',
        ],
        [
            'name' => 'Fantasy',
            'description' => 'Genre yang berisi kisah tentang dunia imajinatif dengan unsur sihir dan makhluk mitologis.',
        ],
        [
            'name' => 'Science Fiction',
            'description' => 'Genre yang mengeksplorasi teknologi masa depan, luar angkasa, dan sains spekulatif.',
        ],
        [
            'name' => 'Horror',
            'description' => 'Genre yang dirancang untuk menimbulkan rasa takut, tegang, dan ngeri.',
        ],
        [
            'name' => 'Comedy',
            'description' => 'Genre yang bertujuan menghibur dengan situasi lucu dan dialog humoris.',
        ],
    ];

    public function getGenre() {
        return $this->genres;
    }
}
