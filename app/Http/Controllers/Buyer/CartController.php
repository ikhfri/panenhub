<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Menampilkan keranjang buyer.
     */
    public function index(Request $request)
    {
        $cart = $this->getCart($request);

        $cart->load([
            'items.product.category',
            'items.product.primaryImage',
            'items.product.farmer',
        ]);

        $items = $cart->items->filter(function ($item) {
            $product = $item->product;

            return $product
                && !$product->trashed()
                && $product->status === 'active'
                && $product->stock > 0
                && $product->farmer?->verification_status === 'verified';
        });

        $subtotal = $items->sum(function ($item) {
            return (float) $item->product->price * $item->quantity;
        });

        return view('buyer.cart.index', compact(
            'cart',
            'items',
            'subtotal'
        ));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::query()
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->whereHas('farmer', function ($query) {
                $query->where('verification_status', 'verified');
            })
            ->findOrFail($validated['product_id']);

        if ($validated['quantity'] > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Jumlah melebihi stok produk yang tersedia.',
            ]);
        }

        DB::transaction(function () use ($request, $product, $validated) {
            $cart = $this->getCart($request);

            $item = $cart->items()
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = ($item?->quantity ?? 0) + $validated['quantity'];

            if ($newQuantity > $product->stock) {
                throw new \DomainException(
                    'Jumlah produk di keranjang melebihi stok yang tersedia.'
                );
            }

            $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $newQuantity]
            );
        });

        return redirect()
            ->route('buyer.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Mengubah jumlah produk.
     */
    public function update(Request $request, int $item)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getCart($request);

        $cartItem = $cart->items()
            ->with('product')
            ->findOrFail($item);

        $product = $cartItem->product;

        if (
            !$product ||
            $product->trashed() ||
            $product->status !== 'active' ||
            $product->farmer?->verification_status !== 'verified'
        ) {
            return back()->withErrors([
                'cart' => 'Produk ini sudah tidak tersedia.',
            ]);
        }

        if ($validated['quantity'] > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Jumlah melebihi stok yang tersedia.',
            ]);
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function destroy(Request $request, int $item)
    {
        $cart = $this->getCart($request);

        $cart->items()->whereKey($item)->firstOrFail()->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    /**
     * Mengambil atau membuat keranjang milik buyer.
     */
    private function getCart(Request $request): Cart
    {
        return Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);
    }
}
