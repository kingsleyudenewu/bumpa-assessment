<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AchievementService;
use Illuminate\Http\JsonResponse;

class AchievementController extends Controller
{
    public function __construct(
        protected AchievementService $achievementService
    ) {}

    /**
     * Get user's achievement data.
     */
    public function index(User $user): JsonResponse
    {
        $data = $this->achievementService->getUserAchievementData($user);

        return response()->json($data);
    }

    /**
     * Get detailed progress information.
     */
    public function progress(User $user): JsonResponse
    {
        $data = $this->achievementService->getDetailedProgress($user);

        return response()->json($data);
    }
}
