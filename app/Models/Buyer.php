<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Buyer extends Model
{
    use HasFactory;

    protected $table = 'buyer';

    protected $fillable = [
        'nama',
        'alamat',
        'email',
        'no_telepon',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'buyer_id');
    }
}
