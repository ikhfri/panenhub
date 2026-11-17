<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentProofController extends Controller
{
    public function store(Request $request, string $id)
    {
        $request->validate([
            'proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf',
                'max:5120',
            ],
        ]);

        $order = Order::where('buyer_id', $request->user()->id)
            ->with('payment')
            ->findOrFail($id);

        if ($order->status !== 'accepted') {
            throw ValidationException::withMessages([
                'proof' => 'Bukti pembayaran hanya bisa diunggah setelah pesanan diterima petani.',
            ]);
        }

        $payment = $order->payment;

        if (!$payment || $payment->payment_method !== 'bank_transfer') {
            throw ValidationException::withMessages([
                'proof' => 'Pesanan ini tidak menggunakan metode transfer bank.',
            ]);
        }

        if ($payment->status === 'confirmed') {
            throw ValidationException::withMessages([
                'proof' => 'Pembayaran sudah dikonfirmasi dan tidak bisa diubah.',
            ]);
        }

        $oldPath = $payment->proof_path;
        $newPath = $request->file('proof')->store('payment-proofs', 'local');

        try {
            $payment->update([
                'proof_path' => $newPath,
                'proof_submitted_at' => now(),
                'status' => 'pending',
                'rejection_reason' => null,
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newPath);

            throw $exception;
        }

        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('buyer.orders.show', $order->id)
            ->with('success', 'Bukti transfer berhasil diunggah. Silakan tunggu konfirmasi petani.');
    }
}
