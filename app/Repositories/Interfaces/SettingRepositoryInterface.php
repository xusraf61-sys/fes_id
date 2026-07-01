<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface SettingRepositoryInterface
{
    public function getVal(string $key, $default = null): ?string;
    public function setVal(string $key, ?string $value): bool;
    public function allByGroup(): Collection;
    public function all(): Collection;
    public function updateByKey(string $key, array $data): bool;
}
