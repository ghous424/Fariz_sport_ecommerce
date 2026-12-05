<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show($orderNumber)
    {
        $order = Order::with(['items.product', 'items.variant', 'payment', 'shipment'])
            ->where('order_number', $orderNumber)
            ->where('pengguna_id', auth()->id())
            ->firstOrFail();

        // In a real Midtrans integration, you would generate a Snap Token here
        // if the order is still pending and payment hasn't been created yet.
        // For this rapid implementation, we'll mock the Snap Token.
        $snapToken = null;
        if ($order->status === 'pending') {
            $snapToken = 'mock_snap_token_' . $order->order_number;
        }

        return view('orders.show', compact('order', 'snapToken'));
    }

    public function cancel(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('pengguna_id', auth()->id())
            ->firstOrFail();

        if ($order->status !== 'pending') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        $order->update(['status' => 'cancelled', 'cancelled_at' => now()]);

        // Restore stock
        foreach ($order->items as $item) {
            if ($item->varian_id && $item->variant) {
                $item->variant->increment('stock', $item->quantity);
            } else {
                $item->product->increment('stock', $item->quantity);
            }
        }

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function confirmDelivery(Request $request, $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('pengguna_id', auth()->id())
            ->firstOrFail();

        if ($order->status !== 'shipped') {
            return back()->with('error', 'Status pesanan tidak valid untuk konfirmasi.');
        }

        $order->update(['status' => 'delivered', 'delivered_at' => now()]);

        return back()->with('success', 'Pesanan telah dikonfirmasi diterima. Terima kasih telah berbelanja!');
    }

    public function invoice($orderNumber)
    {
        $order = Order::with(['items', 'user', 'payment'])
            ->where('order_number', $orderNumber)
            ->where('pengguna_id', auth()->id())
            ->firstOrFail();

        // Since we are doing a rapid implementation, instead of generating a real PDF,
        // we'll just render an invoice view that can be printed by the browser.
        return view('orders.invoice', compact('order'));
    }
}
