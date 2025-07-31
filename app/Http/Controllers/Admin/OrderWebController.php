<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderWebController extends Controller
{
    // Menampilkan pesanan aktif
    public function index()
    {
        $orders = Order::whereIn('status', ['pending', 'process'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Menampilkan riwayat pesanan
    public function history()
    {
        $orders = Order::whereIn('status', ['completed', 'canceled'])->latest()->get();
        return view('admin.orders.history', compact('orders'));
    }
}
