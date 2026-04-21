<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject_type' => 'required|string|in:App\Models\Store,App\Models\Product,App\Models\User',
            'subject_id'   => 'required|integer',
            'reason'       => 'required|string|in:spam,scam,inappropriate,counterfeit,other',
            'description'  => 'nullable|string|max:1000',
        ]);

        // Prevent duplicate open reports from same user
        $existing = Report::where('reporter_id', auth()->id())
            ->where('subject_type', $data['subject_type'])
            ->where('subject_id', $data['subject_id'])
            ->whereIn('status', ['open', 'reviewed'])
            ->first();

        if ($existing) {
            return back()->with('info', 'You already have an open report for this item.');
        }

        Report::create([...$data, 'reporter_id' => auth()->id()]);

        return back()->with('success', 'Report submitted. Our team will review it shortly.');
    }
}
