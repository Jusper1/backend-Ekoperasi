<?php

use App\Models\Stokbahan;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Schedule::call(function () {
    // Ambil stok yg sudah expired dan qty masih > 0
    $expiredStok = Stokbahan::whereDate('expired_at', '<', now())
        ->where('stock_quantity', '>', 0)
        ->get();

    foreach ($expiredStok as $item) {
        // Tambahkan baris pengurangan otomatis
        Stokbahan::create([
            'product_id'     => $item->product_id,
            'stock_quantity' => -$item->stock_quantity,
            'unit'           => $item->unit,
            'purchase_price' => 0,
            'loss_price'     => $item->purchase_price,
            'keterangan'     => 'Expired Otomatis',
        ]);

        // Set stok lama menjadi 0
        $item->stock_quantity = 0;
        $item->save();
    }
})->daily();
