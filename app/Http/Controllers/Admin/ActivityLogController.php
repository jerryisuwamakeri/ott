<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        return view('admin.activity-log.index');
    }

    public function export(Request $request)
    {
        $query = ActivityLog::with('user')->orderByDesc('created_at');

        if ($request->action) {
            $query->where('action', 'like', $request->action . '.%');
        }
        if ($request->date === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($request->date === 'week') {
            $query->where('created_at', '>=', now()->startOfWeek());
        } elseif ($request->date === 'month') {
            $query->where('created_at', '>=', now()->startOfMonth());
        }

        $logs = $query->limit(5000)->get();

        $filename = 'activity-log-' . now()->format('Y-m-d') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($logs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Time', 'User', 'Role', 'Action', 'Description', 'IP Address', 'Properties']);

            foreach ($logs as $log) {
                fputcsv($handle, [
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'System',
                    $log->user?->role ?? '',
                    $log->action,
                    $log->description,
                    $log->ip_address ?? '',
                    $log->properties ? json_encode($log->properties) : '',
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
