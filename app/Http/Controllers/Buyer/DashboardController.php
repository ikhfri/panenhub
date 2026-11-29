<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Report;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // ORDERS
        $orders = Order::where('buyer_id', $user->id);

        $totalOrders = (clone $orders)->count();

        $pendingOrders = (clone $orders)
            ->where('status', 'pending')
            ->count();

        $completedOrders = (clone $orders)
            ->where('status', 'completed')
            ->count();

        $activeOrders = (clone $orders)
            ->where('status', 'accepted')
            ->count();

        // CART
        $cartCount = $user->cart()
            ->withCount('items')
            ->first()
            ?->items_count ?? 0;

        // RECENT ORDERS
        $recentOrders = (clone $orders)
            ->with(['farmer', 'items'])
            ->latest()
            ->take(5)
            ->get();

        // REPORTS / PENGADUAN
        $reports = Report::where('reporter_id', $user->id);

        $totalReports = (clone $reports)->count();

        $pendingReports = (clone $reports)
            ->whereIn('status', ['pending', 'reviewing'])
            ->count();

        $resolvedReports = (clone $reports)
            ->where('status', 'resolved')
            ->count();

        $recentReports = (clone $reports)
            ->latest()
            ->take(5)
            ->get();

        return view('buyer.dashboard', compact(
            'user',
            'totalOrders',
            'pendingOrders',
            'activeOrders',
            'completedOrders',
            'cartCount',
            'recentOrders',
            'totalReports',
            'pendingReports',
            'resolvedReports',
            'recentReports'
        ));
    }
}
