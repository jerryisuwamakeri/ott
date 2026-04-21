<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return view('search.index', ['query' => $q, 'stores' => collect(), 'products' => collect()]);
        }

        $stores = Store::with('user')
            ->where('is_active', true)
            ->where(fn($query) =>
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%")
                      ->orWhere('category', 'like', "%{$q}%")
            )
            ->withCount('products')
            ->take(6)
            ->get();

        $products = Product::with('store')
            ->where('is_active', true)
            ->where('in_stock', true)
            ->where(fn($query) =>
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('description', 'like', "%{$q}%")
                      ->orWhere('category', 'like', "%{$q}%")
            )
            ->paginate(15)
            ->withQueryString();

        return view('search.index', compact('q', 'stores', 'products'));
    }
}
