<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CreditOrder;
use App\Models\OrderLocation;

class OrderController extends Controller
{
    /**
     * Menyimpan pesanan baru.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */

     public function index()
     {
         $orders = Order::all(); // Mengambil semua pesanan
         return response()->json($orders);
     }

 // Titik kantor & tarif
    private $officeLat = -0.3191567866067704;
    private $officeLng = 100.37675704657606;
    private $tarifPerKm = 100;

    private function calculateDistanceKm($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371; // km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) ** 2 +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) ** 2;

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $earthRadius * $c;
}


    public function store(Request $request)
{
    // Validasi input
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id',
        'payment_method' => 'required|string',
        'delivery_method' => 'required|string',
        'address' => 'nullable|string',
        'total_price' => 'required|numeric',
        'latitude' => 'required_if:delivery_method,Diantar|numeric',
        'longitude' => 'required_if:delivery_method,Diantar|numeric',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    try {
        // Buat order
        $order = Order::create([
            'user_id' => $request->user_id,
            'payment_method' => $request->payment_method,
            'delivery_method' => $request->delivery_method,
            'address' => $request->delivery_method === 'Diantar' ? $request->address : null,
            'total_price' => $request->total_price,
            'status' => 'pending',
        ]);

        // Jika metode pengiriman Diantar, buat OrderLocation & hitung ongkir
        if ($request->delivery_method === 'Diantar') {

            // Titik kantor
            $officeLat = -0.3191567866067704;
            $officeLng = 100.37675704657606;
            $tarifPerKm = 100;

            // Hitung jarak km
            $distance = $this->calculateDistanceKm(
                $officeLat, $officeLng,
                $request->latitude, $request->longitude
            );

            // Hitung ongkir
            $deliveryFee = ceil($distance) * $tarifPerKm;

            // Simpan lokasi order
            OrderLocation::create([
                'order_id' => $order->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'address' => $request->address,
                'distance_km' => $distance,
                'delivery_fee' => $deliveryFee,
            ]);

            // Update total_price + address di Order
            $order->update([
                'total_price' => $order->total_price + $deliveryFee,
                'address' => $request->address,
            ]);
        }

        // Kembalikan response sukses
        return response()->json([
            'message' => 'Order berhasil dibuat',
            'order' => $order->load('location')
        ], 201);

    } catch (\Exception $e) {
        \Log::error('Order Store Error: '.$e->getMessage());
        return response()->json([
            'message' => 'Internal Server Error',
            'error' => $e->getMessage()
        ], 500);
    }
}



    /**
     * Menampilkan detail pesanan berdasarkan ID.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json($order);
    }

    /**
     * Memperbarui pesanan yang ada.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'payment_method' => 'sometimes|required|string',
            'delivery_method' => 'sometimes|required|string',
            'address' => 'nullable|string',
            'total_price' => 'sometimes|required|numeric',
            'status' => 'sometimes|in:pending,process,completed,canceled',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Perbarui pesanan
        $order->update($request->all());

        return response()->json($order);
    }

    /**
     * Menghapus pesanan berdasarkan ID.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Hapus pesanan
        $order->delete();

        return response()->json(['message' => 'Order deleted successfully']);
    }

    public function updateStatus(Request $request, $id)
{
    // Validasi input, pastikan status dikirim dan valid
    $validator = Validator::make($request->all(), [
        'status' => 'required|in:pending,process,completed,canceled',
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422); // Error jika validasi gagal
    }

    // Cari pesanan berdasarkan ID
    $order = Order::find($id);

    if (!$order) {
        return response()->json(['message' => 'Order not found'], 404); // Pesanan tidak ditemukan
    }

    // Update status pesanan
    $order->status = $request->status;
    $order->save(); // Simpan perubahan

    return response()->json([
        'message' => 'Order status updated successfully',
        'order' => $order
    ]); // Mengembalikan response sukses
}

public function getOrders(Request $request)
{
    // Validasi input
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|exists:users,id', // Validasi user_id
        'status' => 'nullable|in:pending,process,completed,canceled', // Validasi status (opsional)
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

    $userId = $request->input('user_id'); // Ambil user_id dari POST
    $status = $request->input('status');  // Ambil status jika ada

    // Query orders berdasarkan user_id dan status jika ada
    $query = Order::where('user_id', $userId);

    if ($status) {
        $query->where('status', $status);
    }

    $orders = $query->get();

    if ($orders->isEmpty()) {
        return response()->json(['message' => 'No orders found for this user'], 404);
    }

    return response()->json($orders, 200);
}

public function countPendingOrders()
{
    $count = Order::where('status', 'pending')->count();
    return response()->json(['count' => $count]);
}


public function homepage(Request $request)
{
    // Mengambil user yang sedang login (pastikan user sudah terautentikasi)
    $user = $request->user();

    if (!$user) {
        return response()->json(['message' => 'User not authenticated'], 401);
    }

    // Mengambil pesanan berdasarkan user_id yang sedang login, status 'pending', dan tanggal hari ini
    $orders = Order::where('user_id', $user->id)
                   ->where('status', 'pending') // Status pesanan harus pending
                   ->whereDate('created_at', today()) // Mengambil pesanan yang dibuat hari ini
                   ->select('id as order_id', 'total_price') // Mengambil order_id dan total_price
                   ->get();

    if ($orders->isEmpty()) {
        return response()->json(['message' => 'No pending orders found for today'], 404);
    }

    // Mengembalikan data dalam format JSON
    return response()->json($orders);
}


}
