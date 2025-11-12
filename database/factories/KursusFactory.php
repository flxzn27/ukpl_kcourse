<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Instruktur; // <-- PENTING! Impor model Instruktur

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kursus>
 */
class KursusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_kursus' => $this->faker->sentence(3),
            'durasi' => $this->faker->randomElement(['1 Bulan', '2 Minggu', '3 Bulan']),
            'biaya' => $this->faker->numberBetween(100000, 1000000),
            
            // Ini adalah cara terbaik:
            // Jika kita tidak beri instruktur_id, dia akan buatkan 
            // instruktur baru secara otomatis.
            'instruktur_id' => Instruktur::factory(), 
        ];
    }
}