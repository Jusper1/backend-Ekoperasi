<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Stokbahan;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;

class FinancialReportController extends Controller
{
    public function index(Request $request)
{
    $periode = $request->input('periode', 'harian');
    $tanggalMulai = $request->input('tanggal_mulai', Carbon::today()->toDateString());
    $tanggalSelesai = $request->input('tanggal_selesai', Carbon::today()->toDateString());

    // Format group berdasarkan periode
    $groupFormat = match ($periode) {
        'harian' => '%Y-%m-%d',
        'mingguan' => '%x-%v', // Tahun-Minggu
        'bulanan' => '%Y-%m',
        'tahunan' => '%Y',
        default => '%Y-%m-%d',
    };

    // Ambil semua periode (pemasukan, pengeluaran, keuntungan)
    $periodeData = Order::select(
            DB::raw("DATE_FORMAT(created_at, '$groupFormat') as periode")
        )
        ->where('status', 'completed')
        ->whereBetween(DB::raw('DATE(created_at)'), [$tanggalMulai, $tanggalSelesai])
        ->groupBy('periode')
        ->orderBy('periode', 'asc')
        ->pluck('periode');

    $chartData = [];

    foreach ($periodeData as $p) {
        // Hitung pemasukan
        $pemasukan = Order::where('status', 'completed')
            ->where(DB::raw("DATE_FORMAT(created_at, '$groupFormat')"), $p)
            ->sum('total_price');

        // Hitung pengeluaran
        $pengeluaran = Stokbahan::where(DB::raw("DATE_FORMAT(created_at, '$groupFormat')"), $p)
            ->sum(DB::raw('(purchase_price * ABS(stock_quantity)) + loss_price'));

        // Hitung keuntungan
        $keuntungan = $pemasukan - $pengeluaran;

        $chartData[] = [
            'periode' => $p,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'keuntungan' => $keuntungan,
        ];
    }

    // Total untuk card
    $totalPemasukan = array_sum(array_column($chartData, 'pemasukan'));
    $totalPengeluaran = array_sum(array_column($chartData, 'pengeluaran'));
    $totalKeuntungan = array_sum(array_column($chartData, 'keuntungan'));

    return view('admin.laporan.index', [
    'chartData' => $chartData,
    'pemasukan' => $totalPemasukan,
    'pengeluaran' => $totalPengeluaran,
    'keuntungan' => $totalKeuntungan,
    'totalPemasukan' => $totalPemasukan,
    'totalPengeluaran' => $totalPengeluaran,
    'totalKeuntungan' => $totalKeuntungan,
    'periode' => $periode,
    'tanggal_mulai' => $tanggalMulai,
    'tanggal_selesai' => $tanggalSelesai
]);

}

}
