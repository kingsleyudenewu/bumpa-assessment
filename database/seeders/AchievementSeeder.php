<?php

namespace Database\Seeders;

use App\Models\Achievement;
use Illuminate\Database\Seeder;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $achievements = [
            [
                'name' => 'First Purchase',
                'description' => 'Made your first purchase',
                'purchase_threshold' => 1,
                'order' => 1,
            ],
            [
                'name' => 'Getting Started',
                'description' => 'Made 3 purchases',
                'purchase_threshold' => 3,
                'order' => 2,
            ],
            [
                'name' => 'Regular Shopper',
                'description' => 'Made 5 purchases',
                'purchase_threshold' => 5,
                'order' => 3,
            ],
            [
                'name' => 'Dedicated Customer',
                'description' => 'Made 10 purchases',
                'purchase_threshold' => 10,
                'order' => 4,
            ],
            [
                'name' => 'Shopping Enthusiast',
                'description' => 'Made 15 purchases',
                'purchase_threshold' => 15,
                'order' => 5,
            ],
            [
                'name' => 'Power Buyer',
                'description' => 'Made 20 purchases',
                'purchase_threshold' => 20,
                'order' => 6,
            ],
            [
                'name' => 'Elite Shopper',
                'description' => 'Made 30 purchases',
                'purchase_threshold' => 30,
                'order' => 7,
            ],
            [
                'name' => 'Shopping Legend',
                'description' => 'Made 50 purchases',
                'purchase_threshold' => 50,
                'order' => 8,
            ],
        ];

        foreach ($achievements as $achievement) {
            Achievement::updateOrCreate(
                ['name' => $achievement['name']],
                $achievement
            );
        }
    }
}
