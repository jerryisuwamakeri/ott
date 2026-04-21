<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $items = auth()->user()->wishlists()->with('product.store')->latest('id')->get();
        return view('wishlist.index', compact('items'));
    }

    public function toggle(Product $product)
    {
        $user     = auth()->user();
        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
        } else {
            Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);
            $wishlisted = true;
        }

        if (request()->wantsJson()) {
            return response()->json(['wishlisted' => $wishlisted]);
        }

        return back()->with('success', $wishlisted ? 'Added to wishlist.' : 'Removed from wishlist.');
    }

    public function remove(Wishlist $wishlist)
    {
        abort_unless($wishlist->user_id === auth()->id(), 403);
        $wishlist->delete();
        return back()->with('success', 'Removed from wishlist.');
    }
}
