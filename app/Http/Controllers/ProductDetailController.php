<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductDetailController extends Controller
{
    
public function show(string $id)
{
    $product = Product::query()
        ->with([
            'category',
            'images',
            'farmer.user',
            'reviews' => function ($query) {
                $query->with('buyer')
                    ->latest()
                    ->limit(10);
            },
        ])
        ->withCount('reviews')
        ->withAvg('reviews', 'rating')
        ->where('status', 'active')
        ->where('stock', '>', 0)
        ->whereHas('farmer', function ($query) {
            $query->where('verification_status', 'verified');
        })
        ->findOrFail($id);

    return view('public.products.show', compact('product'));
}

}
