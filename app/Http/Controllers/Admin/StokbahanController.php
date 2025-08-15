<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stokbahan;
use App\Models\Product;
use Illuminate\Http\Request;

class StokbahanController extends Controller
{
    public function index()
    {
        $products = Product::with('stokbahans')->get(); // ambil semua produk beserta stoknya
        return view('admin.stokbahan.index', compact('products'));
    }


    public function create()
    {
        $products = Product::all(); // ambil semua produk untuk dropdown
        return view('admin.stokbahan.create', compact('products'));
    }

    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'stock_quantity' => 'required|numeric|min:0',
        'unit' => 'required|in:kg,liter,pcs',
        'purchase_price' => 'required|numeric|min:0',
        'keterangan' => 'nullable|string|max:255',
        'loss_price' => 'nullable|numeric|min:0',
        'expired_at' => 'required|date',
    ]);

    Stokbahan::create($request->only([
        'product_id',
        'stock_quantity',
        'unit',
        'purchase_price',
        'keterangan',
        'loss_price',
        'expired_at'
    ]));

    return redirect()->route('admin.stokbahan.index')
        ->with('success', 'Stok bahan berhasil ditambahkan.');
}

public function update(Request $request, $id)
{
    $stokbahan = Stokbahan::findOrFail($id);

    // Tambah stok
    if ($request->add_stock > 0) {
        $stokbahan->stock_quantity += $request->add_stock;
        $stokbahan->keterangan = $request->keterangan;
    }

    // Kurangi stok
    if ($request->expired_stock > 0) {
        $stokbahan->stock_quantity -= $request->expired_stock;
        $stokbahan->keterangan = $request->keterangan;
    }

    $stokbahan->save();

    return redirect()->route('admin.stokbahan.show', $id)
                     ->with('success', 'Stok berhasil diperbarui');
}

public function tambahStok(Request $request, $id)
{
    $request->validate([
        'add_stock' => 'required|numeric|min:1',
        'unit' => 'required|in:kg,liter,pcs,botol,bungkus',
        'purchase_price' => 'required|numeric|min:0',
        'keterangan' => 'nullable|string|max:255',
        'expired_at' => 'required|date',
    ]);

    Stokbahan::create([
        'product_id' => $id,
        'stock_quantity' => $request->add_stock, // positif
        'unit' => $request->unit, // ambil dari form (pilihan atau hidden)
        'purchase_price' => $request->purchase_price, // ambil dari input
        'loss_price' => 0, // tidak ada kerugian saat tambah stok
        'keterangan' => $request->keterangan,
        'expired_at' => $request->expired_at,
    ]);

    return back()->with('success', 'Stok berhasil ditambah');
}


public function kurangiStok(Request $request, $id)
{
    $request->validate([
        'expired_stock' => 'required|numeric|min:1',
        'loss_price' => 'required|numeric|min:0',
        'keterangan' => 'required|string|max:255',
    ]);

    $stokbahan = Stokbahan::create([
        'product_id' => $id,
        'stock_quantity' => -$request->expired_stock, // negatif
        'unit' => 'pcs',
        'purchase_price' => 0,
        'loss_price' => $request->loss_price,
        'keterangan' => $request->keterangan,
    ]);

    return back()->with('success', 'Stok berhasil dikurangi');
}



    public function edit($id)
    {
        $stokbahan = Stokbahan::findOrFail($id);
        $products = Product::all();
        return view('admin.stokbahan.edit', compact('stokbahan', 'products'));
    }

    public function destroyProduct($id)
    {
        $stokbahan = Stokbahan::findOrFail($id);
        $stokbahan->delete();

        return redirect()->route('admin.stokbahan.index')->with('success', 'Stok produk berhasil dihapus.');
    }


    public function destroy($id)
    {
        $stokbahan = Stokbahan::findOrFail($id);
        $stokbahan->delete();

        return redirect()->route('admin.stokbahan.index')
            ->with('success', 'Stok bahan berhasil dihapus.');
    }

    public function detail($productId)
{
    $product = Product::with('stokbahans')->findOrFail($productId);

    return view('admin.stokbahan.detail', [
        'product' => $product
    ]);
}


}
