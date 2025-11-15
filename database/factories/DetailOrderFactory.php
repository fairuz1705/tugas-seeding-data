<?php

namespace Database\Factories;

use App\Models\DetailOrder;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailOrderFactory extends Factory
{
    protected $model = DetailOrder::class;

    public function definition(): array
    {
        $harga_satuan = $this->faker->numberBetween(10000, 500000);
        $jumlah = $this->faker->numberBetween(1, 20);
        $subtotal = $harga_satuan * $jumlah;

        return [
            'buyer_id' => Order::factory(),
            'produk_id' => Produk::factory(),
            'jumlah' => $jumlah,
            'harga_satuan' => $harga_satuan,
            'subtotal' => $subtotal,
        ];
    }
}
