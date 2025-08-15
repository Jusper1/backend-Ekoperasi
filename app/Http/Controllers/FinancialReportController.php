<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Stokbahan;
use Carbon\Carbon;
use DB;
use Barryvdh\DomPDF\Facade\Pdf;


class FinancialReportController extends Controller
{
   public function index(Request $request)
{
    $periode = $request->input('periode', 'harian');
    $tanggalMulai = $request->input('tanggal_mulai', Carbon::today()->toDateString());
    $tanggalSelesai = $request->input('tanggal_selesai', Carbon::today()->toDateString());
    $productId = $request->input('product_id', null);

    // Format group berdasarkan periode
    $groupFormat = match ($periode) {
        'harian'  => '%Y-%m-%d',
        'mingguan'=> '%x-%v', // Tahun-Minggu
        'bulanan' => '%Y-%m',
        'tahunan' => '%Y',
        default   => '%Y-%m-%d',
    };

    // Buat batas waktu start & end agar jelas dari awal sampai akhir hari
    $startDate = Carbon::parse($tanggalMulai)->startOfDay();
    $endDate   = Carbon::parse($tanggalSelesai)->endOfDay();

    // Ambil semua periode yang punya transaksi
    $periodeData = Order::from('orders as o')
        ->join('order_items as oi', 'oi.order_id', '=', 'o.id')
        ->select(DB::raw("DATE_FORMAT(o.created_at, '$groupFormat') as periode"))
        ->where('o.status', 'completed')
        ->whereBetween('o.created_at', [$startDate, $endDate])
        ->when($productId, function($query) use ($productId) {
            $query->where('oi.product_id', $productId); // filter lewat order_items
        })
        ->groupBy('periode')
        ->orderBy('periode', 'asc')
        ->pluck('periode');


    $chartData = [];
    $saldoBerjalan = 0;

    foreach ($periodeData as $p) {
        // Hitung pemasukan per periode
        $pemasukan = Order::from('orders as o')
            ->join('order_items as oi', 'oi.order_id', '=', 'o.id')
            ->where('o.status', 'completed')
            ->whereBetween('o.created_at', [$startDate, $endDate])
            ->where(DB::raw("DATE_FORMAT(o.created_at, '$groupFormat')"), $p)
            ->when($productId, function($query) use ($productId) {
                $query->where('oi.product_id', $productId);
            })
            ->sum('o.total_price');


        // Hitung pengeluaran per periode
        $pengeluaran = Stokbahan::whereBetween('created_at', [$startDate, $endDate])
            ->where(DB::raw("DATE_FORMAT(created_at, '$groupFormat')"), $p)
             ->when($productId, function($query) use ($productId) {
                $query->where('product_id', $productId);
            })
            ->sum(DB::raw('(purchase_price * ABS(stock_quantity)) + (loss_price * ABS(stock_quantity))'));

        // Laba/Rugi
        $labaRugi = $pemasukan - $pengeluaran;

        // Update saldo berjalan
        $saldoBerjalan += $labaRugi;

        $chartData[] = [
            'periode'         => $p,
            'pemasukan'       => $pemasukan,
            'pengeluaran'     => $pengeluaran,
            'laba_rugi'       => $labaRugi,
            // 'saldo_berjalan'  => $saldoBerjalan
        ];
    }

    // Total untuk ringkasan
    $totalPemasukan   = array_sum(array_column($chartData, 'pemasukan'));
    $totalPengeluaran = array_sum(array_column($chartData, 'pengeluaran'));
    $totalLabaRugi    = array_sum(array_column($chartData, 'laba_rugi'));
    // $saldoTerakhir    = !empty($chartData) ? end($chartData)['saldo_berjalan'] : 0;

    $products = \App\Models\Product::all();

    return view('admin.laporan.index', [
        'chartData'       => $chartData,
        'pemasukan'       => $totalPemasukan,
        'pengeluaran'     => $totalPengeluaran,
        'keuntungan'      => $totalLabaRugi,
        'periode'         => $periode,
        'totalLabaRugi'   => $totalLabaRugi,
        'tanggal_mulai'   => $tanggalMulai,
        'tanggal_selesai' => $tanggalSelesai,
        'products'        => $products,
        'product_id'      => $productId
        // 'saldoTerakhir'   => $saldoTerakhir
    ]);
}

public function exportPdf(Request $request)
{
    $tanggalMulai = $request->input('tanggal_mulai', Carbon::today()->toDateString());
    $tanggalSelesai = $request->input('tanggal_selesai', Carbon::today()->toDateString());

    $startDate = Carbon::parse($tanggalMulai)->startOfDay();
    $endDate   = Carbon::parse($tanggalSelesai)->endOfDay();

    $orders = Order::where('status', 'completed')
        ->whereBetween('created_at', [$startDate, $endDate])
        ->get();

    $pemasukan = $orders->sum('total_price');
    $pengeluaran = Stokbahan::whereBetween('created_at', [$startDate, $endDate])
    ->sum(DB::raw('(purchase_price * ABS(stock_quantity)) + (loss_price * ABS(stock_quantity))'));
    $labaRugi = $pemasukan - $pengeluaran;

    $pdf = Pdf::loadView('admin.laporan.pdf', [
        'orders'       => $orders,
        'pemasukan'    => $pemasukan,
        'pengeluaran'  => $pengeluaran,
        'labaRugi'     => $labaRugi,
        'tanggal_mulai'   => $tanggalMulai,
        'tanggal_selesai' => $tanggalSelesai
    ])->setPaper('a4', 'portrait');

    return $pdf->stream("Laporan_Keuangan_{$tanggalMulai}_sampai_{$tanggalSelesai}.pdf");
}
}
