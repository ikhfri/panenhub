<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('buyer_id', $request->user()->id)
            ->with(['farmer', 'payment', 'items'])
            ->latest();

        $allowedStatuses = [
            'pending',
            'accepted',
            'completed',
            'cancelled',
            'rejected',
        ];

        if (
            $request->filled('status') &&
            in_array($request->status, $allowedStatuses, true)
        ) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('buyer.orders.index', compact('orders'));
    }

    public function show(Request $request, string $id)
    {
        $order = Order::where('buyer_id', $request->user()->id)
            ->with([
                'farmer.user',
                'items.product',
                'payment',
                'statusHistories.changedBy',
            ])
            ->findOrFail($id);

        return view('buyer.orders.show', compact('order'));
    }


public function complete(string $id)
{
    $user = request()->user();

    DB::transaction(function () use ($id, $user) {
        $order = \App\Models\Order::where('buyer_id', $user->id)
            ->lockForUpdate()
            ->findOrFail($id);

        if ($order->status !== 'accepted') {
            throw ValidationException::withMessages([
                'order' => 'Pesanan tidak dapat diselesaikan pada status saat ini.',
            ]);
        }

        $payment = $order->payment()
            ->lockForUpdate()
            ->first();

        if (!$payment || $payment->status !== 'confirmed') {
            throw ValidationException::withMessages([
                'order' => 'Pembayaran harus dikonfirmasi petani terlebih dahulu.',
            ]);
        }

        $oldStatus = $order->status;

        $order->update([
            'status' => 'completed',
        ]);

        $order->statusHistories()->create([
            'changed_by' => $user->id,
            'old_status' => $oldStatus,
            'new_status' => 'completed',
            'note' => 'Buyer mengonfirmasi pesanan telah diterima.',
        ]);
    });

    return redirect()
        ->route('buyer.orders.show', $id)
        ->with('success', 'Pesanan berhasil diselesaikan. Terima kasih sudah berbelanja di PanenHub!');
}

}
