<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

        $credit->status = 'paid';
        $credit->credit_remaining = 0;
        $credit->save();

        return response()->json([
            'message' => 'Credit marked as paid manually',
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
    $credit->credit_remaining = 0;
    $credit->status = 'paid';
    $credit->save();

    return redirect()->route('admin.credits.index')->with('success', 'Kredit berhasil ditandai lunas.');
}

public function history()
{
    $credits = CreditOrder::with('order.user')
                ->where('status', 'paid')
                ->orderBy('updated_at', 'desc')
                ->get();

    return view('admin.credits.history', compact('credits'));
}


}
