<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;

class HomeController extends Controller
{
    public function index()
    {
        $featuredStores = Store::with('user')
            ->where('is_active', true)
            ->where('is_verified', true)
            ->inRandomOrder()
            ->take(8)
            ->get();

        $latestProducts = Product::with('store')
            ->where('is_active', true)
            ->where('in_stock', true)
            ->orderByDesc('created_at')
            ->take(16)
            ->get();

        $categories = Product::where('is_active', true)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('home', compact('featuredStores', 'latestProducts', 'categories'));
    }
}
