<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function store(Request $request, string $orderId, string $itemId)
    {
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = Order::where('buyer_id', $request->user()->id)
            ->where('status', 'completed')
            ->findOrFail($orderId);

        $item = $order->items()->whereKey($itemId)->firstOrFail();

        if (Review::where('order_item_id', $item->id)->exists()) {
            throw ValidationException::withMessages([
                'review' => 'Produk ini sudah kamu ulas.',
            ]);
        }

        Review::create([
            'order_id' => $order->id,
            'order_item_id' => $item->id,
            'product_id' => $item->product_id,
            'buyer_id' => $request->user()->id,
            'rating' => $request->integer('rating'),
            'comment' => $request->input('comment'),
        ]);

        return redirect()
            ->route('buyer.orders.show', $order->id)
            ->with('success', 'Terima kasih! Ulasan produk berhasil dikirim.');
    }
}
