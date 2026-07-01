<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\AttendanceRepositoryInterface;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected AttendanceRepositoryInterface $attendanceRepository;
    protected AttendanceService $attendanceService;

    public function __construct(
        AttendanceRepositoryInterface $attendanceRepository,
        AttendanceService $attendanceService
    ) {
        $this->attendanceRepository = $attendanceRepository;
        $this->attendanceService = $attendanceService;
    }

    /**
     * Display a listing of attendance records, optional filtering by date/group.
     */
    public function index(Request $request): JsonResponse
    {
        $date = $request->query('date', Carbon::today()->toDateString());
        $groupId = $request->query('group_id');

        $records = $this->attendanceRepository->getDailyAttendance($date);

        if ($groupId) {
            $records = $records->filter(function ($record) use ($groupId) {
                return $record->user->student && $record->user->student->group_id == $groupId;
            });
        }

        $formatted = $records->map(function ($record) {
            return [
                'id' => $record->id,
                'user_name' => $record->user->name ?? 'N/A',
                'role' => $record->user->role ?? 'N/A',
                'group_name' => $record->user->student->group->name ?? 'N/A',
                'student_number' => $record->user->student->student_number ?? 'N/A',
                'date' => $record->date,
                'check_in' => $record->check_in,
                'check_out' => $record->check_out,
                'status' => $record->status
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data' => $formatted
        ]);
    }

    /**
     * Display attendance history of the authenticated student.
     */
    public function studentHistory(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Foydalanuvchi topilmadi.'
            ], 404);
        }

        $records = $this->attendanceRepository->getStudentAttendanceHistory($user->id);

        return response()->json([
            'success' => true,
            'data' => $records
        ]);
    }

    /**
     * Retrieve statistics for dashboard cards and charts.
     */
    public function dashboardStats(): JsonResponse
    {
        $stats = $this->attendanceService->getDashboardStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
