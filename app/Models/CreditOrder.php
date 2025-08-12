<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditOrder extends Model
{
    protected $fillable = [
        'order_id',
        'total_credit',
        'credit_remaining',
        'due_date',
        'interest_rate',
        'status',
    ];

    // Relasi ke Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relasi ke pembayaran kredit
    public function payments()
    {
        return $this->hasMany(CreditPayment::class);
    }

    // Accessor untuk credit_total agar bisa dipanggil di controller
    public function getCreditTotalAttribute()
    {
        return $this->total_credit;
    }
}
