<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Buyer;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $statuses = ['pending', 'diproses', 'selesai'];

        return [
            'tanggal_order' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'buyer_id' => Buyer::factory(),
            'total_harga' => $this->faker->numberBetween(50000, 5000000),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
