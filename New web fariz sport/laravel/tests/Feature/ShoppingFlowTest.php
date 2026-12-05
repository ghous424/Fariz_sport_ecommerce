<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ShoppingFlowTest extends TestCase
{
    use DatabaseTransactions; // Gunakan transaksi agar DB tidak kotor

    public function test_customer_can_add_to_cart_and_checkout()
    {
        $customer = User::where('email', 'customer@example.com')->first();
        $product = Product::first();
        
        $initialStock = $product->stock;

        // 1. Add to cart
        $response = $this->actingAs($customer)->post('/cart/add', [
            'product_id' => $product->id, // validation expects product_id
            'quantity' => 2
        ]);
        $response->assertStatus(302);
        
        $this->assertDatabaseHas('item_keranjang', [
            'pengguna_id' => $customer->id,
            'produk_id' => $product->id,
            'quantity' => 2
        ]);

        $address = \App\Models\Address::create([
            'pengguna_id' => $customer->id,
            'recipient_name' => 'Budi',
            'phone' => '08123',
            'province' => 'DKI Jakarta',
            'province_id' => '1',
            'city' => 'Jakarta Selatan',
            'city_id' => '1',
            'postal_code' => '12345',
            'full_address' => 'Jl. Test No. 1',
            'is_default' => true
        ]);

        // 2. Checkout (Simulate checkout process)
        $response = $this->actingAs($customer)->post('/checkout', [
            'address_id' => $address->id,
            'shipping_courier' => 'jne',
            'shipping_service' => 'reg',
            'shipping_cost' => 15000,
            'payment_method' => 'bank_transfer',
            'notes' => 'Test order'
        ]);
        
        if ($response->isRedirect() && session()->has('errors')) {
            dd(session('errors')->all());
        }
        
        $response->assertStatus(302); // Redirects to payment or order success

        // Assert order created
        $order = Order::where('pengguna_id', $customer->id)->latest()->first();
        $this->assertNotNull($order);
        
        // Assert stock reduced
        $product->refresh();
        $this->assertEquals($initialStock - 2, $product->stock, "Stock harus berkurang tepat 2");
        
        // Assert cart empty
        $cartCount = CartItem::where('pengguna_id', $customer->id)->count();
        $this->assertEquals(0, $cartCount, "Keranjang harus kosong setelah checkout");
    }
}
