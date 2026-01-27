<?php

namespace App\Listeners;

use App\Events\AchievementUnlocked;
use App\Events\BadgeUnlocked;
use App\Models\Badge;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class CheckForBadges implements ShouldQueue
{
    public function handle(AchievementUnlocked $event): void
    {
        $user = $event->user;
        $achievementCount = $user->achievements()->count();

        Log::info("Checking badges for user {$user->id} with {$achievementCount} achievements");

        $unlockedBadgeIds = $user->badges()->pluck('badges.id')->toArray();

        $newBadges = Badge::where('achievements_required', '<=', $achievementCount)
            ->whereNotIn('id', $unlockedBadgeIds)
            ->orderBy('achievements_required')
            ->get();

        foreach ($newBadges as $badge) {
            $user->badges()->attach($badge->id, [
                'unlocked_at' => now(),
            ]);

            Log::info("Badge unlocked: {$badge->name} for user {$user->id}");

            BadgeUnlocked::dispatch($user->fresh(), $badge);
        }
    }
}
