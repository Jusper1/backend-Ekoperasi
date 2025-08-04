<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditPayment extends Model
{
    protected $fillable = [
        'credit_order_id',
        'amount',
        'paid_at',
        'note',
    ];

    public function creditOrder()
    {
        return $this->belongsTo(CreditOrder::class);
    }
}
