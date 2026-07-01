<?php

namespace App\Services;

use App\Repositories\Interfaces\AttendanceRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\StudentRepositoryInterface;
use Carbon\Carbon;

class AttendanceService
{
    protected AttendanceRepositoryInterface $attendanceRepository;
    protected UserRepositoryInterface $userRepository;
    protected StudentRepositoryInterface $studentRepository;
    protected NotificationService $notificationService;

    // Define school/office schedule configuration
    protected string $workStartTime = '09:00:00';
    protected string $lateGraceTime = '09:15:00';

    public function __construct(
        AttendanceRepositoryInterface $attendanceRepository,
        UserRepositoryInterface $userRepository,
        StudentRepositoryInterface $studentRepository,
        NotificationService $notificationService
    ) {
        $this->attendanceRepository = $attendanceRepository;
        $this->userRepository = $userRepository;
        $this->studentRepository = $studentRepository;
        $this->notificationService = $notificationService;
    }

    /**
     * Log check-in or check-out for a user depending on the current time and state.
     */
    public function logAttendance(int $userId): array
    {
        $today = Carbon::today()->toDateString();
        $now = Carbon::now();
        $currentTime = $now->toTimeString();

        // Retrieve existing record for today
        $attendance = $this->attendanceRepository->findByUserAndDate($userId, $today);

        if (!$attendance) {
            // Determine present vs late status
            $status = ($currentTime > $this->lateGraceTime) ? 'late' : 'present';

            $newRecord = $this->attendanceRepository->create([
                'user_id' => $userId,
                'date' => $today,
                'check_in' => $currentTime,
                'check_out' => null,
                'status' => $status,
            ]);

            $user = $newRecord->user ?: $this->userRepository->find($userId);

            // Send notification
            $this->notificationService->sendCheckInNotification($user, $currentTime, $status);

            return [
                'success' => true,
                'action' => 'check_in',
                'status' => $status,
                'time' => $currentTime,
                'user' => [
                    'name' => $user->name,
                    'role' => $user->role
                ]
            ];
        }

        // If user has already checked in but not checked out, log check-out
        if ($attendance->check_in && !$attendance->check_out) {
            $this->attendanceRepository->update($attendance->id, [
                'check_out' => $currentTime
            ]);

            $user = $attendance->user ?: $this->userRepository->find($userId);

            // Send notification
            $this->notificationService->sendCheckOutNotification($user, $currentTime);

            return [
                'success' => true,
                'action' => 'check_out',
                'status' => $attendance->status,
                'time' => $currentTime,
                'user' => [
                    'name' => $user->name,
                    'role' => $user->role
                ]
            ];
        }

        // If user already completed attendance today
        $user = $attendance->user ?: $this->userRepository->find($userId);
        return [
            'success' => false,
            'action' => 'none',
            'message' => 'Bugun uchun davomat yakunlangan.',
            'time' => $currentTime,
            'user' => [
                'name' => $user->name,
                'role' => $user->role
            ]
        ];
    }

    /**
     * Compute statistical details for the dashboard screens.
     */
    public function getDashboardStats(): array
    {
        $today = Carbon::today()->toDateString();
        
        $totalUsers = $this->userRepository->all()->count();
        $totalStudents = $this->studentRepository->all()->count();
        
        $todayAttendance = $this->attendanceRepository->getDailyAttendance($today);
        
        $presentToday = $todayAttendance->whereIn('status', ['present', 'late'])->count();
        $lateToday = $todayAttendance->where('status', 'late')->count();
        
        // Calculate absent today (students that have not checked in)
        $checkedInUserIds = $todayAttendance->pluck('user_id')->toArray();
        $studentUsers = $this->userRepository->getStudents();
        
        $absentToday = 0;
        foreach ($studentUsers as $studentUser) {
            if (!in_array($studentUser->id, $checkedInUserIds)) {
                $absentToday++;
            }
        }

        // Generate simple charts dataset for monthly attendance (last 7 days as dynamic example)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $records = $this->attendanceRepository->getDailyAttendance($date);
            $chartData[] = [
                'day' => Carbon::today()->subDays($i)->format('d-M'),
                'present' => $records->whereIn('status', ['present', 'late'])->count(),
                'late' => $records->where('status', 'late')->count(),
                'absent' => max(0, $totalStudents - $records->count())
            ];
        }

        return [
            'total_users' => $totalUsers,
            'total_students' => $totalStudents,
            'present_today' => $presentToday,
            'late_today' => $lateToday,
            'absent_today' => $absentToday,
            'chart_data' => $chartData
        ];
    }
}
