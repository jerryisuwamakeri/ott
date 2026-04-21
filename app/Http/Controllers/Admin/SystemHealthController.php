<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SystemHealthController extends Controller
{
    public function index()
    {
        $health = [
            'database'    => $this->checkDatabase(),
            'cache'       => $this->checkCache(),
            'storage'     => $this->checkStorage(),
            'queue'       => $this->checkQueue(),
            'log_size'    => $this->logSize(),
        ];

        $dbStats = [
            'total_users'     => DB::table('users')->count(),
            'total_stores'    => DB::table('stores')->count(),
            'total_products'  => DB::table('products')->count(),
            'total_messages'  => DB::table('messages')->count(),
            'total_logs'      => DB::table('activity_logs')->count(),
        ];

        $recentErrors = $this->getRecentErrors();

        return view('admin.health.index', compact('health', 'dbStats', 'recentErrors'));
    }

    private function checkDatabase(): array
    {
        try {
            $start = microtime(true);
            DB::select('select 1');
            $ms = round((microtime(true) - $start) * 1000, 2);
            return ['status' => 'ok', 'message' => "Connected ({$ms}ms)"];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function checkCache(): array
    {
        try {
            Cache::put('health_check', 1, 5);
            Cache::get('health_check');
            return ['status' => 'ok', 'message' => 'Cache working'];
        } catch (\Throwable $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    private function checkStorage(): array
    {
        $path = storage_path('app/public');
        $free = disk_free_space($path);
        $total = disk_total_space($path);
        $used  = $total - $free;
        $pct   = $total > 0 ? round(($used / $total) * 100) : 0;
        $status = $pct > 90 ? 'warning' : 'ok';
        return [
            'status'  => $status,
            'message' => $pct . '% used (' . $this->formatBytes($used) . ' / ' . $this->formatBytes($total) . ')',
            'percent' => $pct,
        ];
    }

    private function checkQueue(): array
    {
        try {
            $failed = DB::table('failed_jobs')->count();
            $pending = DB::table('jobs')->count();
            $status = $failed > 10 ? 'warning' : 'ok';
            return ['status' => $status, 'message' => "{$pending} pending, {$failed} failed"];
        } catch (\Throwable) {
            return ['status' => 'ok', 'message' => 'Queue not configured'];
        }
    }

    private function logSize(): array
    {
        $path = storage_path('logs/laravel.log');
        if (!file_exists($path)) return ['status' => 'ok', 'message' => 'No log file'];
        $size   = filesize($path);
        $status = $size > 50 * 1024 * 1024 ? 'warning' : 'ok';
        return ['status' => $status, 'message' => $this->formatBytes($size)];
    }

    private function getRecentErrors(): array
    {
        $path = storage_path('logs/laravel.log');
        if (!file_exists($path)) return [];

        $lines  = [];
        $handle = fopen($path, 'r');
        if (!$handle) return [];

        // Read last 200 lines
        $buffer = [];
        while (!feof($handle)) {
            $buffer[] = fgets($handle);
            if (count($buffer) > 200) array_shift($buffer);
        }
        fclose($handle);

        foreach (array_reverse($buffer) as $line) {
            if (str_contains($line, '.ERROR') || str_contains($line, '.CRITICAL')) {
                $lines[] = trim($line);
                if (count($lines) >= 10) break;
            }
        }

        return $lines;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 2) . ' MB';
        return round($bytes / 1024, 2) . ' KB';
    }
}
