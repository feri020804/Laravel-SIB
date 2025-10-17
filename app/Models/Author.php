<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    private $authors = [
        [
            'name' => 'Feri ardiansyah',
            'photo' => 'Feri.jpg',
            'bio' => 'Feri adalah seorang pelajar yang sejak kecil hidupnya sudah di bagi menjadi 2 kebiasaan , yaitu bekerja sambil sekolah hingga kuliah , di waktu yang luang dimanfaatkan untuk memnuhi kebutuhannya demi kuliah dia.',
        ],
        [
            'name' => 'Buya Hamka',
            'photo' => 'Buya_Hamka.jpg',
            'bio' => 'Buya Hamka (Abdul Malik Karim Amrullah) adalah seorang ulama, sastrawan, dan tokoh nasional Indonesia yang lahir pada 17 Februari 1908 di Sungai Batang, Agam, Sumatera Barat. Ia dikenal atas karya-karyanya yang monumental, seperti Tafsir Al-Azhar dan novel Tenggelamnya Kapal Van Der Wijck.',
        ],
        [
            'name' => 'Xaviera',
            'photo' => 'Xaviera.jpg',
            'bio' => 'Xaviera menciptakn bukunya untuk ibunya selsai lulus kuliah di internasional university korea, dan pada saat bukunya sudah selesai , mama meninggal dunia sehingga buku ini booming dengan cerita yang sangat memotivasi.',
        ],
        [
            'name' => 'Andrea Hirata',
            'photo' => 'Andrea_Hirata.jpg',
            'bio' => 'Andrea Hirata adalah sastrawan Indonesia yang lahir di Belitung pada 24 Oktober 1967, dengan nama asli Aqil Barraq Badruddin Seman Said Harun. Ia dikenal luas melalui novel pertamanya, Laskar Pelangi (2005), yang berhasil menjadi salah satu novel paling sukses di Indonesia dan diterjemahkan ke berbagai bahasa serta diadaptasi menjadi film dan musika.',
        ],
        [
            'name' => 'Pidi Baiq',
            'photo' => 'Pidi_Baiq.jpg',
            'bio' => 'Pidi Baiq adalah seniman multitalenta asal Indonesia yang lahir pada 8 Agustus 1972 di Bandung. Ia dikenal sebagai penulis novel, musisi, ilustrator, komikus, sutradara, dan dosen. Pidi Baiq mendirikan grup band The Panas Dalam pada 1995 dan meraih pengakuan luas melalui trilogi novel Dilan serta serial Drunken.',
        ],
    ];

    public function getAuthors(){
        return $this->authors;
    }
}
