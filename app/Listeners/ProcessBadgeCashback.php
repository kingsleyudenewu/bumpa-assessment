<?php

namespace App\Listeners;

use App\Events\BadgeUnlocked;
use App\Services\PaymentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class ProcessBadgeCashback implements ShouldQueue
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function handle(BadgeUnlocked $event): void
    {
        $user = $event->user;
        $badge = $event->badge;
        $cashbackAmount = 300; // 300 Naira

        Log::info("Processing cashback of {$cashbackAmount} Naira for user {$user->id} - Badge: {$badge->name}");

        $result = $this->paymentService->processCashback($user, $cashbackAmount, [
            'reason' => "Badge unlocked: {$badge->name}",
            'badge_id' => $badge->id,
        ]);

        if ($result['success']) {
            Log::info("Cashback of {$cashbackAmount} Naira successfully processed for user {$user->id}");
        } else {
            Log::error("Failed to process cashback for user {$user->id}: {$result['message']}");
        }
    }
}
