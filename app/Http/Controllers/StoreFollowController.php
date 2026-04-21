<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\StoreFollower;

class StoreFollowController extends Controller
{
    public function toggle(Store $store)
    {
        $user     = auth()->user();
        $existing = StoreFollower::where('user_id', $user->id)->where('store_id', $store->id)->first();

        if ($existing) {
            $existing->delete();
            $following = false;
        } else {
            StoreFollower::create(['user_id' => $user->id, 'store_id' => $store->id]);
            $following = true;
        }

        if (request()->wantsJson()) {
            return response()->json(['following' => $following]);
        }

        return back()->with('success', $following ? "You're now following {$store->name}." : "Unfollowed {$store->name}.");
    }
}
