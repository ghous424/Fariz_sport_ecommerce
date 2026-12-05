<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {

        $featuredProducts = Product::with(['images', 'category'])
            ->active()
            ->featured()
            ->inStock()
            
            ->limit(8)
            ->get();

        $flashSaleProducts = Product::with(['images', 'category'])
            ->active()
            ->flashSale()
            ->limit(6)
            ->get();

        $categories = Category::active()
            ->root()
            ->withCount(['products' => fn($q) => $q->active()])
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $newArrivals = Product::with(['images', 'category'])
            ->active()
            ->inStock()
            ->latest()
            ->limit(8)
            ->get();

        $bestSellers = Product::with(['images', 'category'])
            ->active()
            ->inStock()
            ->orderBy('sold_count', 'desc')
            ->limit(8)
            ->get();

        return view('home', compact(
            'featuredProducts',
            'flashSaleProducts',
            'categories',
            'newArrivals',
            'bestSellers'
        ));
    }
}
