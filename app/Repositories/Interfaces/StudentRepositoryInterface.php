<?php

namespace App\Repositories\Interfaces;

use App\Models\Student;
use Illuminate\Support\Collection;

interface StudentRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Student;
    public function findByUserId(int $userId): ?Student;
    public function findByStudentNumber(string $studentNumber): ?Student;
    public function create(array $data): Student;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
