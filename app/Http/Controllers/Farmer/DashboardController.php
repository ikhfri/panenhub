<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $farmer = $request->user()->farmerProfile;

        if (!$farmer) {
            abort(403, 'Profil petani tidak ditemukan.');
        }

        $products = $farmer->products();

        $stats = [
            'total_products' => (clone $products)->count(),

            'active_products' => (clone $products)
                ->where('status', 'active')
                ->count(),

            'draft_products' => (clone $products)
                ->where('status', 'draft')
                ->count(),

            'total_orders' => $farmer->orders()->count(),

            'pending_orders' => $farmer->orders()
                ->where('status', 'pending')
                ->count(),
        ];

        $recentProducts = $farmer->products()
            ->with('primaryImage')
            ->latest()
            ->take(5)
            ->get();

        return view('farmer.dashboard', compact(
            'farmer',
            'stats',
            'recentProducts'
        ));
    }
}
