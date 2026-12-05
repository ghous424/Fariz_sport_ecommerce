<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $cartItems = CartItem::with(['product', 'variant'])
            ->where('pengguna_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $addresses = $user->addresses()->latest()->get();
        $defaultAddress = $user->defaultAddress() ?? $addresses->first();

        // Calculate totals
        $subtotal = $cartItems->sum('subtotal');
        $discount = 0;
        
        if (session()->has('coupon')) {
            $coupon = Coupon::where('code', session('coupon')['code'])->first();
            if ($coupon && $coupon->isValid()) {
                $discount = $coupon->calculateDiscount($subtotal);
            } else {
                session()->forget('coupon');
            }
        }

        $total = $subtotal - $discount;

        return view('checkout.index', compact('cartItems', 'addresses', 'defaultAddress', 'subtotal', 'discount', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:alamat_pengiriman,id',
            'shipping_courier' => 'required|string',
            'shipping_service' => 'required|string',
            'shipping_cost' => 'required|numeric|min:0',
        ]);

        $user = auth()->user();
        $cartItems = CartItem::with(['product.images', 'variant'])->where('pengguna_id', $user->id)->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        // Verify stock
        foreach ($cartItems as $item) {
            $stock = $item->variant ? $item->variant->stock : $item->product->stock;
            if ($stock < $item->quantity) {
                return back()->with('error', "Stok untuk produk {$item->product->name} tidak mencukupi.");
            }
        }

        // Alamat wajib milik pengguna yang sedang login
        $address = $user->addresses()->where('id', $request->address_id)->first();
        if (!$address) {
            return back()->with('error', 'Alamat pengiriman tidak valid.');
        }
        
        $subtotal = $cartItems->sum('subtotal');
        $discount = 0;
        $couponId = null;

        if (session()->has('coupon')) {
            $coupon = Coupon::where('code', session('coupon')['code'])->first();
            if ($coupon && $coupon->isValid()) {
                $couponId = $coupon->id;
                
                // Tambahan: cek kembali penggunaan kupon agar tidak bisa di-bypass
                $alreadyUsed = $user->userCoupons()->where('kupon_id', $couponId)->exists();
                if ($alreadyUsed) {
                    session()->forget('coupon');
                    return back()->with('error', 'Kupon sudah pernah digunakan.');
                }

                $discount = $coupon->calculateDiscount($subtotal);
            }
        }

        // Ongkir dihitung ulang di server (tidak mempercayai nilai dari browser)
        $shippingCost = $this->findShippingCost($request->shipping_courier, $request->shipping_service);
        if ($shippingCost === null) {
            return back()->with('error', 'Layanan pengiriman tidak valid.');
        }
        if ($couponId && isset($coupon) && $coupon->type === 'free_shipping') {
            $discount = $shippingCost; // kupon gratis ongkir
        }
        $total = ($subtotal - $discount) + $shippingCost;

        DB::beginTransaction();
        try {
            // Create Order
            $order = Order::create([
                'pengguna_id' => $user->id,
                'alamat_pengiriman_id' => $address->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'kupon_id' => $couponId,
                'notes' => $request->notes,
                // Snapshot address
                'shipping_address' => [
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'full_address' => $address->full_address,
                    'city_id' => $address->city_id,
                    'city' => $address->city,
                    'province_id' => $address->province_id,
                    'province' => $address->province,
                    'postal_code' => $address->postal_code,
                ],
                'shipping_courier' => $request->shipping_courier,
                'shipping_service' => $request->shipping_service,
            ]);

            // Create Order Items & Reduce Stock with lockForUpdate
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'pesanan_id' => $order->id,
                    'produk_id' => $item->produk_id,
                    'varian_id' => $item->varian_id,
                    'product_name' => $item->product->name,
                    'product_image' => optional($item->product->images->first())->image_path,
                    'variant_info' => $item->variant ? ['name' => $item->variant->name] : null,
                    'sku' => $item->product->sku,
                    'price' => $item->variant ? $item->variant->final_price : $item->product->effective_price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                ]);

                // Reduce stock safely
                if ($item->variant) {
                    $variant = \App\Models\ProductVariant::where('id', $item->varian_id)->lockForUpdate()->first();
                    if ($variant->stock < $item->quantity) {
                        throw new \Exception("Stok varian {$variant->name} tidak mencukupi.");
                    }
                    $variant->decrement('stock', $item->quantity);
                } else {
                    $product = \App\Models\Product::where('id', $item->produk_id)->lockForUpdate()->first();
                    if ($product->stock < $item->quantity) {
                        throw new \Exception("Stok produk {$product->name} tidak mencukupi.");
                    }
                    $product->decrement('stock', $item->quantity);
                }
            }

            // Record coupon usage
            if ($couponId) {
                $coupon->increment('used_count');
                $user->userCoupons()->create([
                    'kupon_id' => $couponId,
                    'used_at' => now(),
                ]);
            }

            // Clear Cart
            CartItem::where('pengguna_id', $user->id)->delete();
            session()->forget('coupon');

            DB::commit();

            return redirect()->route('orders.show', $order->order_number)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon) {
            return back()->with('error', 'Kupon tidak ditemukan.');
        }

        if (!$coupon->isValid()) {
            return back()->with('error', 'Kupon tidak valid atau sudah kedaluwarsa.');
        }

        $subtotal = CartItem::with(['product', 'variant'])->where('pengguna_id', auth()->id())->get()->sum('subtotal');
        
        if ($subtotal < $coupon->min_purchase) {
            return back()->with('error', "Minimal belanja untuk kupon ini adalah Rp " . number_format($coupon->min_purchase, 0, ',', '.'));
        }

        // Check if user already used this coupon (if single use)
        $used = auth()->user()->userCoupons()->where('kupon_id', $coupon->id)->exists();
        if ($used) {
            return back()->with('error', 'Anda sudah menggunakan kupon ini.');
        }

        session(['coupon' => [
            'code' => $coupon->code,
            'discount_text' => $coupon->type === 'percent' ? $coupon->value . '%' : 'Rp ' . number_format($coupon->value, 0, ',', '.')
        ]]);

        return back()->with('success', 'Kupon berhasil digunakan!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Kupon dibatalkan.');
    }

    public function getShippingCost(Request $request)
    {
        // Mock RajaOngkir response for rapid implementation
        // In real app, this would call RajaOngkir API
        $request->validate([
            'destination' => 'required',
            'weight' => 'required|numeric'
        ]);

        return response()->json(['results' => $this->shippingOptions()]);
    }

    /**
     * Tarif ongkir simulasi (pengganti RajaOngkir). Dipakai oleh halaman checkout
     * dan oleh proses checkout untuk menghitung ulang ongkir di sisi server.
     */
    private function shippingOptions(): array
    {
        return [
            [
                'code' => 'jne',
                'name' => 'Jalur Nugraha Ekakurir (JNE)',
                'costs' => [
                    ['service' => 'REG', 'description' => 'Layanan Reguler', 'cost' => [['value' => 15000, 'etd' => '2-3 Hari']]],
                    ['service' => 'YES', 'description' => 'Yakin Esok Sampai', 'cost' => [['value' => 25000, 'etd' => '1 Hari']]],
                ]
            ],
            [
                'code' => 'jnt',
                'name' => 'J&T Express',
                'costs' => [
                    ['service' => 'EZ', 'description' => 'Reguler', 'cost' => [['value' => 16000, 'etd' => '2-3 Hari']]],
                ]
            ]
        ];
    }

    private function findShippingCost(string $courier, string $service): ?float
    {
        foreach ($this->shippingOptions() as $option) {
            if (strcasecmp($option['code'], $courier) !== 0) continue;
            foreach ($option['costs'] as $cost) {
                if (strcasecmp($cost['service'], $service) === 0) {
                    return (float) $cost['cost'][0]['value'];
                }
            }
        }
        return null;
    }

    public function paymentNotification(Request $request)
    {
        // TODO: Implementasi verifikasi signature Midtrans
        // $serverKey = config('midtrans.server_key');
        // ...
        
        abort(503, 'Payment callback is disabled in simulation mode.');
    }
}
