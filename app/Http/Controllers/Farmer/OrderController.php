<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $farmer = $request->user()->farmerProfile;

        abort_unless($farmer, 403, 'Profil petani tidak ditemukan.');

        $query = Order::where('farmer_id', $farmer->id)
            ->with(['buyer', 'items', 'payment'])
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

        return view('farmer.orders.index', compact('orders'));
    }

    public function show(Request $request, string $id)
    {
        $farmer = $request->user()->farmerProfile;

        abort_unless($farmer, 403, 'Profil petani tidak ditemukan.');

        $order = Order::where('farmer_id', $farmer->id)
            ->with([
                'buyer',
                'items.product',
                'payment',
                'statusHistories.changedBy',
            ])
            ->findOrFail($id);

        return view('farmer.orders.show', compact('order'));
    }

    public function accept(Request $request, string $id)
    {
        $farmer = $request->user()->farmerProfile;

        abort_unless($farmer, 403, 'Profil petani tidak ditemukan.');

        DB::transaction(function () use ($id, $farmer, $request) {
            $order = Order::where('farmer_id', $farmer->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan ini sudah diproses sebelumnya.',
                ]);
            }

            $items = $order->items()->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'order' => 'Pesanan tidak memiliki item produk.',
                ]);
            }

            foreach ($items as $item) {
                if (! $item->product_id) {
                    throw ValidationException::withMessages([
                        'order' => "Produk {$item->product_name} sudah tidak tersedia.",
                    ]);
                }

                $product = Product::withTrashed()
                    ->lockForUpdate()
                    ->find($item->product_id);

                if (
                    ! $product ||
                    $product->trashed() ||
                    $product->status !== 'active'
                ) {
                    throw ValidationException::withMessages([
                        'order' => "Produk {$item->product_name} sudah tidak tersedia.",
                    ]);
                }

                if ($product->farmer_id !== $farmer->id) {
                    throw ValidationException::withMessages([
                        'order' => 'Produk pada pesanan tidak sesuai dengan akun petani.',
                    ]);
                }

                if ($product->stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'order' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $product->decrement('stock', $item->quantity);
            }

            $order->update([
                'status' => 'accepted',
                'accepted_at' => now(),
            ]);

            $order->statusHistories()->create([
                'changed_by' => $request->user()->id,
                'old_status' => 'pending',
                'new_status' => 'accepted',
                'note' => 'Pesanan diterima oleh petani.',
            ]);
        });

        return redirect()
            ->route('farmer.orders.show', $id)
            ->with('success', 'Pesanan berhasil diterima dan stok produk telah diperbarui.');
    }

    public function reject(Request $request, string $id)
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
        ]);

        $farmer = $request->user()->farmerProfile;

        abort_unless($farmer, 403, 'Profil petani tidak ditemukan.');

        DB::transaction(function () use ($id, $farmer, $request, $validated) {
            $order = Order::where('farmer_id', $farmer->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($order->status !== 'pending') {
                throw ValidationException::withMessages([
                    'order' => 'Hanya pesanan yang masih menunggu yang dapat ditolak.',
                ]);
            }

            $order->update([
                'status' => 'rejected',
            ]);

            $order->statusHistories()->create([
                'changed_by' => $request->user()->id,
                'old_status' => 'pending',
                'new_status' => 'rejected',
                'note' => $validated['note'],
            ]);
        });

        return redirect()
            ->route('farmer.orders.show', $id)
            ->with('success', 'Pesanan berhasil ditolak.');
    }
}
