<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalRevenue = (float) Order::whereIn('order_status', ['processing', 'dispatched', 'delivered'])->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $totalProducts = Product::count();
        $totalCustomers = User::count();

        $stats = [
            'revenue' => $totalRevenue,
            'orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'products' => $totalProducts,
            'customers' => $totalCustomers,
        ];

        $recentOrders = Order::with('items')->latest()->take(8)->get();
        $lowStockProducts = Product::where('track_inventory', true)
            ->whereColumn('in_stock', '<=', 'alert_quantity')
            ->orderBy('in_stock')
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
