<?php

namespace App\Services;

use App\Repositories\Interfaces\AttendanceRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Carbon\Carbon;

class ReportService
{
    protected AttendanceRepositoryInterface $attendanceRepository;
    protected UserRepositoryInterface $userRepository;

    public function __construct(
        AttendanceRepositoryInterface $attendanceRepository,
        UserRepositoryInterface $userRepository
    ) {
        $this->attendanceRepository = $attendanceRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get attendance report statistics and listings for a date range.
     */
    public function getReportData(string $startDate, string $endDate): array
    {
        $records = $this->attendanceRepository->getAttendanceRange($startDate, $endDate);
        
        $totalPresent = $records->whereIn('status', ['present', 'late'])->count();
        $totalLate = $records->where('status', 'late')->count();
        
        // Group by user to calculate individual rates
        $grouped = $records->groupBy('user_id');
        $individualStats = [];

        foreach ($grouped as $userId => $userRecords) {
            $user = $userRecords->first()->user;
            if (!$user) {
                $user = $this->userRepository->find($userId);
            }

            if (!$user) continue;

            $presentCount = $userRecords->whereIn('status', ['present', 'late'])->count();
            $lateCount = $userRecords->where('status', 'late')->count();
            $totalDays = Carbon::parse($startDate)->diffInDaysFiltered(function (Carbon $date) {
                return !$date->isWeekend(); // filter out weekends
            }, Carbon::parse($endDate)) + 1;

            // Cap total days to count of actual schedule if applicable
            $attendanceRate = $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 1) : 0;

            $individualStats[] = [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'group_name' => $user->student && $user->student->group ? $user->student->group->name : 'N/A',
                'student_number' => $user->student ? $user->student->student_number : 'N/A',
                'present_days' => $presentCount,
                'late_days' => $lateCount,
                'attendance_rate' => $attendanceRate
            ];
        }

        return [
            'summary' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_records' => $records->count(),
                'total_present' => $totalPresent,
                'total_late' => $totalLate,
            ],
            'records' => $records->map(function ($record) {
                return [
                    'id' => $record->id,
                    'user_name' => $record->user->name ?? 'N/A',
                    'role' => $record->user->role ?? 'N/A',
                    'group_name' => $record->user->student->group->name ?? 'N/A',
                    'student_number' => $record->user->student->student_number ?? 'N/A',
                    'date' => $record->date,
                    'check_in' => $record->check_in ?? '--:--:--',
                    'check_out' => $record->check_out ?? '--:--:--',
                    'status' => $record->status
                ];
            })->toArray(),
            'individual_stats' => $individualStats
        ];
    }

    /**
     * Export attendance data array to clean CSV content.
     */
    public function exportToCsv(array $records): string
    {
        $output = fopen('php://temp', 'r+');
        
        // Write CSV UTF-8 BOM to prevent MS Excel encoding issues
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // Column headers
        fputcsv($output, [
            'ID',
            'Ism (F.I.SH.)',
            'Rol',
            'Guruh',
            'Student ID/Number',
            'Sana',
            'Kirish vaqti',
            'Chiqish vaqti',
            'Holat'
        ]);

        foreach ($records as $record) {
            fputcsv($output, [
                $record['id'],
                $record['user_name'],
                ucfirst($record['role']),
                $record['group_name'],
                $record['student_number'],
                $record['date'],
                $record['check_in'],
                $record['check_out'],
                strtoupper($record['status'])
            ]);
        }

        rewind($output);
        $csvContent = stream_get_contents($output);
        fclose($output);

        return $csvContent;
    }
}
