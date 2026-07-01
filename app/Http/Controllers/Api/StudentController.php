<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\StudentRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected StudentRepositoryInterface $studentRepository;

    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }

    /**
     * Display a listing of students.
     */
    public function index(): JsonResponse
    {
        $students = $this->studentRepository->all();
        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

    /**
     * Store a newly created student.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id|unique:students,user_id',
            'group_id' => 'nullable|exists:groups,id',
            'student_number' => 'required|string|unique:students,student_number',
        ]);

        $student = $this->studentRepository->create($request->only(['user_id', 'group_id', 'student_number']));

        return response()->json([
            'success' => true,
            'message' => 'Talaba profili yaratildi.',
            'data' => $student
        ], 201);
    }

    /**
     * Display details of a specific student.
     */
    public function show(int $id): JsonResponse
    {
        $student = $this->studentRepository->find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Talaba profili topilmadi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $student
        ]);
    }

    /**
     * Update details of a student.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $student = $this->studentRepository->find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Talaba profili topilmadi.'
            ], 404);
        }

        $request->validate([
            'group_id' => 'nullable|exists:groups,id',
            'student_number' => 'sometimes|required|string|unique:students,student_number,' . $id,
        ]);

        $this->studentRepository->update($id, $request->only(['group_id', 'student_number']));

        return response()->json([
            'success' => true,
            'message' => 'Talaba profili yangilandi.',
            'data' => $this->studentRepository->find($id)
        ]);
    }

    /**
     * Delete student profile.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->studentRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Talaba profili topilmadi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Talaba profili muvaffaqiyatli o\'chirildi.'
        ]);
    }
}
