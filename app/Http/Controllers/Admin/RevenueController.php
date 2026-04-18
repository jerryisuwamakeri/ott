<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminRevenue;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    private function filteredQuery(string $period)
    {
        return AdminRevenue::whereIn('source', ['store_subscription', 'verification_subscription'])
            ->when($period !== 'all', function ($q) use ($period) {
                match ($period) {
                    '1month'  => $q->where('created_at', '>=', now()->startOfMonth()),
                    '3months' => $q->where('created_at', '>=', now()->subMonths(3)->startOfDay()),
                    '6months' => $q->where('created_at', '>=', now()->subMonths(6)->startOfDay()),
                    '1year'   => $q->whereYear('created_at', now()->year),
                    default   => null,
                };
            });
    }

    public function export(Request $request)
    {
        $period  = $request->query('period', 'all');
        $format  = $request->query('format', 'csv');
        $records = $this->filteredQuery($period)->orderByDesc('created_at')->get();

        $periodLabel = match ($period) {
            '1month'  => 'This_Month',
            '3months' => 'Last_3_Months',
            '6months' => 'Last_6_Months',
            '1year'   => 'This_Year',
            default   => 'All_Time',
        };

        if ($format === 'csv') {
            $filename = "OTT_Revenue_{$periodLabel}_" . now()->format('Ymd') . '.csv';
            $headers  = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"{$filename}\""];

            $callback = function () use ($records) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['ID', 'Source', 'Amount (USD)', 'Store', 'Description', 'Date']);
                foreach ($records as $r) {
                    fputcsv($out, [
                        $r->id,
                        ucwords(str_replace('_', ' ', $r->source)),
                        number_format($r->amount_usd, 2),
                        $r->store->name ?? '—',
                        $r->description ?? '—',
                        $r->created_at->format('Y-m-d H:i'),
                    ]);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }

        // PDF — print-optimised HTML
        return view('admin.exports.revenue-pdf', compact('records', 'period', 'periodLabel'));
    }

    public function index()
    {
        $period = request('period', 'all');

        $base = AdminRevenue::whereIn('source', ['store_subscription', 'verification_subscription']);

        $filtered = (clone $base)->when($period !== 'all', function ($q) use ($period) {
            match ($period) {
                '1month'  => $q->where('created_at', '>=', now()->startOfMonth()),
                '3months' => $q->where('created_at', '>=', now()->subMonths(3)->startOfDay()),
                '6months' => $q->where('created_at', '>=', now()->subMonths(6)->startOfDay()),
                '1year'   => $q->whereYear('created_at', now()->year),
                default   => null,
            };
        });

        $revenues = (clone $filtered)->orderByDesc('created_at')->paginate(30)->withQueryString();

        $summary = [
            'total'             => (clone $filtered)->sum('amount_usd'),
            'store_subs'        => (clone $filtered)->where('source', 'store_subscription')->sum('amount_usd'),
            'verification_subs' => (clone $filtered)->where('source', 'verification_subscription')->sum('amount_usd'),
            'this_month'        => (clone $base)
                                        ->whereMonth('created_at', now()->month)
                                        ->whereYear('created_at', now()->year)
                                        ->sum('amount_usd'),
        ];

        // Monthly breakdown — last 12 months (always all-time, for the list view)
        $monthlyBreakdown = collect(range(11, 0))->map(function ($monthsAgo) {
            $date = now()->subMonths($monthsAgo);
            $store = AdminRevenue::where('source', 'store_subscription')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount_usd');
            $verification = AdminRevenue::where('source', 'verification_subscription')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('amount_usd');
            return [
                'month'        => $date->format('M Y'),
                'store'        => $store,
                'verification' => $verification,
                'total'        => $store + $verification,
            ];
        })->filter(fn($m) => $m['total'] > 0 || now()->subMonths(0)->format('M Y') === $m['month']);

        return view('admin.revenue.index', compact('revenues', 'summary', 'period', 'monthlyBreakdown'));
    }
}
