<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order';

    protected $fillable = [
        'tanggal_order',
        'buyer_id',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_order' => 'date',
        'total_harga' => 'decimal:2',
    ];

    public function buyer()
    {
        return $this->belongsTo(Buyer::class, 'buyer_id');
    }

    public function detailOrders()
    {
        return $this->hasMany(DetailOrder::class, 'order_id');
    }
}
