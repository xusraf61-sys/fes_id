<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\FaceDataRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\AttendanceService;
use App\Services\FaceRecognitionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FaceController extends Controller
{
    protected FaceRecognitionService $faceRecognitionService;
    protected FaceDataRepositoryInterface $faceDataRepository;
    protected UserRepositoryInterface $userRepository;
    protected AttendanceService $attendanceService;

    public function __construct(
        FaceRecognitionService $faceRecognitionService,
        FaceDataRepositoryInterface $faceDataRepository,
        UserRepositoryInterface $userRepository,
        AttendanceService $attendanceService
    ) {
        $this->faceRecognitionService = $faceRecognitionService;
        $this->faceDataRepository = $faceDataRepository;
        $this->userRepository = $userRepository;
        $this->attendanceService = $attendanceService;
    }

    /**
     * Register a user's face with 20 base64 images.
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'images' => 'required|array|min:20',
        ]);

        $userId = $request->input('user_id');
        $base64Images = $request->input('images');

        // 1. Generate encoding from AI Service
        $encoding = $this->faceRecognitionService->generateEncoding($base64Images, (int) $userId);

        if (!$encoding) {
            return response()->json([
                'success' => false,
                'message' => 'Yuz kodlanishini aniqlab bo\'lmadi. Rasm sifatini tekshiring.'
            ], 422);
        }

        // 2. Save images to local filesystem under public/faces/{user_id}/
        $folderPath = public_path("faces/{$userId}");
        if (!File::exists($folderPath)) {
            File::makeDirectory($folderPath, 0755, true, true);
        } else {
            File::cleanDirectory($folderPath);
        }

        $savedPaths = [];
        foreach ($base64Images as $index => $base64Image) {
            $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);
            $decodedData = base64_decode($imageData);
            
            if ($decodedData === false) {
                continue;
            }

            $fileName = "face_" . ($index + 1) . ".jpg";
            $filePath = $folderPath . '/' . $fileName;
            File::put($filePath, $decodedData);
            $savedPaths[] = "/faces/{$userId}/" . $fileName;
        }

        // 3. Save to database face_data record
        $this->faceDataRepository->createOrUpdate($userId, $encoding, $savedPaths);

        // 4. Update user photo if none exists, using the first captured face
        $user = $this->userRepository->find($userId);
        if ($user && empty($user->photo) && !empty($savedPaths)) {
            $this->userRepository->update($userId, ['photo' => $savedPaths[0]]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Yuz ma\'lumotlari muvaffaqiyatli saqlandi.',
            'images_saved' => count($savedPaths)
        ]);
    }

    /**
     * Perform real-time face verification and log attendance.
     */
    public function verifyAndCheckIn(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|string', // single base64 camera frame
        ]);

        $base64Image = $request->input('image');

        // 1. Call AI service to verify liveness and extract encoding
        $analysisResult = $this->faceRecognitionService->analyzeFrame($base64Image);

        if (!$analysisResult || $analysisResult['success'] === false) {
            return response()->json([
                'success' => false,
                'message' => 'Yuzni tahlil qilib bo\'lmadi.'
            ], 422);
        }

        // 2. Enforce Anti-spoofing and Liveness checks
        if ($analysisResult['liveness'] === false) {
            return response()->json([
                'success' => false,
                'message' => 'Anti-spoofing xavfi aniqlandi. Jonli yuz talab qilinadi!'
            ], 422);
        }

        if ($analysisResult['eyes_open'] === false) {
            return response()->json([
                'success' => false,
                'message' => 'Ko\'zlar yopiq! Iltimos ko\'zlaringizni oching.'
            ], 422);
        }

        // 3. Match face encoding with database records using Euclidean distance
        $matchedUserId = $this->faceRecognitionService->matchFace($analysisResult['encoding']);

        if (!$matchedUserId) {
            return response()->json([
                'success' => false,
                'message' => 'Yuz tizimda topilmadi. Avval ro\'yxatdan o\'ting.'
            ], 404);
        }

        // 4. Log check-in or check-out attendance
        $attendanceResult = $this->attendanceService->logAttendance($matchedUserId);

        return response()->json($attendanceResult);
    }
}
