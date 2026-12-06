<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductDetailController extends Controller
{
    public function show(string $id): View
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

        $ratingTotals = $product->reviews()
            ->reorder()
            ->selectRaw('rating, count(*) as total')
            ->groupBy('rating')
            ->pluck('total', 'rating');

        $ratingCounts = collect(range(5, 1))
            ->mapWithKeys(fn (int $rating): array => [$rating => (int) ($ratingTotals[$rating] ?? 0)])
            ->all();

        return view('public.products.show', compact('product', 'ratingCounts'));
    }
}
