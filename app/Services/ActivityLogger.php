<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log(
        string $action,
        string $description,
        ?Model $subject = null,
        array  $properties = [],
        ?int   $userId = null
    ): ActivityLog {
        $userId ??= auth()->id();

        return ActivityLog::create([
            'user_id'      => $userId,
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'description'  => $description,
            'properties'   => empty($properties) ? null : $properties,
            'ip_address'   => Request::ip(),
            'user_agent'   => substr(Request::userAgent() ?? '', 0, 500),
            'created_at'   => now(),
        ]);
    }

    // Convenience wrappers
    public static function auth(string $action, string $description, array $props = []): ActivityLog
    {
        return self::log("auth.{$action}", $description, null, $props);
    }

    public static function admin(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("admin.{$action}", $description, $subject, $props);
    }

    public static function user(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("user.{$action}", $description, $subject, $props);
    }

    public static function store(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("store.{$action}", $description, $subject, $props);
    }

    public static function product(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("product.{$action}", $description, $subject, $props);
    }

    public static function subscription(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("subscription.{$action}", $description, $subject, $props);
    }

    public static function verification(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("verification.{$action}", $description, $subject, $props);
    }

    public static function order(string $action, string $description, ?Model $subject = null, array $props = []): ActivityLog
    {
        return self::log("order.{$action}", $description, $subject, $props);
    }
}
