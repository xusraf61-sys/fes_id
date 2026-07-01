<?php

namespace App\Repositories\Interfaces;

use App\Models\Group;
use Illuminate\Support\Collection;

interface GroupRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Group;
    public function create(array $data): Group;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
