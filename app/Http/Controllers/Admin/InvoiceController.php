<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function show(int $orderId): View
    {
        $order = Order::findOrFail($orderId);
        
        // Ensure user has permission to view this order
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        
        return view('admin.invoice', compact('order'));
    }
}
