<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Collection;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Get all users.
     */
    public function all(): Collection
    {
        return User::with(['student.group', 'faceData'])->get();
    }

    /**
     * Find user by ID.
     */
    public function find(int $id): ?User
    {
        return User::with(['student.group', 'faceData'])->find($id);
    }

    /**
     * Find user by Email.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Create a user.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Update user details.
     */
    public function update(int $id, array $data): bool
    {
        $user = User::find($id);
        if ($user) {
            return $user->update($data);
        }
        return false;
    }

    /**
     * Delete user by ID.
     */
    public function delete(int $id): bool
    {
        $user = User::find($id);
        if ($user) {
            return $user->delete();
        }
        return false;
    }

    /**
     * Get users with 'teacher' role.
     */
    public function getTeachers(): Collection
    {
        return User::where('role', 'teacher')->get();
    }

    /**
     * Get users with 'student' role.
     */
    public function getStudents(): Collection
    {
        return User::where('role', 'student')->with('student.group')->get();
    }
}
