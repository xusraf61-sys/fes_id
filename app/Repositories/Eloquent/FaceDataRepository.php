<?php

namespace App\Repositories\Eloquent;

use App\Models\FaceData;
use App\Repositories\Interfaces\FaceDataRepositoryInterface;
use Illuminate\Support\Collection;

class FaceDataRepository implements FaceDataRepositoryInterface
{
    /**
     * Find face data by User ID.
     */
    public function findByUserId(int $userId): ?FaceData
    {
        return FaceData::where('user_id', $userId)->first();
    }

    /**
     * Create or update face data profile.
     */
    public function createOrUpdate(int $userId, array $encoding, array $images): FaceData
    {
        return FaceData::updateOrCreate(
            ['user_id' => $userId],
            ['encoding' => $encoding, 'images' => $images]
        );
    }

    /**
     * Get all face data records.
     */
    public function all(): Collection
    {
        return FaceData::all();
    }

    /**
     * Delete face data by User ID.
     */
    public function deleteByUserId(int $userId): bool
    {
        return FaceData::where('user_id', $userId)->delete() > 0;
    }
}
