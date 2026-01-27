<?php

namespace App\Http\Controllers;

use App\Services\AchievementService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AchievementPageController extends Controller
{
    public function __construct(
        protected AchievementService $achievementService
    ) {}

    public function index(Request $request): Response
    {
        $user = $request->user();
        $achievementData = $this->achievementService->getDetailedProgress($user);

        return Inertia::render('achievements', [
            'achievementData' => $achievementData,
        ]);
    }
}
