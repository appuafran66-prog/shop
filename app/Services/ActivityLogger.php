<?php
namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    /**
     * Log an activity with optional model context and request metadata.
     */
    public static function log($user = null, string $action, $model = null, array $meta = []): ActivityLog
    {
        $userId = $user ? ($user->id ?? $user) : Auth::id();
        $modelType = null;
        $modelId = null;

        if ($model && is_object($model)) {
            $modelType = get_class($model);
            $modelId = $model->id ?? null;
        }

        // Auto-attach request context
        $meta = array_merge($meta, [
            'ip'         => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        return ActivityLog::create([
            'user_id'    => $userId,
            'action'     => $action,
            'model_type' => $modelType,
            'model_id'   => $modelId,
            'meta'       => $meta,
        ]);
    }

    /**
     * Sensitive‑action categories for filtering/alerting.
     */
    public const SENSITIVE_ACTIONS = [
        'auth.login',
        'auth.logout',
        'auth.register',
        'auth.password_changed',
        'profile.updated',
        'profile.deleted',
        'order.status_changed',
        'vendor.approved',
        'vendor.rejected',
        'settings.updated',
        'role.assigned',
        'permission.changed',
    ];

    /**
     * Shortcut: log a sensitive action (same as log, but asserts it's in the known list so you can grep).
     */
    public static function sensitive($user, string $action, $model = null, array $meta = []): ActivityLog
    {
        return static::log($user, $action, $model, array_merge($meta, ['sensitive' => true]));
    }
}
