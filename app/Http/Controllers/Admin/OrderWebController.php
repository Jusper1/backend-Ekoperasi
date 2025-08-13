<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Stokbahan;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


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

   public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,process,completed,canceled',
    ]);

    $order = Order::findOrFail($id);
    $oldStatus = $order->status;
    $newStatus = $request->status;

    $order->status = $newStatus;
    $order->save();

    // Jika status berubah menjadi 'completed' dari 'pending' atau 'process'
    if ($newStatus === 'completed' && $oldStatus !== 'completed') {
        foreach ($order->orderItems as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                // Kurangi stok dengan cara menambahkan entry baru di stokbahan
                Stokbahan::create([
                    'product_id' => $product->id,
                    'stock_quantity' => -$item->quantity, // negatif untuk mengurangi
                    'unit' => 'pcs', // bisa disesuaikan
                    'purchase_price' => 0,
                    'loss_price' => 0,
                    'keterangan' => 'Order #' . $order->id . ' completed'
                ]);
            }
        }
    }

    // Jika status dibatalkan, tidak perlu kurangi stok

    return redirect()->back()->with('success', 'Status pesanan diperbarui!');
}

}
