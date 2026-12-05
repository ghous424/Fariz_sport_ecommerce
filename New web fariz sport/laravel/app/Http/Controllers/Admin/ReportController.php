<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Sales Data
        $orders = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed'])
            ->get();

        $totalRevenue = $orders->sum('total');
        $totalOrders = $orders->count();
        $totalDiscount = $orders->sum('discount');

        // Top Products
        $topProducts = OrderItem::select('produk_id', 'product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as revenue'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                  ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed']);
            })
            ->groupBy('produk_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact('startDate', 'endDate', 'totalRevenue', 'totalOrders', 'totalDiscount', 'topProducts'));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $orders = Order::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed'])
            ->get();

        $totalRevenue = $orders->sum('total');
        $totalOrders = $orders->count();

        $topProducts = OrderItem::select('produk_id', 'product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(subtotal) as revenue'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                  ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered', 'completed']);
            })
            ->groupBy('produk_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        // Print view
        return view('admin.reports.print', compact('startDate', 'endDate', 'totalRevenue', 'totalOrders', 'topProducts', 'orders'));
    }
}
