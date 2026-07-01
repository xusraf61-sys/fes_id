<?php

namespace App\Repositories\Eloquent;

use App\Models\ActivityLog;
use App\Repositories\Interfaces\ActivityLogRepositoryInterface;
use Illuminate\Support\Collection;

class ActivityLogRepository implements ActivityLogRepositoryInterface
{
    /**
     * Log user activity.
     */
    public function log(?int $userId, string $action, ?string $ipAddress, ?string $userAgent, ?array $payload): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'payload' => $payload,
        ]);
    }

    /**
     * Get recent activity logs.
     */
    public function getRecentLogs(int $limit = 50): Collection
    {
        return ActivityLog::with('user')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get activity logs for a specific user.
     */
    public function getUserLogs(int $userId, int $limit = 50): Collection
    {
        return ActivityLog::where('user_id', $userId)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }
}
