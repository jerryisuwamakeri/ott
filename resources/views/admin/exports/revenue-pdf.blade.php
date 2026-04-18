<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>OTT Revenue — {{ $periodLabel }}</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; font-size: 12px; color: #111827; background: #fff; }
    .header { display: flex; justify-content: space-between; align-items: flex-start; padding: 32px 40px 24px; border-bottom: 2px solid #f97316; }
    .logo { font-size: 22px; font-weight: 900; color: #f97316; letter-spacing: -0.5px; }
    .meta { text-align: right; color: #6b7280; font-size: 11px; }
    .meta strong { display: block; font-size: 16px; font-weight: 700; color: #111827; margin-bottom: 2px; }
    .summary { display: flex; gap: 0; padding: 20px 40px; background: #fafafa; border-bottom: 1px solid #e5e7eb; }
    .stat { flex: 1; padding: 0 20px; border-right: 1px solid #e5e7eb; }
    .stat:first-child { padding-left: 0; }
    .stat:last-child { border-right: none; }
    .stat-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #9ca3af; margin-bottom: 4px; }
    .stat-value { font-size: 20px; font-weight: 800; color: #111827; }
    .stat-value.orange { color: #f97316; }
    table { width: 100%; border-collapse: collapse; margin: 0; }
    thead th { background: #111827; color: #fff; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; padding: 10px 12px; text-align: left; }
    thead th:last-child { text-align: right; }
    tbody tr:nth-child(even) { background: #f9fafb; }
    tbody td { padding: 9px 12px; border-bottom: 1px solid #f3f4f6; color: #374151; vertical-align: middle; }
    tbody td:last-child { text-align: right; font-weight: 600; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 10px; font-weight: 600; }
    .badge-store { background: #eff6ff; color: #1d4ed8; }
    .badge-verify { background: #fff7ed; color: #ea580c; }
    .footer { padding: 16px 40px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; color: #9ca3af; font-size: 10px; margin-top: auto; }
    .no-print { position: fixed; top: 20px; right: 20px; display: flex; gap: 8px; z-index: 999; }
    .btn { padding: 8px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; }
    .btn-print { background: #111827; color: #fff; }
    .btn-back { background: #f3f4f6; color: #374151; text-decoration: none; display: inline-block; }
    @media print {
        .no-print { display: none !important; }
        body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
</head>
<body>

<div class="no-print">
    <a href="{{ route('admin.revenue.index', ['period' => $period]) }}" class="btn btn-back">← Back</a>
    <button class="btn btn-print" onclick="window.print()">Save as PDF</button>
</div>

<div class="header">
    <div style="display:flex;align-items:center;gap:10px">
        <img src="{{ public_path('logo.jpeg') }}" style="height:40px;width:auto;border-radius:8px" alt="OTT">
        <div>
            <div class="logo">OTT</div>
            <div style="color:#6b7280;font-size:11px;margin-top:2px">Order Through Trenz</div>
        </div>
    </div>
    <div class="meta">
        <strong>Revenue Report</strong>
        Period: {{ str_replace('_', ' ', $periodLabel) }}<br>
        Generated: {{ now()->format('d M Y, H:i') }}
    </div>
</div>

@php
    $total = $records->sum('amount_usd');
    $store = $records->where('source', 'store_subscription')->sum('amount_usd');
    $verify = $records->where('source', 'verification_subscription')->sum('amount_usd');
@endphp

<div class="summary">
    <div class="stat">
        <div class="stat-label">Total Revenue</div>
        <div class="stat-value orange">${{ number_format($total, 2) }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Store Subscriptions</div>
        <div class="stat-value">${{ number_format($store, 2) }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Verification Badges</div>
        <div class="stat-value">${{ number_format($verify, 2) }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Total Records</div>
        <div class="stat-value">{{ $records->count() }}</div>
    </div>
</div>

<div style="padding: 0 40px 40px;">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Source</th>
                <th>Store</th>
                <th>Description</th>
                <th>Date</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $r)
            <tr>
                <td style="color:#9ca3af">{{ $r->id }}</td>
                <td>
                    @if($r->source === 'store_subscription')
                        <span class="badge badge-store">Store Sub</span>
                    @else
                        <span class="badge badge-verify">Verification</span>
                    @endif
                </td>
                <td>{{ $r->store->name ?? '—' }}</td>
                <td style="color:#6b7280">{{ $r->description ?? '—' }}</td>
                <td style="color:#6b7280">{{ $r->created_at->format('d M Y') }}</td>
                <td>${{ number_format($r->amount_usd, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;padding:32px;color:#9ca3af">No records for this period.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    <span>OTT Platform — Confidential</span>
    <span>{{ $records->count() }} record(s) · {{ now()->format('Y') }}</span>
</div>

</body>
</html>
