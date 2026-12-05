<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['images', 'category'])
            ->active();

        // Search
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($categorySlug = $request->get('category')) {
            $category = Category::where('slug', $categorySlug)->first();
            if ($category) {
                $query->where('kategori_produk_id', $category->id);
            }
        }

        // Price filter
        if ($minPrice = $request->get('min_price')) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice = $request->get('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }

        // Rating filter
        if ($minRating = $request->get('min_rating')) {
            
        }

        // Brand filter
        if ($brand = $request->get('brand')) {
            $query->where('brand', $brand);
        }

        // In stock filter
        if ($request->get('in_stock')) {
            $query->inStock();
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        match ($sort) {
            'price_asc'    => $query->orderBy('price', 'asc'),
            'price_desc'   => $query->orderBy('price', 'desc'),
            'rating'       => $query,
            'popular'      => $query->orderBy('sold_count', 'desc'),
            'name_asc'     => $query->orderBy('name', 'asc'),
            default        => $query->latest(),
        };

        $products   = $query->paginate(12)->withQueryString();
        $categories = Category::active()->root()->withCount('products')->get();
        $brands     = Product::active()->distinct()->pluck('brand')->filter()->values();

        return view('products.index', compact('products', 'categories', 'brands', 'sort'));
    }

    public function show(string $slug)
    {
        $product = Product::with([
            'images',
            'category',
            'variants' => fn($q) => $q->where('is_active', true),
        ])
        ->active()
        ->where('slug', $slug)
        ->firstOrFail();

        // Related products (same category, excluding this product)
        $relatedProducts = Product::with('images')
            ->active()
            ->inStock()
            ->where('kategori_produk_id', $product->kategori_produk_id)
            ->where('id', '!=', $product->id)
            
            ->limit(8)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function byCategory(string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();
        return redirect()->route('products.index', ['category' => $slug]);
    }

    public function search(Request $request)
    {
        return redirect()->route('products.index', ['q' => $request->get('q')]);
    }
}
