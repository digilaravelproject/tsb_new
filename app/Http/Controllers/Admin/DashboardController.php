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
        $totalProducts = Product::count();
        $totalCustomers = User::count();

        // Real-time status breakdown
        $statusBreakdown = Order::selectRaw("order_status, COUNT(*) as cnt")
            ->groupBy('order_status')
            ->pluck('cnt', 'order_status');

        $pendingOrders = (int) ($statusBreakdown['pending'] ?? 0);
        $processingOrders = (int) ($statusBreakdown['processing'] ?? 0);
        $dispatchedOrders = (int) ($statusBreakdown['dispatched'] ?? 0);
        $deliveredOrders = (int) ($statusBreakdown['delivered'] ?? 0);
        $cancelledOrders = (int) ($statusBreakdown['cancelled'] ?? 0);
        $returnedOrders = (int) ($statusBreakdown['returned'] ?? 0);

        $stats = [
            'revenue' => $totalRevenue,
            'orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'dispatched_orders' => $dispatchedOrders,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            'returned_orders' => $returnedOrders,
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
