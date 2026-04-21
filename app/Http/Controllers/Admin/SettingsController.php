<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'platform_fee_pct'         => AppSetting::get('platform_fee_pct', '5'),
            'announcement_text'        => AppSetting::get('announcement_text', ''),
            'announcement_active'      => AppSetting::get('announcement_active', '0'),
            'announcement_type'        => AppSetting::get('announcement_type', 'info'),
            'require_seller_approval'  => AppSetting::get('require_seller_approval', '0'),
            'low_stock_threshold'      => AppSetting::get('low_stock_threshold', '5'),
            'spam_score_threshold'     => AppSetting::get('spam_score_threshold', '50'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'platform_fee_pct'        => 'required|numeric|min:0|max:50',
            'announcement_text'       => 'nullable|string|max:500',
            'announcement_active'     => 'boolean',
            'announcement_type'       => 'required|in:info,warning,success,error',
            'require_seller_approval' => 'boolean',
            'low_stock_threshold'     => 'required|integer|min:0|max:100',
            'spam_score_threshold'    => 'required|integer|min:1|max:100',
        ]);

        foreach ($data as $key => $value) {
            AppSetting::set($key, $value ?? '0');
        }

        ActivityLogger::admin('settings.updated', 'Updated platform settings');

        return back()->with('success', 'Settings saved.');
    }
}
