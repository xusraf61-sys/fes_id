<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Illuminate\Support\Collection;

class SettingRepository implements SettingRepositoryInterface
{
    /**
     * Get value of a setting by key.
     */
    public function getVal(string $key, $default = null): ?string
    {
        $setting = Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set value of a setting by key.
     */
    public function setVal(string $key, ?string $value): bool
    {
        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            return $setting->update(['value' => $value]);
        }
        return false;
    }

    /**
     * Get all settings grouped by group name.
     */
    public function allByGroup(): Collection
    {
        return Setting::all()->groupBy('group');
    }

    /**
     * Get all settings.
     */
    public function all(): Collection
    {
        return Setting::all();
    }

    /**
     * Update dynamic settings properties by key.
     */
    public function updateByKey(string $key, array $data): bool
    {
        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            return $setting->update($data);
        }
        return false;
    }
}
