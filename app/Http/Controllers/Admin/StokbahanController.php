<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stokbahan;
use Illuminate\Http\Request;

class StokbahanController extends Controller
{
    public function index()
    {
        $stokbahans = Stokbahan::all();
        return view('admin.stokbahan.index', compact('stokbahans'));
    }

    public function create()
    {
        return view('admin.stokbahan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'stock_quantity' => 'required|numeric|min:0',
            'unit' => 'required|in:kg,liter,pcs',
            'purchase_price' => 'required|numeric|min:0',
            'supplier' => 'required|string',
        ]);

        Stokbahan::create($request->all());
        return redirect()->route('admin.stokbahan.index')->with('success', 'Stok bahan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $stokbahan = Stokbahan::findOrFail($id);
        return view('admin.stokbahan.edit', compact('stokbahan'));
    }

    public function update(Request $request, $id)
    {
        $stokbahan = Stokbahan::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'stock_quantity' => 'required|numeric|min:0',
            'unit' => 'required|in:kg,liter,pcs',
            'purchase_price' => 'required|numeric|min:0',
            'supplier' => 'required|string',
        ]);

        $stokbahan->update($request->all());
        return redirect()->route('admin.stokbahan.index')->with('success', 'Stok bahan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $stokbahan = Stokbahan::findOrFail($id);
        $stokbahan->delete();
        return redirect()->route('admin.stokbahan.index')->with('success', 'Stok bahan berhasil dihapus.');
    }
}
