<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartItem::with(['product.images', 'variant'])
            ->where('pengguna_id', auth()->id())
            ->get();

        $subtotal = $cartItems->sum('subtotal');

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:produk,id',
            'variant_id' => 'nullable|exists:varian_produk,id',
            'quantity'   => 'required|integer|min:1|max:100',
        ]);

        $product = Product::findOrFail($request->product_id);

        if (!$product->is_active || $product->stock < 1) {
            return back()->with('error', 'Produk tidak tersedia.');
        }

        $cartItem = CartItem::where('pengguna_id', auth()->id())
            ->where('produk_id', $request->product_id)
            ->where('varian_id', $request->variant_id)
            ->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $request->quantity;
            if ($newQty > $product->stock) {
                return back()->with('warning', "Stok tidak cukup. Tersedia: {$product->stock}");
            }
            $cartItem->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'pengguna_id'    => auth()->id(),
                'produk_id' => $request->product_id,
                'varian_id' => $request->variant_id,
                'quantity'   => $request->quantity,
            ]);
        }

        $count = CartItem::where('pengguna_id', auth()->id())->sum('quantity');

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'cart_count' => $count]);
        }

        return back()->with('success', "Produk berhasil ditambahkan ke keranjang!");
    }

    public function update(Request $request, int $id)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:100']);

        $cartItem = CartItem::where('id', $id)
            ->where('pengguna_id', auth()->id())
            ->firstOrFail();

        if ($request->quantity > $cartItem->product->stock) {
            return response()->json([
                'error' => "Stok tidak cukup. Tersedia: {$cartItem->product->stock}"
            ], 422);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $subtotal   = $cartItem->subtotal;
        $cartTotal  = CartItem::with(['product', 'variant'])->where('pengguna_id', auth()->id())->get()->sum('subtotal');
        $cartCount  = CartItem::where('pengguna_id', auth()->id())->sum('quantity');

        return response()->json([
            'success'    => true,
            'subtotal'   => number_format($subtotal, 0, ',', '.'),
            'cart_total' => number_format($cartTotal, 0, ',', '.'),
            'cart_count' => $cartCount,
        ]);
    }

    public function remove(int $id)
    {
        CartItem::where('id', $id)
            ->where('pengguna_id', auth()->id())
            ->delete();

        $cartTotal = CartItem::with(['product', 'variant'])->where('pengguna_id', auth()->id())->get()->sum('subtotal');
        $cartCount = CartItem::where('pengguna_id', auth()->id())->sum('quantity');

        if (request()->expectsJson()) {
            return response()->json([
                'success'    => true,
                'cart_total' => number_format($cartTotal, 0, ',', '.'),
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function clear()
    {
        CartItem::where('pengguna_id', auth()->id())->delete();
        return back()->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
