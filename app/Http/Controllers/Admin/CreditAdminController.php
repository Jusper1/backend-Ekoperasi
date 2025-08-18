<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use App\Models\CreditOrder;
use App\Models\CreditPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CreditAdminController extends Controller
{
    /**
     * Menampilkan semua kredit yang belum lunas
     */
    public function index()
    {
        $credits = CreditOrder::with(['order.user'])
                    ->where('credit_remaining', '>', 0)
                    ->orderBy('due_date', 'asc')
                    ->get();

        return response()->json($credits);
    }

    /**
     * Menandai kredit sebagai lunas manual
     */
    public function markAsPaid($id)
{
    $credit = CreditOrder::with('order.user')->find($id);

    if (!$credit) {
        return response()->json(['message' => 'Credit order not found'], 404);
    }

    // Catat pembayaran manual sebagai full payment
    CreditPayment::create([
        'credit_order_id' => $credit->id,
        'amount' => $credit->credit_remaining,
        'paid_at' => Carbon::now(),
        'note' => 'Pembayaran lunas',
    ]);

    // Update status kredit
    $credit->credit_remaining = 0;
    $credit->status = 'paid';
    $credit->save();

    return response()->json([
        'message' => 'Kredit berhasil ditandai lunas.',
        'credit' => $credit,
    ]);
}


    /**
     * Menampilkan riwayat pembayaran dari satu kredit
     */
    public function paymentHistory($id)
    {
        $credit = CreditOrder::with(['payments', 'order.user'])->find($id);

        if (!$credit) {
            return response()->json(['message' => 'Credit order not found'], 404);
        }

        return response()->json([
            'credit_order' => $credit,
            'payments' => $credit->payments,
        ]);
    }

    public function indexWeb()
{
    $credits = CreditOrder::with('order.user')
                ->where('status', '!=', 'paid')
                ->orderBy('created_at', 'desc')
                ->get();

    return view('admin.credits.index', compact('credits'));
}

public function show($id)
{
    $credit = CreditOrder::with(['order.user', 'payments'])->findOrFail($id);
    return view('admin.credits.show', compact('credit'));
}

    public function markAsPaidWeb($id)
    {
        $credit = CreditOrder::findOrFail($id);

        // Catat pembayaran ke tabel riwayat
        CreditPayment::create([
            'credit_order_id' => $credit->id,
            'amount' => $credit->credit_remaining,
            'paid_at' => Carbon::now(),
            'note' => 'Pembayaran Lunas',
        ]);

        $credit->credit_remaining = 0;
        $credit->status = 'paid';
        $credit->save();

        return redirect()->route('admin.credits.index')->with('success', 'Kredit berhasil ditandai lunas.');
    }

    public function history()
{
   $credits = CreditOrder::with('order.user')
    ->where('status', 'paid')
    ->when(request('q'), function ($q) {
        $q->whereHas('order.user', function ($sub) {
            $sub->where('name', 'like', '%'.request('q').'%');
        });
    })
    ->orderBy('updated_at', 'desc')
    ->paginate(10)
    ->withQueryString();

    return view('admin.credits.history', compact('credits'));
}


}
