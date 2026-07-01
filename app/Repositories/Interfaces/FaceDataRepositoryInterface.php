<?php

namespace App\Repositories\Interfaces;

use App\Models\FaceData;
use Illuminate\Support\Collection;

interface FaceDataRepositoryInterface
{
    public function findByUserId(int $userId): ?FaceData;
    public function createOrUpdate(int $userId, array $encoding, array $images): FaceData;
    public function all(): Collection;
    public function deleteByUserId(int $userId): bool;
}
