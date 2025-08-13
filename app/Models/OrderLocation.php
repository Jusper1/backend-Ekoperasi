<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderLocation extends Model
{
    protected $fillable = [
        'order_id',
        'latitude',
        'longitude',
        'address',
        'distance_km',
        'delivery_fee',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
