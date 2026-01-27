<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Badge;
use App\Models\User;

class AchievementService
{
    /**
     * Get the user's achievement progress data for the API endpoint.
     */
    public function getUserAchievementData(User $user): array
    {
        $user->load(['achievements', 'badges']);

        $unlockedAchievements = $user->achievements
            ->sortBy('purchase_threshold')
            ->pluck('name')
            ->toArray();

        $nextAvailableAchievements = $this->getNextAvailableAchievements($user);
        $currentBadge = $this->getCurrentBadge($user);
        $nextBadge = $this->getNextBadge($user);
        $remainingToUnlockNextBadge = $this->getRemainingToUnlockNextBadge($user, $nextBadge);

        return [
            'unlocked_achievements' => $unlockedAchievements,
            'next_available_achievements' => $nextAvailableAchievements,
            'current_badge' => $currentBadge?->name ?? 'Beginner',
            'next_badge' => $nextBadge?->name,
            'remaining_to_unlock_next_badge' => $remainingToUnlockNextBadge,
        ];
    }

    /**
     * Get achievements that the user can unlock next.
     */
    protected function getNextAvailableAchievements(User $user): array
    {
        $unlockedIds = $user->achievements->pluck('id')->toArray();
        $purchaseCount = $user->purchases()->count();

        return Achievement::whereNotIn('id', $unlockedIds)
            ->orderBy('purchase_threshold')
            ->take(3)
            ->get()
            ->map(fn (Achievement $achievement) => $achievement->name)
            ->toArray();
    }

    /**
     * Get the user's current (highest) badge.
     */
    protected function getCurrentBadge(User $user): ?Badge
    {
        return $user->badges
            ->sortByDesc('achievements_required')
            ->first();
    }

    /**
     * Get the next badge the user can unlock.
     */
    protected function getNextBadge(User $user): ?Badge
    {
        $currentBadge = $this->getCurrentBadge($user);
        $currentRequirement = $currentBadge?->achievements_required ?? 0;

        return Badge::where('achievements_required', '>', $currentRequirement)
            ->orderBy('achievements_required')
            ->first();
    }

    /**
     * Calculate how many more achievements needed to unlock the next badge.
     */
    protected function getRemainingToUnlockNextBadge(User $user, ?Badge $nextBadge): int
    {
        if (!$nextBadge) {
            return 0;
        }

        $currentAchievementCount = $user->achievements->count();
        $remaining = $nextBadge->achievements_required - $currentAchievementCount;

        return max(0, $remaining);
    }

    /**
     * Get detailed progress information for the frontend.
     */
    public function getDetailedProgress(User $user): array
    {
        $user->load(['achievements', 'badges', 'purchases']);

        $allAchievements = Achievement::orderBy('purchase_threshold')->get();
        $allBadges = Badge::orderBy('achievements_required')->get();
        $purchaseCount = $user->purchases()->count();
        $unlockedAchievementIds = $user->achievements->pluck('id')->toArray();
        $unlockedBadgeIds = $user->badges->pluck('id')->toArray();

        $achievementsWithStatus = $allAchievements->map(function ($achievement) use ($unlockedAchievementIds, $purchaseCount) {
            $isUnlocked = in_array($achievement->id, $unlockedAchievementIds);
            return [
                'id' => $achievement->id,
                'name' => $achievement->name,
                'description' => $achievement->description,
                'purchase_threshold' => $achievement->purchase_threshold,
                'is_unlocked' => $isUnlocked,
                'progress' => $isUnlocked ? 100 : min(100, ($purchaseCount / $achievement->purchase_threshold) * 100),
            ];
        });

        $badgesWithStatus = $allBadges->map(function ($badge) use ($unlockedBadgeIds, $user) {
            $isUnlocked = in_array($badge->id, $unlockedBadgeIds);
            $achievementCount = $user->achievements->count();
            $progress = 100;
            if (!$isUnlocked && $badge->achievements_required > 0) {
                $progress = min(100, ($achievementCount / $badge->achievements_required) * 100);
            }
            return [
                'id' => $badge->id,
                'name' => $badge->name,
                'description' => $badge->description,
                'achievements_required' => $badge->achievements_required,
                'is_unlocked' => $isUnlocked,
                'progress' => $progress,
            ];
        });

        return [
            'achievements' => $achievementsWithStatus,
            'badges' => $badgesWithStatus,
            'stats' => [
                'total_purchases' => $purchaseCount,
                'unlocked_achievements' => count($unlockedAchievementIds),
                'total_achievements' => $allAchievements->count(),
                'unlocked_badges' => count($unlockedBadgeIds),
                'total_badges' => $allBadges->count(),
            ],
        ];
    }
}
