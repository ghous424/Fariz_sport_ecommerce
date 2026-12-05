<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Uji regresi rilis 20 tabel: memastikan halaman utama tidak error (500)
 * dan aturan hak akses/keamanan yang diperbaiki tetap berlaku.
 * Membutuhkan database testing yang sudah di-migrate dan di-seed.
 */
class RilisHalamanTest extends TestCase
{
    use DatabaseTransactions;

    private function user(string $email): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    public function test_halaman_publik_dan_pelanggan_tidak_error()
    {
        $product = Product::active()->firstOrFail();
        $category = Category::firstOrFail();
        $customer = $this->user('customer@example.com');

        foreach (['/', '/products', '/products?category=' . $category->slug, '/products/' . $product->slug, '/help', '/help/return-policy', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }

        foreach (['/', '/products/' . $product->slug, '/cart', '/account/profile', '/account/orders', '/account/addresses'] as $url) {
            $this->actingAs($customer)->get($url)->assertOk();
        }
    }

    public function test_halaman_admin_superadmin_tidak_error()
    {
        $admin = $this->user('superadmin@farrizsport.com');
        $product = Product::firstOrFail();
        $category = Category::firstOrFail();

        $urls = [
            '/admin/dashboard', '/admin/products', '/admin/products/create',
            '/admin/products/' . $product->id, '/admin/products/' . $product->id . '/edit',
            '/admin/categories', '/admin/categories/create', '/admin/categories/' . $category->id . '/edit',
            '/admin/orders', '/admin/customers', '/admin/payments', '/admin/promotions',
            '/admin/promotions/create', '/admin/reports', '/admin/reports/print',
            '/admin/users', '/admin/users/create',
        ];
        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_form_admin_menyimpan_ke_kolom_yang_benar()
    {
        $admin = $this->user('superadmin@farrizsport.com');
        $category = Category::firstOrFail();

        $this->actingAs($admin)->post('/admin/promotions', [
            'code' => 'rilis10', 'type' => 'percent', 'value' => 10, 'is_active' => 1,
        ])->assertRedirect();
        $this->assertDatabaseHas('kupon', ['code' => 'RILIS10', 'type' => 'percent']);

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Kategori Rilis', 'parent_id' => $category->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('kategori_produk', ['name' => 'Kategori Rilis', 'induk_id' => $category->id]);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Produk Rilis', 'category_id' => $category->id, 'price' => 10000,
            'stock' => 5, 'sku' => 'RILIS-001', 'description' => 'uji', 'weight' => 100, 'is_active' => 1,
            'variants' => [['name' => 'M', 'stock' => 2, 'price_adjustment' => 1000, 'sku' => 'M']],
        ])->assertRedirect();
        $product = Product::where('sku', 'RILIS-001')->firstOrFail();
        $this->assertEquals($category->id, $product->kategori_produk_id);
        $this->assertDatabaseHas('varian_produk', ['produk_id' => $product->id, 'name' => 'M', 'sku_suffix' => 'M']);

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Admin Rilis', 'email' => 'admin.rilis@example.com', 'role' => 'admin',
            'password' => 'Password123!', 'password_confirmation' => 'Password123!',
        ])->assertRedirect();
        $newAdmin = User::where('email', 'admin.rilis@example.com')->firstOrFail();
        $this->assertTrue($newAdmin->isAdmin());
        $this->actingAs($newAdmin)->get('/admin/orders')->assertOk();
    }

    public function test_isolasi_akses_dua_aktor_admin_dan_customer()
    {
        $customer = $this->user('customer@example.com');

        foreach (['/admin/dashboard', '/admin/users', '/admin/promotions', '/admin/reports', '/admin/payments', '/admin/products/create'] as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }

        // Customer tidak boleh membuat akun admin
        $this->actingAs($customer)->post('/admin/users', [
            'name' => 'X', 'email' => 'x.rilis@example.com', 'role' => 'admin',
            'password' => 'Password123!', 'password_confirmation' => 'Password123!',
        ])->assertForbidden();
        $this->assertDatabaseMissing('pengguna', ['email' => 'x.rilis@example.com']);
    }

    public function test_tidak_ada_jalur_pintas_email_admin()
    {
        $user = User::factory()->create(['email' => 'admin@farrizsport.com']);
        $user->forceFill(['is_active' => true])->save();
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_checkout_menolak_alamat_orang_lain_dan_menghitung_ongkir_di_server()
    {
        $customer = $this->user('customer@example.com');
        $product = Product::active()->where('stock', '>', 3)->whereDoesntHave('variants')->firstOrFail();

        $other = User::factory()->create();
        $otherAddress = Address::create([
            'pengguna_id' => $other->id, 'recipient_name' => 'Orang Lain', 'phone' => '1',
            'province' => 'A', 'city' => 'B', 'district' => 'C', 'postal_code' => '1', 'full_address' => 'Z',
        ]);

        $this->actingAs($customer)->post('/cart/add', ['product_id' => $product->id, 'quantity' => 1]);
        $before = Order::count();
        $this->actingAs($customer)->post('/checkout', [
            'address_id' => $otherAddress->id, 'shipping_courier' => 'jne', 'shipping_service' => 'REG', 'shipping_cost' => 0,
        ]);
        $this->assertEquals($before, Order::count());

        $own = Address::create([
            'pengguna_id' => $customer->id, 'recipient_name' => 'Budi', 'phone' => '0812',
            'province' => 'DKI', 'city' => 'Jakarta', 'district' => 'X', 'postal_code' => '11510', 'full_address' => 'Jl. Uji 1',
        ]);
        $this->actingAs($customer)->post('/checkout', [
            'address_id' => $own->id, 'shipping_courier' => 'jne', 'shipping_service' => 'REG', 'shipping_cost' => 0,
        ]);
        $order = Order::where('pengguna_id', $customer->id)->latest('id')->firstOrFail();
        $this->assertEquals(15000, (float) $order->shipping_cost);
        $this->assertEquals($own->id, $order->alamat_pengiriman_id);
        $this->assertEquals('Budi', $order->shipping_address['recipient_name']);

        $this->actingAs($customer)->get('/orders/' . $order->order_number)->assertOk();
        $this->actingAs($customer)->get('/orders/' . $order->order_number . '/invoice')->assertOk();
    }
}
