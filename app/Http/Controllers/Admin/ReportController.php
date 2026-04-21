<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with('reporter')->orderByDesc('created_at');

        if ($request->status) $query->where('status', $request->status);
        if ($request->reason) $query->where('reason', $request->reason);

        $reports = $query->paginate(20);
        $counts  = [
            'open'      => Report::where('status', 'open')->count(),
            'reviewed'  => Report::where('status', 'reviewed')->count(),
            'resolved'  => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        return view('admin.reports.index', compact('reports', 'counts'));
    }

    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'status'     => 'required|in:reviewed,resolved,dismissed',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $report->update([
            'status'      => $data['status'],
            'admin_note'  => $data['admin_note'],
            'resolved_by' => auth()->id(),
            'resolved_at' => now(),
        ]);

        ActivityLogger::admin('report.updated', "Marked report #{$report->id} as {$data['status']}", $report);

        return back()->with('success', 'Report updated.');
    }
}
