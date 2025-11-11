<?php

namespace Database\Factories;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barang>
 */
class BarangFactory extends Factory
{
    protected $model = Barang::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->words(3, true),
            'kategori' => $this->faker->randomElement(['Sepatu', 'Pakaian', 'Aksesoris', 'Peralatan']),
            'harga' => $this->faker->numberBetween(50000, 2500000),
            'stok' => $this->faker->numberBetween(0, 100),
            'deskripsi' => $this->faker->sentence(12),
            'gambar' => null,
        ];
    }
}


