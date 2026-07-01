<?php

namespace App\Repositories\Eloquent;

use App\Models\Attendance;
use App\Repositories\Interfaces\AttendanceRepositoryInterface;
use Illuminate\Support\Collection;

class AttendanceRepository implements AttendanceRepositoryInterface
{
    /**
     * Get all attendance records.
     */
    public function all(): Collection
    {
        return Attendance::with('user')->orderBy('date', 'desc')->orderBy('check_in', 'desc')->get();
    }

    /**
     * Find attendance record by ID.
     */
    public function find(int $id): ?Attendance
    {
        return Attendance::with('user')->find($id);
    }

    /**
     * Find attendance record for user on specific date.
     */
    public function findByUserAndDate(int $userId, string $date): ?Attendance
    {
        return Attendance::where('user_id', $userId)->where('date', $date)->first();
    }

    /**
     * Get daily attendance records for a specific date.
     */
    public function getDailyAttendance(string $date): Collection
    {
        return Attendance::with('user.student.group')
            ->where('date', $date)
            ->get();
    }

    /**
     * Get attendance records for a date range.
     */
    public function getAttendanceRange(string $startDate, string $endDate): Collection
    {
        return Attendance::with('user.student.group')
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date', 'asc')
            ->get();
    }

    /**
     * Get attendance records for a specific student/user.
     */
    public function getStudentAttendanceHistory(int $userId): Collection
    {
        return Attendance::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->get();
    }

    /**
     * Create attendance record.
     */
    public function create(array $data): Attendance
    {
        return Attendance::create($data);
    }

    /**
     * Update attendance record.
     */
    public function update(int $id, array $data): bool
    {
        $attendance = Attendance::find($id);
        if ($attendance) {
            return $attendance->update($data);
        }
        return false;
    }
}
