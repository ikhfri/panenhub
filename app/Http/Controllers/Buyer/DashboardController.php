<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::where('buyer_id', $user->id);

        $totalOrders = (clone $orders)->count();

        $pendingOrders = (clone $orders)
            ->where('status', 'pending')
            ->count();

        $completedOrders = (clone $orders)
            ->where('status', 'completed')
            ->count();

        $activeOrders = (clone $orders)
            ->whereIn('status', ['accepted'])
            ->count();

        $cartCount = $user->cart()
            ->withCount('items')
            ->first()
            ?->items_count ?? 0;

        $recentOrders = (clone $orders)
            ->with(['farmer', 'items'])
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
            'recentOrders'
        ));
    }
}