<?php

namespace App\Http\Controllers;

use App\Models\PromotionalBanner;
use Illuminate\Http\Request;

class PromotionalBannerController extends Controller
{
    public function store(Request $request)
    {
        $store = auth()->user()->store;
        abort_unless($store, 403);

        $data = $request->validate([
            'image'       => 'required|image|max:5120',
            'title'       => 'nullable|string|max:150',
            'link_url'    => 'nullable|url|max:300',
            'active_from' => 'nullable|date',
            'active_to'   => 'nullable|date|after:active_from',
        ]);

        $data['image']    = $request->file('image')->store('banners', 'public');
        $data['store_id'] = $store->id;

        PromotionalBanner::create($data);

        return back()->with('success', 'Promotional banner added.');
    }

    public function destroy(PromotionalBanner $banner)
    {
        $store = auth()->user()->store;
        abort_unless($banner->store_id === $store?->id || auth()->user()->isAdmin(), 403);
        $banner->delete();
        return back()->with('success', 'Banner removed.');
    }
}
