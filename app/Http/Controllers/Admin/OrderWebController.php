<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Stokbahan;
use App\Models\CreditOrder;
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


    public function history()
    {
        $orders = Order::whereIn('status', ['completed', 'canceled'])
            ->when(request('q'), function ($q) {
                $q->whereHas('user', function ($sub) {
                    $sub->where('name', 'like', '%'.request('q').'%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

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

        // Jika status berubah menjadi 'completed'
        if ($newStatus === 'completed' && $oldStatus !== 'completed') {

            // ====== tambahkan bagian ini ======
            // kalau metode pembayaran Credit → catat ke tabel credit
            if ($order->payment_method === 'Credit') {
                CreditOrder::create([
                    'order_id' => $order->id,
                    'user_id'  => $order->user_id,
                    'total_credit'     => $order->total_price,
                    'credit_remaining' => $order->total_price,
                    'status'           => 'active',
                    'due_date' => Carbon::now()->endOfMonth(),
                    // 'interest_rate' => null
                ]);
            }
            // ====== sampai sini ======

            // kurangi stok
            foreach ($order->orderItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    Stokbahan::create([
                        'product_id' => $product->id,
                        'stock_quantity' => -$item->quantity,
                        'unit' => 'pcs',
                        'purchase_price' => 0,
                        'loss_price' => 0,
                        'keterangan' => 'Order #' . $order->id . ' completed'
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }


}
