<?php

namespace Database\Seeders;

use App\Models\Ekstrakurikuler;
use Illuminate\Database\Seeder;

class EkstrakurikulerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_siswa' => 'fatih maulana alfarizi022',
                'kelas' => '5A',
                'ekstrakurikuler' => 'Pramuka',
                'hari_latihan' => 'Senin & Rabu',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Muhammad Zulfikar Said Kamil',
                'kelas' => '4B',
                'ekstrakurikuler' => 'Futsal',
                'hari_latihan' => 'Selasa & Kamis',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Muhammad Farid Mohlasin',
                'kelas' => '6C',
                'ekstrakurikuler' => 'Paskibra',
                'hari_latihan' => 'Senin & Jumat',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Muhammad Wafalhana',
                'kelas' => '3A',
                'ekstrakurikuler' => 'Basket',
                'hari_latihan' => 'Rabu & Jumat',
                'status_keaktifan' => 'tidak aktif'
            ],
            [
                'nama_siswa' => 'Zaky Mahya',
                'kelas' => '5B',
                'ekstrakurikuler' => 'Tari Tradisional',
                'hari_latihan' => 'Kamis',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Muhammad firda aldi wardana',
                'kelas' => '4A',
                'ekstrakurikuler' => 'Karate',
                'hari_latihan' => 'Selasa & Sabtu',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Achmad Naufal Arifin',
                'kelas' => '2C',
                'ekstrakurikuler' => 'Voli',
                'hari_latihan' => 'Rabu',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Arfian Nurcharisi',
                'kelas' => '6A',
                'ekstrakurikuler' => 'Pencak Silat',
                'hari_latihan' => 'Senin & Kamis',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Rifky Surya Pratama',
                'kelas' => '1B',
                'ekstrakurikuler' => 'Modern Dance',
                'hari_latihan' => 'Jumat',
                'status_keaktifan' => 'tidak aktif'
            ],
            [
                'nama_siswa' => 'Muhammad zaki',
                'kelas' => '5C',
                'ekstrakurikuler' => 'Sepak Bola',
                'hari_latihan' => 'Selasa & Jumat',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Abdaus Sifaul Farrikhah',
                'kelas' => '3B',
                'ekstrakurikuler' => 'Pramuka',
                'hari_latihan' => 'Senin & Rabu',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Hidayatul Karimah',
                'kelas' => '4C',
                'ekstrakurikuler' => 'Tari Saman',
                'hari_latihan' => 'Kamis & Sabtu',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Khansa Nurul Hidayah',
                'kelas' => '2A',
                'ekstrakurikuler' => 'Baton Twirling',
                'hari_latihan' => 'Rabu',
                'status_keaktifan' => 'aktif'
            ],
            [
                'nama_siswa' => 'Gendis Rahmayanti',
                'kelas' => '6B',
                'ekstrakurikuler' => 'Vokal Grup',
                'hari_latihan' => 'Selasa',
                'status_keaktifan' => 'tidak aktif'
            ],
            [
                'nama_siswa' => 'Khoirunnisa Dwi S',
                'kelas' => '5D',
                'ekstrakurikuler' => 'Teater',
                'hari_latihan' => 'Jumat & Minggu',
                'status_keaktifan' => 'aktif'
            ]
        ];

        foreach ($data as $item) {
            Ekstrakurikuler::create($item);
        }
    }
}

