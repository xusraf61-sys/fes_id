<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    protected SettingRepositoryInterface $settingRepository;

    public function __construct(SettingRepositoryInterface $settingRepository)
    {
        $this->settingRepository = $settingRepository;
    }

    /**
     * Get all settings.
     */
    public function index(): JsonResponse
    {
        $settings = $this->settingRepository->all();
        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Update settings in batch.
     */
    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'settings' => 'required|array'
        ]);

        $settingsToUpdate = $request->input('settings');
        $updatedCount = 0;

        foreach ($settingsToUpdate as $key => $value) {
            // Force string conversion for values to store cleanly
            $stringValue = is_null($value) ? null : (string) $value;
            $success = $this->settingRepository->setVal($key, $stringValue);
            if ($success) {
                $updatedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "{$updatedCount} ta sozlama muvaffaqiyatli yangilandi.",
            'data' => $this->settingRepository->all()
        ]);
    }
}
