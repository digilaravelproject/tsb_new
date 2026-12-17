<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ---- KPI values ----
        $todayStart = now()->startOfDay();
        $yesterdayStart = now()->subDay()->startOfDay();

        $totalRevenue = (float) Order::whereIn('order_status', ['processing', 'dispatched', 'delivered'])->sum('total_amount');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCustomers = User::count();

        $todayRevenue = (float) Order::where('created_at', '>=', $todayStart)->sum('total_amount');
        $todayOrders = Order::where('created_at', '>=', $todayStart)->count();
        $yesterdayOrders = Order::whereBetween('created_at', [$yesterdayStart, $todayStart])->count();
        $yesterdayRevenue = (float) Order::whereBetween('created_at', [$yesterdayStart, $todayStart])->sum('total_amount');

        $ordersDelta = $yesterdayOrders > 0
            ? round((($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100, 1)
            : ($todayOrders > 0 ? 100.0 : 0.0);
        $revenueDelta = $yesterdayRevenue > 0
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 1)
            : ($todayRevenue > 0 ? 100.0 : 0.0);

        $newCustomersToday = User::where('created_at', '>=', $todayStart)->count();

        // ---- Real-time order status breakdown ----
        $statusBreakdown = Order::selectRaw('order_status, COUNT(*) as cnt')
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
            'today_revenue' => $todayRevenue,
            'today_orders' => $todayOrders,
            'orders_delta' => $ordersDelta,
            'revenue_delta' => $revenueDelta,
            'new_customers_today' => $newCustomersToday,
        ];

        // ---- Last 14 days chart series ----
        $days = collect(range(13, 0))->map(fn (int $i) => now()->subDays($i)->toDateString());
        $salesByDay = Order::where('created_at', '>=', $days->first() ? Carbon::parse($days->first()) : now()->subDays(13))
            ->toBase()
            ->selectRaw('DATE(created_at) as day, SUM(total_amount) as revenue, COUNT(*) as orders')
            ->groupBy('day')
            ->get()
            ->keyBy('day')
            ->map(fn ($row) => [
                'revenue' => (float) $row->revenue,
                'orders' => (int) $row->orders,
            ]);

        $chartLabels = $days->map(fn (string $d) => Carbon::parse($d)->format('d M'))->values();
        $chartRevenue = $days->map(fn (string $d) => round((float) ($salesByDay[$d]['revenue'] ?? 0), 2));
        $chartOrders = $days->map(fn (string $d) => (int) ($salesByDay[$d]['orders'] ?? 0));

        // ---- Today's orders + recent orders ----
        $todayOrdersList = Order::where('created_at', '>=', $todayStart)
            ->with(['user:id,name,phone', 'items'])
            ->latest()
            ->take(12)
            ->get();
        $recentOrders = Order::with('user:id,name,phone')->latest()->take(8)->get();

        // ---- Top selling products ----
        $topSelling = Product::with(['brand', 'productVariants'])
            ->withSum('orderItems as total_sold_qty', 'quantity')
            ->withSum('orderItems as total_sold_value', 'total_price')
            ->orderByDesc('total_sold_qty')
            ->take(5)
            ->get();

        // ---- Low stock ----
        $lowStockProducts = Product::where('track_inventory', true)
            ->whereColumn('in_stock', '<=', 'alert_quantity')
            ->orderBy('in_stock')
            ->take(8)
            ->get();

        // ---- Best selling categories (last 30 days) ----
        $bestCategories = OrderItem::query()
            ->whereHas('order', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)))
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('category_product', 'category_product.product_id', '=', 'products.id')
            ->leftJoin('categories', 'categories.id', '=', 'category_product.category_id')
            ->selectRaw('categories.name as name, SUM(order_items.quantity) as qty, SUM(order_items.total_price) as value')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'pageTitle' => 'Dashboard',
            'stats' => $stats,
            'chartLabels' => $chartLabels,
            'chartRevenue' => $chartRevenue,
            'chartOrders' => $chartOrders,
            'todayOrders' => $todayOrdersList,
            'recentOrders' => $recentOrders,
            'topSelling' => $topSelling,
            'lowStockProducts' => $lowStockProducts,
            'bestCategories' => $bestCategories,
        ]);
    }

    /**
     * Quick JSON endpoint for the dashboard refresh button.
     */
    public function refreshStats(): JsonResponse
    {
        $todayStart = now()->startOfDay();

        $stats = [
            'today_orders' => Order::where('created_at', '>=', $todayStart)->count(),
            'today_revenue' => (float) Order::where('created_at', '>=', $todayStart)->sum('total_amount'),
            'pending_orders' => Order::where('order_status', 'pending')->count(),
        ];

        return response()->json($stats);
    }
}
