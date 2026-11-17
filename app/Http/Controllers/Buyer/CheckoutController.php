<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Request $request)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $items = $cart->items()
            ->with(['product.category', 'product.farmer'])
            ->get()
            ->filter(function ($item) {
                $product = $item->product;

                return $product
                    && $product->status === 'active'
                    && ! $product->trashed()
                    && $product->farmer?->verification_status === 'verified';
            });

        if ($items->isEmpty()) {
            return redirect()
                ->route('buyer.cart.index')
                ->with('error', 'Keranjang kamu masih kosong atau tidak memiliki produk yang tersedia.');
        }

        $addresses = Address::where('user_id', $request->user()->id)
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        $subtotal = $items->sum(
            fn ($item) => $item->product->price * $item->quantity
        );

        return view('buyer.checkout.index', compact(
            'items',
            'addresses',
            'subtotal'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fulfillment_method' => ['required', 'in:delivery,pickup'],
            'payment_method' => ['required', 'in:bank_transfer,cod'],
            'address_id' => ['nullable', 'integer'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['fulfillment_method'] === 'delivery') {
            $request->validate([
                'address_id' => ['required', 'integer'],
            ]);
        }

        $address = null;

        if (! empty($validated['address_id'])) {
            $address = Address::where('user_id', $request->user()->id)
                ->findOrFail($validated['address_id']);
        }

        $cart = Cart::where('user_id', $request->user()->id)->firstOrFail();

        $createdOrders = DB::transaction(function () use (
            $cart,
            $request,
            $validated,
            $address
        ) {
            $cartItems = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kamu kosong.',
                ]);
            }

            $groupedItems = collect();

            foreach ($cartItems as $cartItem) {
                $product = Product::withTrashed()
                    ->lockForUpdate()
                    ->find($cartItem->product_id);

                if (
                    ! $product ||
                    $product->trashed() ||
                    $product->status !== 'active' ||
                    ! $product->farmer()->where('verification_status', 'verified')->exists()
                ) {
                    throw ValidationException::withMessages([
                        'cart' => "Produk {$product?->name} sudah tidak tersedia. Periksa kembali keranjang kamu.",
                    ]);
                }

                if ($cartItem->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}.",
                    ]);
                }

                $groupedItems->push([
                    'cart_item' => $cartItem,
                    'product' => $product,
                ]);
            }

            $orders = collect();

            foreach ($groupedItems->groupBy(
                fn ($item) => $item['product']->farmer_id
            ) as $farmerId => $farmerItems) {
                $subtotal = $farmerItems->sum(
                    fn ($item) => $item['product']->price
                        * $item['cart_item']->quantity
                );

                $order = Order::create([
                    'order_number' => 'PH-' . Str::upper(Str::random(12)),
                    'buyer_id' => $request->user()->id,
                    'farmer_id' => $farmerId,
                    'status' => 'pending',
                    'fulfillment_method' => $validated['fulfillment_method'],

                    'recipient_name' => $address?->recipient_name,
                    'recipient_phone' => $address?->phone,
                    'province' => $address?->province,
                    'city' => $address?->city,
                    'district' => $address?->district,
                    'postal_code' => $address?->postal_code,
                    'address_line' => $address?->address_line,

                    'subtotal' => $subtotal,
                    'delivery_fee' => 0,
                    'total_amount' => $subtotal,
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($farmerItems as $item) {
                    $product = $item['product'];
                    $quantity = $item['cart_item']->quantity;

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_unit' => $product->unit,
                        'price' => $product->price,
                        'quantity' => $quantity,
                        'subtotal' => $product->price * $quantity,
                    ]);
                }

                $order->payment()->create([
                    'payment_method' => $validated['payment_method'],
                    'status' => 'pending',
                    'amount' => $subtotal,
                ]);

                $orders->push($order);
            }

            // Stok belum dikurangi di tahap checkout.
            // Pengurangan dilakukan saat petani menerima pesanan.
            $cart->items()->delete();

            return $orders;
        });

     return redirect()
    ->route('buyer.orders.index')
    ->with('success', count($createdOrders) . ' pesanan berhasil dibuat.');
    }
}