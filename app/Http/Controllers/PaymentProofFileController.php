<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentProofFileController extends Controller
{
    public function show(Request $request, string $id): StreamedResponse
    {
        $payment = Payment::with('order')->findOrFail($id);

        $user = $request->user();

        $isBuyer = $payment->order->buyer_id === $user->id;

        $isFarmer = $user->farmerProfile
            && $payment->order->farmer_id === $user->farmerProfile->id;

        abort_unless($isBuyer || $isFarmer, 403);

        if (!$payment->proof_path || !Storage::disk('local')->exists($payment->proof_path)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $payment->proof_path,
            basename($payment->proof_path)
        );
    }
}