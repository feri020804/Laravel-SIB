<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::create([
            'name' => 'Feri Ardiansyah',
            'photo' => 'feri.jpg',
            'bio' => 'Feri adalah seorang pelajar yang sejak kecil hidupnya sudah diisi dengan bekerja sambil sekolah hingga kuliah.',
        ]);

        Author::create([
            'name' => 'Buya Hamka',
            'photo' => 'Buya_Hamka.jpg',
            'bio' => 'Buya Hamka (Abdul Malik Karim Amrullah) adalah seorang ulama, sastrawan, dan tokoh nasional Indonesia yang lahir pada 17 Februari 1908 di Sungai Batang, Agam, Sumatera Barat. Ia dikenal atas karya-karyanya yang monumental, seperti Tafsir Al-Azhar dan novel Tenggelamnya Kapal Van Der Wijck.',
        ]);

        Author::create([
            'name' => 'Xaviera',
            'photo' => 'Xaviera.jpg',
            'bio' => 'Xaviera menciptakn bukunya untuk ibunya selsai lulus kuliah di internasional university korea, dan pada saat bukunya sudah selesai , mama meninggal dunia sehingga buku ini booming dengan cerita yang sangat memotivasi.',
        ]);

        Author::create([
            'name' => 'Andrea Hirata',
            'photo' => 'Andrea_Hirata.jpg',
            'bio' => 'Andrea Hirata adalah sastrawan Indonesia yang lahir di Belitung pada 24 Oktober 1967, dengan nama asli Aqil Barraq Badruddin Seman Said Harun. Ia dikenal luas melalui novel pertamanya, Laskar Pelangi (2005), yang berhasil menjadi salah satu novel paling sukses di Indonesia dan diterjemahkan ke berbagai bahasa serta diadaptasi menjadi film dan musika.',
        ]);

        AUthor::create([
            'name' => 'Pidi Baiq',
            'photo' => 'Pidi_Baiq.jpg',
            'bio' => 'Pidi Baiq adalah seniman multitalenta asal Indonesia yang lahir pada 8 Agustus 1972 di Bandung. Ia dikenal sebagai penulis novel, musisi, ilustrator, komikus, sutradara, dan dosen. Pidi Baiq mendirikan grup band The Panas Dalam pada 1995 dan meraih pengakuan luas melalui trilogi novel Dilan serta serial Drunken.',
        ]);

    }
}
