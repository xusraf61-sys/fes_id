<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Interfaces\StudentRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected UserRepositoryInterface $userRepository;
    protected StudentRepositoryInterface $studentRepository;

    public function __construct(
        UserRepositoryInterface $userRepository,
        StudentRepositoryInterface $studentRepository
    ) {
        $this->userRepository = $userRepository;
        $this->studentRepository = $studentRepository;
    }

    /**
     * Display a listing of users.
     */
    public function index(): JsonResponse
    {
        $users = $this->userRepository->all();
        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Store a newly created user (and student details if role is student).
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|string|in:admin,teacher,student',
            'photo' => 'nullable|string',
            // Student specific details
            'group_id' => 'required_if:role,student|nullable|exists:groups,id',
            'student_number' => 'required_if:role,student|nullable|string|unique:students,student_number',
        ]);

        $userData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'role' => $request->input('role'),
            'photo' => $request->input('photo'),
        ];

        $user = $this->userRepository->create($userData);

        if ($user->role === 'student') {
            $this->studentRepository->create([
                'user_id' => $user->id,
                'group_id' => $request->input('group_id'),
                'student_number' => $request->input('student_number'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Foydalanuvchi muvaffaqiyatli yaratildi.',
            'data' => $this->userRepository->find($user->id)
        ], 201);
    }

    /**
     * Display details of a specific user.
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Foydalanuvchi topilmadi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ]);
    }

    /**
     * Update details of a user.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $user = $this->userRepository->find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Foydalanuvchi topilmadi.'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'sometimes|required|string|in:admin,teacher,student',
            'photo' => 'nullable|string',
            // Student specific details
            'group_id' => 'sometimes|required_if:role,student|nullable|exists:groups,id',
            'student_number' => 'sometimes|required_if:role,student|nullable|string|unique:students,student_number,' . ($user->student->id ?? 0),
        ]);

        $userData = $request->only(['name', 'email', 'role', 'photo']);
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->input('password'));
        }

        $this->userRepository->update($id, $userData);

        if ($user->role === 'student' || $request->input('role') === 'student') {
            $student = $this->studentRepository->findByUserId($id);
            $studentData = [
                'group_id' => $request->input('group_id', $student->group_id ?? null),
                'student_number' => $request->input('student_number', $student->student_number ?? null),
            ];

            if ($student) {
                $this->studentRepository->update($student->id, $studentData);
            } else {
                $studentData['user_id'] = $id;
                $this->studentRepository->create($studentData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Foydalanuvchi muvaffaqiyatli yangilandi.',
            'data' => $this->userRepository->find($id)
        ]);
    }

    /**
     * Delete user by ID.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->userRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Foydalanuvchi topilmadi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Foydalanuvchi muvaffaqiyatli o\'chirildi.'
        ]);
    }
}
