<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', '!=', 'pending')->sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();
        $recentOrders = Order::with('user', 'orderItems.product')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'recentOrders'
        ));
    }
}
