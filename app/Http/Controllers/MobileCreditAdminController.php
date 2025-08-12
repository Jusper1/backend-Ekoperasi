<?php

namespace App\Http\Controllers;

use App\Models\CreditOrder;
use App\Models\CreditPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MobileCreditAdminController extends Controller
{
    /**
     * Menampilkan semua kredit aktif (belum lunas)
     */
    public function activeCredits()
    {
        $credits = CreditOrder::with('order.user')
            ->where('status', '!=', 'paid')
            ->orderBy('due_date', 'asc')
            ->get()
            ->map(function ($credit) {
                return [
                    'id' => $credit->id,
                    'user_name' => $credit->order->user->name ?? null,
                    'total_credit' => $credit->credit_total,
                    'remaining_credit' => $credit->credit_remaining,
                    'status' => $credit->status,
                    'due_date' => $credit->due_date,
                ];
            });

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

        CreditPayment::create([
            'credit_order_id' => $credit->id,
            'amount' => $credit->credit_remaining,
            'paid_at' => Carbon::now(),
            'note' => 'Pembayaran lunas',
        ]);

        $credit->credit_remaining = 0;
        $credit->status = 'paid';
        $credit->save();

        return response()->json([
            'message' => 'Kredit berhasil ditandai lunas.',
            'credit' => [
                'id' => $credit->id,
                'user_name' => $credit->order->user->name ?? null,
                'total_credit' => $credit->credit_total,
                'remaining_credit' => $credit->credit_remaining,
                'status' => $credit->status,
            ]
        ]);
    }

    public function creditDetail($id)
    {
        $credit = CreditOrder::with(['order.user', 'payments'])->find($id);

        if (!$credit) {
            return response()->json(['message' => 'Credit order not found'], 404);
        }

        return response()->json([
            'user' => $credit->order->user->name ?? null,
            'total_credit' => $credit->credit_total,
            'credit_remaining' => $credit->credit_remaining,
            'status' => ucfirst($credit->status),
            'due_date' => $credit->due_date ?? '-',
            'payments' => $credit->payments->map(function ($payment) {
                return [
                    'tanggal' => Carbon::parse($payment->paid_at)->format('Y-m-d H:i:s'),
                    'jumlah' => $payment->amount,
                    'catatan' => $payment->note,
                ];
            }),
        ]);

    }

    public function creditHistory($id)
    {
        $credit = CreditOrder::with('order.user')->find($id);

        if (!$credit) {
            return response()->json(['message' => 'Credit order not found'], 404);
        }

        $history = CreditPayment::where('credit_order_id', $credit->id)
            ->orderBy('paid_at', 'desc')
            ->get()
            ->map(function ($payment) {
                return [
                    'tanggal' => Carbon::parse($payment->paid_at)->format('Y-m-d H:i:s'),
                    'jumlah' => $payment->amount,
                    'catatan' => $payment->note,
                ];
            });

        return response()->json([
            'credit_id' => $credit->id,
            'user_name' => $credit->order->user->name ?? null,
            'history' => $history
        ]);
    }


    public function getCreditTotalAttribute()
    {
        return $this->total_credit;
    }

}
