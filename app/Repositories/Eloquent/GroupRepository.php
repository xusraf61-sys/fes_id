<?php

namespace App\Repositories\Eloquent;

use App\Models\Group;
use App\Repositories\Interfaces\GroupRepositoryInterface;
use Illuminate\Support\Collection;

class GroupRepository implements GroupRepositoryInterface
{
    /**
     * Get all groups.
     */
    public function all(): Collection
    {
        return Group::withCount('students')->get();
    }

    /**
     * Find group by ID.
     */
    public function find(int $id): ?Group
    {
        return Group::with('students.user')->find($id);
    }

    /**
     * Create group.
     */
    public function create(array $data): Group
    {
        return Group::create($data);
    }

    /**
     * Update group details.
     */
    public function update(int $id, array $data): bool
    {
        $group = Group::find($id);
        if ($group) {
            return $group->update($data);
        }
        return false;
    }

    /**
     * Delete group.
     */
    public function delete(int $id): bool
    {
        $group = Group::find($id);
        if ($group) {
            return $group->delete();
        }
        return false;
    }
}
