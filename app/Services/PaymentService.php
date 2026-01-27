<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * Process a cashback payment for a user.
     * This is a mock implementation that simulates a payment provider.
     */
    public function processCashback(User $user, float $amount, array $metadata = []): array
    {
        Log::info('Mock Payment Provider: Processing cashback', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'amount' => $amount,
            'currency' => 'NGN',
            'metadata' => $metadata,
        ]);

        // Simulate API call delay
        usleep(100000); // 100ms

        // Simulate success (in real implementation, this would call an actual payment provider)
        $transactionId = 'TXN_' . uniqid() . '_' . time();

        Log::info('Mock Payment Provider: Cashback processed successfully', [
            'transaction_id' => $transactionId,
            'user_id' => $user->id,
            'amount' => $amount,
        ]);

        return [
            'success' => true,
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'currency' => 'NGN',
            'message' => "Successfully credited {$amount} Naira to user {$user->email}",
        ];
    }
}
