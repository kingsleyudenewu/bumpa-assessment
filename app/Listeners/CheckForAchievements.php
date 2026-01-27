<?php

namespace App\Listeners;

use App\Events\AchievementUnlocked;
use App\Events\PurchaseMade;
use App\Models\Achievement;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class CheckForAchievements implements ShouldQueue
{
    public function handle(PurchaseMade $event): void
    {
        $user = $event->user;
        $purchaseCount = $user->purchases()->count();

        Log::info("Checking achievements for user {$user->id} with {$purchaseCount} purchases");

        $unlockedAchievementIds = $user->achievements()->pluck('achievements.id')->toArray();

        $newAchievements = Achievement::where('purchase_threshold', '<=', $purchaseCount)
            ->whereNotIn('id', $unlockedAchievementIds)
            ->orderBy('purchase_threshold')
            ->get();

        foreach ($newAchievements as $achievement) {
            $user->achievements()->attach($achievement->id, [
                'unlocked_at' => now(),
            ]);

            Log::info("Achievement unlocked: {$achievement->name} for user {$user->id}");

            AchievementUnlocked::dispatch($user->fresh(), $achievement);
        }
    }
}
