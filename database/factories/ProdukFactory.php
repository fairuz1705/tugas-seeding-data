<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProdukFactory extends Factory
{
    protected $model = Produk::class;

    public function definition(): array
    {
        $categories = ['Baju', 'Celana', 'Sepatu', 'Aksesoris', 'jeket'];

        return [
            'nama' => $this->faker->word() . ' ' . $this->faker->word(),
            'harga' => $this->faker->numberBetween(10000, 5000000),
            'stok' => $this->faker->numberBetween(1, 100),
            'kategori' => $this->faker->randomElement($categories),
            'deskripsi' => $this->faker->sentence(10),
        ];
    }
}
