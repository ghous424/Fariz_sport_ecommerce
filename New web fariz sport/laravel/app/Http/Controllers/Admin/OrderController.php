<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('search');

        $query = Order::with(['user', 'payment'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $orders = $query->paginate(15);
        
        // Count for badges
        $countsQuery = Order::query();

        $counts = [
            'all' => (clone $countsQuery)->count(),
            'pending' => (clone $countsQuery)->where('status', 'pending')->count(),
            'paid' => (clone $countsQuery)->where('status', 'paid')->count(),
            'processing' => (clone $countsQuery)->where('status', 'processing')->count(),
            'shipped' => (clone $countsQuery)->where('status', 'shipped')->count(),
            'delivered' => (clone $countsQuery)->where('status', 'delivered')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'status', 'search', 'counts'));
    }

    public function show(string $id)
    {
        $order = Order::with(['user', 'items.product', 'items.variant', 'payment', 'shipment'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,delivered,completed,cancelled'
        ]);

        $wasCancelled = $order->status === 'cancelled';

        $order->update([
            'status' => $request->status,
            'cancelled_at' => $request->status === 'cancelled' ? now() : $order->cancelled_at,
            'delivered_at' => $request->status === 'delivered' ? now() : $order->delivered_at,
        ]);

        // If cancelled, restore stock (sekali saja)
        if ($request->status === 'cancelled' && !$wasCancelled) {
            foreach ($order->items as $item) {
                if ($item->varian_id && $item->variant) {
                    $item->variant->increment('stock', $item->quantity);
                } else {
                    $item->product->increment('stock', $item->quantity);
                }
            }
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function addShipment(Request $request, string $id)
    {
        $order = Order::findOrFail($id);

        // Aturan status input resi berlaku untuk SEMUA role
        if (!in_array($order->status, ['processing', 'shipped'])) {
            abort(403, 'Akses ditolak. Resi hanya dapat diinput saat pesanan berstatus Diproses (processing) atau Dikirim (shipped).');
        }

        $request->validate([
            'tracking_number' => 'required|string|max:100',
        ]);

        if ($order->status === 'processing') {
            // Input resi baru: ubah status pesanan menjadi shipped
            $order->update([
                'status' => 'shipped',
                'shipped_at' => now(),
            ]);
        }
        // Koreksi resi (status sudah shipped): cukup perbarui data pengiriman di bawah

        // Buat atau perbarui record pengiriman (koreksi aman tanpa duplikat)
        Shipment::updateOrCreate(
            ['pesanan_id' => $order->id],
            [
                'courier' => $order->shipping_courier,
                'service' => $order->shipping_service,
                'tracking_number' => $request->tracking_number,
                'status' => 'in_transit',
                'shipped_at' => $order->shipment ? $order->shipment->shipped_at : now(),
            ]
        );

        return back()->with('success', 'Nomor resi berhasil disimpan.');
    }

    public function invoice(string $id)
    {
        $order = Order::with(['items', 'user', 'payment'])->findOrFail($id);

        return view('orders.invoice', compact('order'));
    }
}
