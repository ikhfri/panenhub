<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount([
                'products' => function ($query) {
                    $query->where('status', 'active')
                        ->where('stock', '>', 0)
                        ->whereHas('farmer', function ($farmerQuery) {
                            $farmerQuery->where(
                                'verification_status',
                                'verified'
                            );
                        });
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(6)
            ->get();

        $products = Product::query()
            ->with([
                'category',
                'primaryImage',
                'farmer.user',
            ])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->whereHas('farmer', function ($query) {
                $query->where('verification_status', 'verified');
            })
            ->latest()
            ->take(8)
            ->get();

        return view('public.home', compact(
            'categories',
            'products'
        ));
    }
}
