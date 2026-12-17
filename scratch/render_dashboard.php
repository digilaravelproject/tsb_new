<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$stats = [
    'revenue' => 50000, 'orders' => 21, 'pending_orders' => 3, 'processing_orders' => 2,
    'dispatched_orders' => 5, 'delivered_orders' => 8, 'cancelled_orders' => 1, 'returned_orders' => 2,
    'products' => 242, 'customers' => 150, 'today_revenue' => 2500, 'today_orders' => 3,
    'orders_delta' => 10.5, 'revenue_delta' => -3.2, 'new_customers_today' => 4,
];
$chartLabels = ['1 Dec', '2 Dec', '3 Dec'];
$chartRevenue = [100, 200, 300];
$chartOrders = [1, 2, 3];
$orders = collect([
    (object) ['id' => 1, 'order_number' => 'TSB-1', 'order_status' => 'pending', 'total_amount' => 999, 'user' => (object) ['name' => 'A'], 'customer_name' => 'G', 'items' => collect([(object) []])],
]);

try {
    $html = view('admin.dashboard', [
        'pageTitle' => 'Dashboard',
        'stats' => $stats,
        'chartLabels' => $chartLabels, 'chartRevenue' => $chartRevenue, 'chartOrders' => $chartOrders,
        'todayOrders' => $orders, 'recentOrders' => $orders,
        'topSelling' => collect([(object) ['id' => 9, 'name' => 'Test', 'main_image' => null, 'total_sold_qty' => 10, 'total_sold_value' => 500]]),
        'lowStockProducts' => collect([(object) ['id' => 9, 'name' => 'LowP', 'sku' => 'SKU1', 'in_stock' => 0]]),
        'bestCategories' => collect([(object) ['name' => 'Bras', 'qty' => 5]]),
    ])->render();
    echo "RENDER OK, length=" . strlen($html) . "\n";
    foreach (['Sales Overview', 'Order Status', 'Quick Actions', "Today's Orders", 'Top Products', 'Low Stock', 'Recent Orders', 'salesChart', 'statusChart', 'chart.js', 'Products', 'Today'] as $n) {
        echo (str_contains($html, $n) ? "OK " : "MISSING ") . $n . "\n";
    }
    echo str_contains($html, 'Catalog') ? "WARN: 'Catalog' still present\n" : "OK: 'Catalog' removed (now Products)\n";
} catch (Throwable $e) {
    echo "RENDER ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
}
