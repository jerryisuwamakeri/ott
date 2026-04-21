<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\StoreVerification;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    /**
     * List all stores with verification status.
     */
    public function index(Request $request)
    {
        $query = Store::with(['user', 'activeVerification'])
            ->withCount('products');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('slug', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filter === 'verified') {
            $query->where('is_verified', true);
        } elseif ($request->filter === 'unverified') {
            $query->where('is_verified', false);
        } elseif ($request->filter === 'manual') {
            $query->where('verification_type', 'manual');
        }

        $stores = $query->orderByDesc('created_at')->paginate(20);
        return view('admin.verification.index', compact('stores'));
    }

    /**
     * Show the manual-verification log.
     */
    public function manualLog()
    {
        $verifications = StoreVerification::with(['store', 'grantedBy'])
            ->where('type', 'manual')
            ->orderByDesc('granted_at')
            ->paginate(20);

        return view('admin.verification.manual-log', compact('verifications'));
    }

    /**
     * Grant manual verification to a store.
     */
    public function grantManual(Request $request, Store $store)
    {
        $request->validate(['note' => 'nullable|string|max:500']);

        // Revoke any existing verification first
        StoreVerification::where('store_id', $store->id)
            ->where('is_active', true)
            ->update(['is_active' => false, 'revoked_at' => now()]);

        StoreVerification::create([
            'store_id'   => $store->id,
            'granted_by' => auth()->id(),
            'type'       => 'manual',
            'is_active'  => true,
            'admin_note' => $request->note,
            'granted_at' => now(),
        ]);

        $store->update([
            'is_verified'       => true,
            'verification_type' => 'manual',
            'verified_at'       => now(),
        ]);

        ActivityLogger::verification('granted', "Manually granted verification badge to store \"{$store->name}\"", $store, [
            'note' => $request->note,
        ]);

        return back()->with('success', "Verification badge granted to {$store->name}.");
    }

    /**
     * Revoke a manual verification.
     */
    public function revokeManual(StoreVerification $verification)
    {
        $store = $verification->store;

        $verification->update(['is_active' => false, 'revoked_at' => now()]);

        // Check if there's a paid verification still active
        $hasPaid = $store->verifications()
            ->where('type', 'paid')
            ->where('is_active', true)
            ->exists();

        if (!$hasPaid) {
            $store->update([
                'is_verified'       => false,
                'verification_type' => 'none',
            ]);
        }

        ActivityLogger::verification('revoked', "Revoked manual verification from store \"{$store->name}\"", $store);

        return back()->with('success', "Manual verification revoked from {$store->name}.");
    }
}
