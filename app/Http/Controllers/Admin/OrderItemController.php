<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index($orderId)
    {
        $order = Order::with(['orderItems.product'])->findOrFail($orderId);
        return view('admin.orders.items.index', compact('order'));
    }
}
