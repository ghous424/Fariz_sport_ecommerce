<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ─── Summary Cards ────────────────────────────────────────────────────
        $stats = [
            'total_revenue'    => Payment::where('status', 'paid')->sum('amount'),
            'today_revenue'    => Payment::where('status', 'paid')->whereDate('paid_at', today())->sum('amount'),
            'total_orders'     => Order::count(),
            'pending_orders'   => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'total_customers'  => User::where('role', 'user')->count(),
            'new_customers'    => User::where('role', 'user')->whereDate('created_at', today())->count(),
            'total_products'   => Product::active()->count(),
            'low_stock'        => Product::where('stock', '<=', 5)->where('stock', '>', 0)->count(),
            'out_of_stock'     => Product::where('stock', 0)->count(),
        ];

        // ─── Sales Chart (last 30 days) ───────────────────────────────────────
        $salesChart = Payment::where('status', 'paid')
            ->where('paid_at', '>=', now()->subDays(29))
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->selectRaw('DATE(paid_at) as date, SUM(amount) as total, COUNT(*) as count')
            ->orderBy('date')
            ->get();

        // ─── Recent Orders ────────────────────────────────────────────────────
        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->limit(10)
            ->get();

        // ─── Top Products ─────────────────────────────────────────────────────
        $topProducts = Product::with('images')
            ->orderBy('sold_count', 'desc')
            ->limit(5)
            ->get();

        // ─── Order Status Distribution ────────────────────────────────────────
        $orderStatus = Order::groupBy('status')
            ->selectRaw('status, COUNT(*) as count')
            ->pluck('count', 'status');

        return view('admin.dashboard', compact(
            'stats',
            'salesChart',
            'recentOrders',
            'topProducts',
            'orderStatus'
        ));
    }
}
