<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IpBan;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class IpBanController extends Controller
{
    public function index()
    {
        $bans = IpBan::with('banner')->orderByDesc('created_at')->paginate(20);
        return view('admin.ip-bans.index', compact('bans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ip_address' => 'required|ip',
            'reason'     => 'nullable|string|max:300',
            'expires_at' => 'nullable|date|after:now',
        ]);

        IpBan::updateOrCreate(
            ['ip_address' => $data['ip_address']],
            [...$data, 'banned_by' => auth()->id()]
        );

        ActivityLogger::admin('ip.banned', "Banned IP {$data['ip_address']}", null, ['reason' => $data['reason'] ?? null]);

        return back()->with('success', "IP {$data['ip_address']} has been banned.");
    }

    public function destroy(IpBan $ipBan)
    {
        $ip = $ipBan->ip_address;
        $ipBan->delete();

        ActivityLogger::admin('ip.unbanned', "Removed ban for IP {$ip}");

        return back()->with('success', "IP {$ip} unbanned.");
    }
}
