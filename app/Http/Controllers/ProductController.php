<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use App\Services\ActivityLogger;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use AuthorizesRequests;
    public function show(Product $product)
    {
        $product->increment('views');
        $product->load('store.user');
        $related = Product::where('store_id', $product->store_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(6)->get();
        return view('products.show', compact('product', 'related'));
    }

    public function create()
    {
        $store = auth()->user()->store;
        if (!$store || !$store->is_active) {
            return back()->with('error', 'Your store must be active to add products.');
        }
        return view('products.create', compact('store'));
    }

    public function store(Request $request)
    {
        $store = auth()->user()->store;
        if (!$store || !$store->is_active) abort(403);

        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string|max:3000',
            'price'       => 'required|numeric|min:50',
            'currency'    => 'nullable|string|max:5',
            'category'    => 'nullable|string|max:50',
            'stock'       => 'required|integer|min:0',
            'tags'        => 'nullable|array|max:10',
            'tags.*'      => 'string|max:30',
            'images.*'    => 'nullable|image|max:15360',
        ], [
            'price.min' => 'Cannot sell product below 50USD.',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $images[] = $img->store('products', 'public');
            }
        }
        $data['images']    = $images;
        $data['store_id']  = $store->id;
        $data['in_stock']  = $data['stock'] > 0;

        $product = Product::create($data);

        ActivityLogger::product('created', "Added product \"{$product->name}\" to store \"{$store->name}\"", $product);

        return redirect()->route('seller.dashboard')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'description' => 'nullable|string|max:3000',
            'price'       => 'required|numeric|min:50',
            'category'    => 'nullable|string|max:50',
            'stock'       => 'required|integer|min:0',
            'is_active'   => 'boolean',
            'tags'        => 'nullable|array|max:10',
            'tags.*'      => 'string|max:30',
        ], [
            'price.min' => 'Cannot sell product below 50USD.',
        ]);

        $data['in_stock'] = $data['stock'] > 0;
        $product->update($data);

        ActivityLogger::product('updated', "Updated product \"{$product->name}\"", $product);

        return back()->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $name = $product->name;
        $product->delete();

        ActivityLogger::product('deleted', "Deleted product \"{$name}\"", null);

        return back()->with('success', 'Product removed.');
    }
}
