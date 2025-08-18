<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Stokbahan;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;

class AutoExpireStokBahan extends Command
{
    // nama command untuk dipanggil
    protected $signature = 'stokbahan:expire';

    protected $description = 'Otomatis mengeluarkan sisa stok yang melewati tanggal expired';

    /**
     * Atur jadwal (hanya di Laravel 11)
     */
    public function schedule(Schedule $schedule): void
    {
        // jalan setiap hari jam 00:00
        $schedule->command(static::class)->daily();
    }

    /**
     * Logic yang dijalankan saat command dipanggil.
     */
    public function handle(): void
    {
        $expiredStoks = Stokbahan::where('expired_at', '<', Carbon::today())
            ->where('stock_quantity', '>', 0)
            ->get();

        foreach ($expiredStoks as $stok) {
            // set stok menjadi kosong + catat kerugian
            $stok->loss_price = $stok->purchase_price;
            $stok->keterangan = 'Expired otomatis';
            $stok->stock_quantity = 0;
            $stok->save();
        }

        $this->info('Expired stok berhasil dikosongkan.');
    }
}
