<?php

namespace App\Shared\Helpers;

use App\Models\AuditLog;

class ActivityLogger
{
    /**
     * Log a user activity.
     */
    public static function log(string $event, string $description): void
    {
        if (auth()->check()) {
            AuditLog::create([
                'user_id' => auth()->id(),
                'event' => $event,
                'description' => $description,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
    }
}
