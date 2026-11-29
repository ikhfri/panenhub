<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $farmer = $user->farmerProfile;

        if (!$farmer) {
            abort(403, 'Profil petani tidak ditemukan.');
        }

        // PRODUCT STATISTICS
        $products = $farmer->products();

        // ORDER STATISTICS
        $orders = $farmer->orders();

        $stats = [
            'total_products' => (clone $products)->count(),

            'active_products' => (clone $products)
                ->where('status', 'active')
                ->count(),

            'draft_products' => (clone $products)
                ->where('status', 'draft')
                ->count(),

            'total_orders' => (clone $orders)->count(),

            'pending_orders' => (clone $orders)
                ->where('status', 'pending')
                ->count(),
        ];

        // RECENT PRODUCTS
        $recentProducts = $farmer->products()
            ->with('primaryImage')
            ->latest()
            ->take(5)
            ->get();

        // REPORTS / PENGADUAN
        $reports = Report::where('reporter_id', $user->id);

        $reportStats = [
            'total' => (clone $reports)->count(),

            'pending' => (clone $reports)
                ->where('status', 'pending')
                ->count(),

            'reviewing' => (clone $reports)
                ->where('status', 'reviewing')
                ->count(),

            'resolved' => (clone $reports)
                ->where('status', 'resolved')
                ->count(),

            'rejected' => (clone $reports)
                ->where('status', 'rejected')
                ->count(),
        ];

        $recentReports = (clone $reports)
            ->latest()
            ->take(5)
            ->get();

        return view('farmer.dashboard', compact(
            'user',
            'farmer',
            'stats',
            'recentProducts',
            'reportStats',
            'recentReports'
        ));
    }
}
