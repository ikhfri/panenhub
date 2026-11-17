<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function confirm(Request $request, string $id)
    {
        $farmer = $request->user()->farmerProfile;

        abort_unless($farmer, 403, 'Profil petani tidak ditemukan.');

        DB::transaction(function () use ($id, $farmer, $request) {
            $order = Order::where('farmer_id', $farmer->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($order->status !== 'accepted') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran hanya dapat dikonfirmasi untuk pesanan yang sudah diterima.',
                ]);
            }

            $payment = $order->payment()
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status === 'confirmed') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran pesanan ini sudah dikonfirmasi.',
                ]);
            }

            if ($payment->payment_method === 'bank_transfer' && ! $payment->proof_path) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembeli belum mengunggah bukti transfer.',
                ]);
            }

            if (! in_array($payment->payment_method, ['bank_transfer', 'cod'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Metode pembayaran tidak dikenali.',
                ]);
            }

            $payment->update([
                'status' => 'confirmed',
                'confirmed_by' => $request->user()->id,
                'confirmed_at' => now(),
                'rejection_reason' => null,
            ]);
        });

        return redirect()
            ->route('farmer.orders.show', $id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $farmer = $request->user()->farmerProfile;

        abort_unless($farmer, 403, 'Profil petani tidak ditemukan.');

        DB::transaction(function () use ($id, $farmer, $validated) {
            $order = Order::where('farmer_id', $farmer->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($order->status !== 'accepted') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran hanya dapat diperiksa setelah pesanan diterima.',
                ]);
            }

            $payment = $order->payment()
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->payment_method !== 'bank_transfer') {
                throw ValidationException::withMessages([
                    'payment' => 'Penolakan bukti pembayaran hanya berlaku untuk transfer bank.',
                ]);
            }

            if (! $payment->proof_path) {
                throw ValidationException::withMessages([
                    'payment' => 'Belum ada bukti transfer yang dapat diperiksa.',
                ]);
            }

            if ($payment->status === 'confirmed') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran yang sudah dikonfirmasi tidak dapat ditolak.',
                ]);
            }

            $payment->update([
                'status' => 'rejected',
                'confirmed_by' => null,
                'confirmed_at' => null,
                'rejection_reason' => $validated['rejection_reason'],
            ]);
        });

        return redirect()
            ->route('farmer.orders.show', $id)
            ->with('success', 'Bukti pembayaran ditolak. Pembeli perlu mengunggah bukti yang benar.');
    }
}
