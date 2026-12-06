<?php

namespace Database\Factories;

use App\Models\CollaborationInquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CollaborationInquiry>
 */
class CollaborationInquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'organization' => fake()->company(),
            'email' => fake()->safeEmail(),
            'phone' => '08'.fake()->numerify('##########'),
            'segment' => fake()->randomElement([
                'Petani & Kelompok Tani',
                'Pesantren & Desa',
                'Pemerintah Daerah',
                'Perusahaan (CSR/ESG)',
                'Universitas & Peneliti',
                'NGO & Lembaga Lingkungan',
                'Investor & Mitra Industri',
            ]),
            'interest_area' => fake()->randomElement([
                'Demplot Pertanian Regeneratif',
                'Implementasi Modul SoilSense & Terra',
                'Riset Bersama & Validasi Lapangan',
                'Program Pemberdayaan Komunitas',
            ]),
            'message' => fake()->paragraph(),
            'status' => 'new',
        ];
    }
}
