<?php

namespace App\Http\Controllers;

use App\Models\Stokbahan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
     public function index()
    {

        $expiredStok = Stokbahan::whereDate('expired_at', '<', Carbon::today())
            ->where('stock_quantity', '>', 0)
            ->get();


        $hampirExpired = Stokbahan::whereBetween('expired_at', [
                Carbon::today(),
                Carbon::today()->addDays(3)
            ])
            ->where('stock_quantity', '>', 0)
            ->get();


        $totalStokBahan = Stokbahan::sum('stock_quantity');


        $totalProduk = \App\Models\Product::count();


        $recentActivities = collect();

        return view('admin.dashboard', [
            'expiredStok'      => $expiredStok,
            'hampirExpired'    => $hampirExpired,
            'totalStokBahan'   => $totalStokBahan,
            'totalProduk'      => $totalProduk,
            'recentActivities' => $recentActivities,
        ]);
    }
}
