<?php

namespace Database\Factories;

use App\Models\Favorite;
use Illuminate\Database\Eloquent\Factories\Factory;

class FavoriteFactory extends Factory
{
    protected $model = Favorite::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->word() . ' ' . $this->faker->word(),
            'harga' => $this->faker->numberBetween(10000, 1000000),
        ];
    }
}
