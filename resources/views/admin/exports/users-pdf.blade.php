<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>OTT Users</title>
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
    table { width: 100%; border-collapse: collapse; }
    thead th { background: #111827; color: #fff; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; padding: 10px 10px; text-align: left; }
    tbody tr:nth-child(even) { background: #f9fafb; }
    tbody td { padding: 8px 10px; border-bottom: 1px solid #f3f4f6; color: #374151; vertical-align: middle; }
    .badge { display: inline-block; padding: 2px 7px; border-radius: 99px; font-size: 10px; font-weight: 600; }
    .badge-buyer { background: #f3f4f6; color: #374151; }
    .badge-seller { background: #eff6ff; color: #1d4ed8; }
    .badge-active { background: #f0fdf4; color: #15803d; }
    .badge-suspended { background: #fef2f2; color: #dc2626; }
    .footer { padding: 16px 40px; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; color: #9ca3af; font-size: 10px; }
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
    <a href="{{ route('admin.users.index') }}" class="btn btn-back">← Back</a>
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
        <strong>Users Report</strong>
        @if($request->search) Search: "{{ $request->search }}"<br>@endif
        @if($request->role) Role: {{ ucfirst($request->role) }}<br>@endif
        Generated: {{ now()->format('d M Y, H:i') }}
    </div>
</div>

<div class="summary">
    <div class="stat">
        <div class="stat-label">Total Exported</div>
        <div class="stat-value">{{ $users->count() }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Sellers</div>
        <div class="stat-value">{{ $users->where('role', 'seller')->count() }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Buyers</div>
        <div class="stat-value">{{ $users->where('role', 'buyer')->count() }}</div>
    </div>
    <div class="stat">
        <div class="stat-label">Suspended</div>
        <div class="stat-value" style="color:#dc2626">{{ $users->where('is_active', false)->count() }}</div>
    </div>
</div>

<div style="padding: 0 40px 40px;">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Store</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
            <tr>
                <td style="color:#9ca3af">{{ $u->id }}</td>
                <td style="font-weight:600">{{ $u->name }}</td>
                <td style="color:#6b7280">{{ $u->username ?? '—' }}</td>
                <td style="color:#6b7280">{{ $u->email }}</td>
                <td>
                    <span class="badge {{ $u->role === 'seller' ? 'badge-seller' : 'badge-buyer' }}">
                        {{ ucfirst($u->role) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ $u->is_active ? 'badge-active' : 'badge-suspended' }}">
                        {{ $u->is_active ? 'Active' : 'Suspended' }}
                    </span>
                </td>
                <td>{{ $u->store->name ?? '—' }}</td>
                <td style="color:#6b7280">{{ $u->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center;padding:32px;color:#9ca3af">No users found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="footer">
    <span>OTT Platform — Confidential</span>
    <span>{{ $users->count() }} user(s) · {{ now()->format('Y') }}</span>
</div>

</body>
</html>
