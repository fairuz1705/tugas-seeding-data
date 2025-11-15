<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Buyer;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyers = Buyer::all();

        if ($buyers->isEmpty()) {
            $buyers = Buyer::factory(15)->create();
        }
        foreach ($buyers as $buyer) {
            Order::factory(1)->create([
                'buyer_id' => $buyer->id,
            ]);
        }
    }
}
