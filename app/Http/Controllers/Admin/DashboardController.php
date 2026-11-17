<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FarmerProfile;
use App\Models\Product;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),

            'total_buyers' => User::where('role', 'buyer')->count(),

            'total_farmers' => User::where('role', 'farmer')->count(),

            'verified_farmers' => FarmerProfile::where(
                'verification_status',
                'verified'
            )->count(),

            'pending_farmers' => FarmerProfile::where(
                'verification_status',
                'pending'
            )->count(),

            'active_products' => Product::where(
                'status',
                'active'
            )->count(),

            'total_orders' => Order::count(),

            'pending_orders' => Order::where(
                'status',
                'pending'
            )->count(),
        ];

        $recentOrders = Order::with([
            'buyer',
            'farmer.user',
        ])
            ->latest()
            ->take(5)
            ->get();

        $pendingFarmers = FarmerProfile::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'pendingFarmers'
        ));
    }
}
