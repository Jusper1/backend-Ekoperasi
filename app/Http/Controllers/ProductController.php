<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Method index untuk mendapatkan semua produk
    public function index()
{
    $products = Product::all()->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'image_url' => $product->image_url,
            'stock_quantity' => (int) $product->stokbahans()->sum('stock_quantity'), // stok terbaru
            'category_id' => $product->category_id,
        ];
    });

    return response()->json([
        'status' => 'success',
        'data' => $products
    ], 200);
}



    // Method show untuk mendapatkan produk berdasarkan id
   public function show($id)
{
    $product = Product::find($id);

    if ($product) {
        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'image_url' => $product->image_url,
                'stock_quantity' => (int) $product->stokbahans()->sum('stock_quantity'), // stok terbaru
                'category_id' => $product->category_id,
            ]
        ], 200);
    }

    return response()->json([
        'status' => 'error',
        'message' => 'Product not found'
    ], 404);
}




    // Method store untuk menambahkan produk baru
    public function store(Request $request) {
        // Validasi input
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image_url' => 'required|url'
        ]);

        // Buat produk baru
        $product = new Product();
        $product->name = $validatedData['name'];
        $product->description = $validatedData['description'];
        $product->price = $validatedData['price'];
        $product->image_url = $validatedData['image_url'];

        // Simpan produk ke database
        $product->save();

        // Kembalikan response sukses
        return response()->json([
            'status' => 'success',
            'data' => $product
        ], 201); // 201: Created
    }

    // Method destroy untuk menghapus produk berdasarkan id
    public function destroy($id) {
        $product = Product::find($id);

        if ($product) {
            $product->delete(); // Menghapus produk dari database
            return response()->json([
                'status' => 'success',
                'message' => 'Product successfully deleted'
            ], 200);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 404);
        }
    }

    // Method update untuk mengubah produk berdasarkan id
public function update(Request $request, $id) {
    // Validasi input
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'image_url' => 'required|url'
    ]);

    // Cari produk berdasarkan id
    $product = Product::find($id);

    if ($product) {
        // Update atribut produk dengan data yang divalidasi
        $product->name = $validatedData['name'];
        $product->description = $validatedData['description'];
        $product->price = $validatedData['price'];
        $product->image_url = $validatedData['image_url'];

        // Simpan perubahan ke database
        $product->save();

        // Kembalikan response sukses
        return response()->json([
            'status' => 'success',
            'data' => $product
        ], 200); // 200: OK
    } else {
        return response()->json([
            'status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }
}

public function kurangiStok($productId, $jumlah = 1)
{
    // Ambil stok terakhir
    $stok = Stokbahan::where('product_id', $productId)
                     ->orderBy('created_at', 'desc')
                     ->first();

    if (!$stok) {
        return response()->json([
            'status' => 'error',
            'message' => 'Stok untuk produk ini belum tersedia'
        ], 404);
    }

    // Pastikan stok cukup
    if ($stok->stock_quantity < $jumlah) {
        return response()->json([
            'status' => 'error',
            'message' => 'Stok tidak mencukupi'
        ], 400);
    }

    // Kurangi stok
    $stok->stock_quantity -= $jumlah;
    $stok->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Stok berhasil dikurangi',
        'stok_terbaru' => $stok->stock_quantity
    ]);
}


}
