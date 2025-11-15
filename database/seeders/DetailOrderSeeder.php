<?php

namespace Database\Seeders;

use App\Models\DetailOrder;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class DetailOrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $produks = Produk::all();

        if ($orders->isEmpty() || $produks->isEmpty()) {
            return;
        }

        foreach ($orders as $order) {
            $itemCount = rand(2, 5);
            for ($i = 0; $i < $itemCount; $i++) {
                $harga_satuan = rand(10000, 500000);
                $jumlah = rand(1, 20);
                $subtotal = $harga_satuan * $jumlah;

                DetailOrder::create([
                    'buyer_id' => $order->id,
                    'produk_id' => $produks->random()->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $harga_satuan,
                    'subtotal' => $subtotal,
                ]);
            }
        }
    }
}
