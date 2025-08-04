<?php

namespace App\Http\Controllers;

use App\Models\CreditOrder;
use App\Models\CreditPayment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CreditController extends Controller
{
    /**
     * Get all credit orders for authenticated user
     */
    public function myCredits(Request $request)
    {
        $user = $request->user();

        $credits = CreditOrder::with('order')
                    ->whereHas('order', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    })
                    ->get();

        return response()->json($credits);
    }

    /**
     * Pay a credit (partial or full)
     */
    public function payCredit(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'note' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credit = CreditOrder::with('order')->find($id);

        if (!$credit) {
            return response()->json(['message' => 'Credit order not found'], 404);
        }

        // Check if the credit belongs to the logged-in user
        if ($credit->order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $amount = $request->amount;

        if ($amount > $credit->credit_remaining) {
            return response()->json(['message' => 'Amount exceeds remaining credit'], 400);
        }

        // Simpan pembayaran
        CreditPayment::create([
            'credit_order_id' => $credit->id,
            'amount' => $amount,
            'paid_at' => now(),
            'note' => $request->note,
        ]);

        // Kurangi sisa kredit
        $credit->credit_remaining -= $amount;

        if ($credit->credit_remaining <= 0) {
            $credit->status = 'paid';
            $credit->credit_remaining = 0;
        }

        $credit->save();

        return response()->json([
            'message' => 'Credit payment successful',
            'credit' => $credit
        ]);
    }

    /**
     * Get payment history of a credit
     */
    public function creditPayments($id, Request $request)
    {
        $credit = CreditOrder::with(['order', 'payments'])->find($id);

        if (!$credit) {
            return response()->json(['message' => 'Credit order not found'], 404);
        }

        // Cek apakah user boleh melihat riwayat ini
        if ($credit->order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($credit->payments);
    }
}
