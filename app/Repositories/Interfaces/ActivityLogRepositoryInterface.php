<?php

namespace App\Repositories\Interfaces;

use App\Models\ActivityLog;
use Illuminate\Support\Collection;

interface ActivityLogRepositoryInterface
{
    public function log(?int $userId, string $action, ?string $ipAddress, ?string $userAgent, ?array $payload): ActivityLog;
    public function getRecentLogs(int $limit = 50): Collection;
    public function getUserLogs(int $userId, int $limit = 50): Collection;
}
