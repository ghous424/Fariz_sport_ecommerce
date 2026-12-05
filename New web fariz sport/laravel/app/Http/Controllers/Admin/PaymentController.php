<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Payment;
use App\Models\Order;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['order', 'order.user'])->latest();
        
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->whereHas('order', function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%");
            });
        }
        
        $payments = $query->paginate(15)->withQueryString();
        
        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['order', 'order.user', 'order.items'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            if ($payment->status === 'paid') {
                \Illuminate\Support\Facades\DB::rollBack();
                return back()->with('error', 'Pembayaran sudah terverifikasi.');
            }

            $payment->update([
                'status' => 'paid',
                'paid_at' => now()
            ]);

            // Update order status if payment is verified
            if ($payment->order && $payment->order->status === 'pending') {
                $payment->order->update(['status' => 'paid']);
            }

            \Illuminate\Support\Facades\DB::commit();
            return back()->with('success', 'Pembayaran berhasil diverifikasi. Status pesanan sekarang adalah Paid.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return back()->with('error', 'Gagal memverifikasi pembayaran: ' . $e->getMessage());
        }
    }

    public function refund(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        
        if ($payment->status === 'refunded') {
            return back()->with('error', 'Pembayaran sudah di-refund sebelumnya.');
        }

        $payment->update([
            'status' => 'refunded'
        ]);

        if ($payment->order) {
            $payment->order->update(['status' => 'cancelled']);
        }

        return back()->with('success', 'Pembayaran berhasil di-refund dan pesanan dibatalkan.');
    }
}
