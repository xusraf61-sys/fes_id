<?php

namespace App\Repositories\Interfaces;

use App\Models\Attendance;
use Illuminate\Support\Collection;

interface AttendanceRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Attendance;
    public function findByUserAndDate(int $userId, string $date): ?Attendance;
    public function getDailyAttendance(string $date): Collection;
    public function getAttendanceRange(string $startDate, string $endDate): Collection;
    public function getStudentAttendanceHistory(int $userId): Collection;
    public function create(array $data): Attendance;
    public function update(int $id, array $data): bool;
}
