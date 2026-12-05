<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Jalur1RoleTest extends TestCase
{
    use DatabaseTransactions;

    public function test_role_access_to_admin_dashboard(): void
    {
        // 1. Guest diarahkan ke login
        $this->get('/admin/dashboard')->assertRedirect('/login');

        // 2. Customer (role = 'user') ditolak dengan 403
        $customer = User::where('email', 'customer@example.com')->first();
        if ($customer) {
            $this->actingAs($customer)->get('/admin/dashboard')->assertStatus(403);
        }

        // 3. Admin (role = 'admin') diizinkan
        $admin = User::where('email', 'superadmin@farrizsport.com')->first();
        if ($admin) {
            $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        }
    }

    public function test_admin_order_payment_shipment_and_cancellation_flow(): void
    {
        $admin = User::where('email', 'superadmin@farrizsport.com')->first();
        $customer = User::where('email', 'customer@example.com')->first();

        if (!$admin || !$customer) {
            return;
        }

        $address = \App\Models\Address::firstOrCreate(
            ['pengguna_id' => $customer->id],
            [
                'recipient_name' => 'Test', 'phone' => '123',
                'province' => 'DKI', 'province_id' => '1',
                'city' => 'Jakarta', 'city_id' => '1',
                'postal_code' => '12345', 'full_address' => 'Test Address',
                'is_default' => true,
            ]
        );

        $order = \App\Models\Order::create([
            'pengguna_id' => $customer->id,
            'alamat_pengiriman_id' => $address->id,
            'order_number' => 'TEST-' . uniqid(),
            'status' => 'pending',
            'subtotal' => 100000,
            'total' => 100000,
            'shipping_cost' => 0,
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
        ]);

        $product = \App\Models\Product::first();
        $initialStock = $product->stock;

        \App\Models\OrderItem::create([
            'pesanan_id' => $order->id,
            'produk_id' => $product->id,
            'product_name' => $product->name,
            'price' => 100000,
            'quantity' => 1,
            'subtotal' => 100000,
        ]);

        $payment = \App\Models\Payment::create([
            'pesanan_id' => $order->id,
            'method' => 'bank_transfer',
            'amount' => 100000,
            'status' => 'pending',
        ]);

        // Customer tidak boleh mengakses halaman pesanan admin
        $this->actingAs($customer)->get('/admin/orders')->assertStatus(403);
        $this->actingAs($customer)->get("/admin/orders/{$order->id}")->assertStatus(403);

        // Admin bisa mengakses daftar dan detail pesanan
        $this->actingAs($admin)->get('/admin/orders')->assertStatus(200);
        $this->actingAs($admin)->get("/admin/orders/{$order->id}")->assertStatus(200);

        // Verifikasi pembayaran oleh Admin
        $this->actingAs($admin)->post("/admin/payments/{$payment->id}/verify")->assertStatus(302);
        $this->assertDatabaseHas('pembayaran', ['id' => $payment->id, 'status' => 'paid']);
        $this->assertDatabaseHas('pesanan', ['id' => $order->id, 'status' => 'paid']);

        // Ubah status pesanan ke processing
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", ['status' => 'processing'])->assertStatus(302);
        $this->assertDatabaseHas('pesanan', ['id' => $order->id, 'status' => 'processing']);

        // Input resi oleh Admin
        $this->actingAs($admin)->post("/admin/orders/{$order->id}/shipment", ['tracking_number' => 'RESI123'])->assertStatus(302);
        $this->assertDatabaseHas('pengiriman', ['pesanan_id' => $order->id, 'tracking_number' => 'RESI123']);
        $this->assertDatabaseHas('pesanan', ['id' => $order->id, 'status' => 'shipped']);

        // Koreksi resi saat status shipped
        $this->actingAs($admin)->post("/admin/orders/{$order->id}/shipment", ['tracking_number' => 'RESI456'])->assertStatus(302);
        $this->assertDatabaseHas('pengiriman', ['pesanan_id' => $order->id, 'tracking_number' => 'RESI456']);

        // Batalkan pesanan mengembalikan stok
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", ['status' => 'cancelled'])->assertStatus(302);
        $this->assertDatabaseHas('pesanan', ['id' => $order->id, 'status' => 'cancelled']);
        $this->assertEquals($initialStock + 1, $product->fresh()->stock);
    }

    public function test_shipment_status_rules_and_null_address_invoice(): void
    {
        $admin = User::where('email', 'superadmin@farrizsport.com')->first();
        $customer = User::where('email', 'customer@example.com')->first();

        if (!$admin || !$customer) {
            return;
        }

        $address = \App\Models\Address::firstOrCreate(
            ['pengguna_id' => $customer->id],
            [
                'recipient_name' => 'Penerima Test', 'phone' => '08123456789',
                'province' => 'DKI', 'province_id' => '1', 'city' => 'Jakarta', 'city_id' => '1',
                'postal_code' => '12345', 'full_address' => 'Jalan Test', 'is_default' => true,
            ]
        );

        foreach (['pending', 'paid', 'delivered', 'completed', 'cancelled', 'refunded'] as $status) {
            $order = \App\Models\Order::create([
                'pengguna_id' => $customer->id,
                'alamat_pengiriman_id' => $address->id,
                'order_number' => 'TEST-' . strtoupper($status) . '-' . uniqid(),
                'status' => $status,
                'subtotal' => 100000,
                'total' => 100000,
                'shipping_cost' => 0,
                'shipping_courier' => 'jne',
                'shipping_service' => 'reg',
            ]);

            $this->actingAs($admin)
                ->post("/admin/orders/{$order->id}/shipment", ['tracking_number' => 'RESI-REJECT-' . $status])
                ->assertStatus(403);
            $this->assertEquals(0, \App\Models\Shipment::where('pesanan_id', $order->id)->count());
        }

        $nullAddressOrder = \App\Models\Order::create([
            'pengguna_id' => $customer->id,
            'alamat_pengiriman_id' => null,
            'order_number' => 'TEST-NULL-ADDRESS-' . uniqid(),
            'status' => 'completed',
            'subtotal' => 100000,
            'total' => 100000,
            'shipping_cost' => 0,
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
        ]);

        $responseNull = $this->actingAs($admin)->get("/admin/orders/{$nullAddressOrder->id}/invoice");
        $responseNull->assertStatus(200);
        $responseNull->assertSee('Alamat pengiriman tidak tersedia');
    }
}
