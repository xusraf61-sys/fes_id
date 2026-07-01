<?php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Repositories\Interfaces\StudentRepositoryInterface;
use Illuminate\Support\Collection;

class StudentRepository implements StudentRepositoryInterface
{
    /**
     * Get all students.
     */
    public function all(): Collection
    {
        return Student::with(['user', 'group'])->get();
    }

    /**
     * Find student by ID.
     */
    public function find(int $id): ?Student
    {
        return Student::with(['user', 'group'])->find($id);
    }

    /**
     * Find student by User ID.
     */
    public function findByUserId(int $userId): ?Student
    {
        return Student::with(['user', 'group'])->where('user_id', $userId)->first();
    }

    /**
     * Find student by Student Number.
     */
    public function findByStudentNumber(string $studentNumber): ?Student
    {
        return Student::with(['user', 'group'])->where('student_number', $studentNumber)->first();
    }

    /**
     * Create a student profile.
     */
    public function create(array $data): Student
    {
        return Student::create($data);
    }

    /**
     * Update student profile.
     */
    public function update(int $id, array $data): bool
    {
        $student = Student::find($id);
        if ($student) {
            return $student->update($data);
        }
        return false;
    }

    /**
     * Delete student profile.
     */
    public function delete(int $id): bool
    {
        $student = Student::find($id);
        if ($student) {
            return $student->delete();
        }
        return false;
    }
}
