<?php

namespace Database\Factories;

use App\Models\Ekstrakurikuler;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ekstrakurikuler>
 */
class EkstrakurikulerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kelas = fake()->numberBetween(1, 6) . chr(fake()->numberBetween(65, 70)); // 1A-6F
        $ekstrakurikulers = ['Pramuka', 'Paskibra', 'Basket', 'Voli', 'Futsal', 'Sepak Bola', 'Tari', 'Modern Dance', 'Karate', 'Pencak Silat'];
        
        return [
            'nama_siswa' => fake()->name(),
            'kelas' => $kelas,
            'ekstrakurikuler' => fake()->randomElement($ekstrakurikulers),
            'hari_latihan' => implode(' & ', fake()->randomElements(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'], 2)),
            'status_keaktifan' => fake()->randomElement(['aktif', 'tidak aktif']),
        ];
    }
}

