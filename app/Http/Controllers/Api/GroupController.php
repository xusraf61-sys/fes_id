<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\GroupRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    protected GroupRepositoryInterface $groupRepository;

    public function __construct(GroupRepositoryInterface $groupRepository)
    {
        $this->groupRepository = $groupRepository;
    }

    /**
     * Display a listing of groups.
     */
    public function index(): JsonResponse
    {
        $groups = $this->groupRepository->all();
        return response()->json([
            'success' => true,
            'data' => $groups
        ]);
    }

    /**
     * Store a newly created group.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:groups,name',
            'description' => 'nullable|string',
        ]);

        $group = $this->groupRepository->create($request->only(['name', 'description']));

        return response()->json([
            'success' => true,
            'message' => 'Guruh muvaffaqiyatli yaratildi.',
            'data' => $group
        ], 201);
    }

    /**
     * Display details of a specific group.
     */
    public function show(int $id): JsonResponse
    {
        $group = $this->groupRepository->find($id);

        if (!$group) {
            return response()->json([
                'success' => false,
                'message' => 'Guruh topilmadi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $group
        ]);
    }

    /**
     * Update details of a group.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $group = $this->groupRepository->find($id);

        if (!$group) {
            return response()->json([
                'success' => false,
                'message' => 'Guruh topilmadi.'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:groups,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $this->groupRepository->update($id, $request->only(['name', 'description']));

        return response()->json([
            'success' => true,
            'message' => 'Guruh muvaffaqiyatli yangilandi.',
            'data' => $this->groupRepository->find($id)
        ]);
    }

    /**
     * Delete a group.
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->groupRepository->delete($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Guruh topilmadi.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Guruh muvaffaqiyatli o\'chirildi.'
        ]);
    }
}
