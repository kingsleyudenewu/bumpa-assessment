<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'Beginner',
                'description' => 'Just getting started with shopping',
                'achievements_required' => 0,
                'order' => 1,
            ],
            [
                'name' => 'Bronze',
                'description' => 'Earned 2 achievements',
                'achievements_required' => 2,
                'order' => 2,
            ],
            [
                'name' => 'Silver',
                'description' => 'Earned 4 achievements',
                'achievements_required' => 4,
                'order' => 3,
            ],
            [
                'name' => 'Gold',
                'description' => 'Earned 6 achievements',
                'achievements_required' => 6,
                'order' => 4,
            ],
            [
                'name' => 'Platinum',
                'description' => 'Earned all 8 achievements',
                'achievements_required' => 8,
                'order' => 5,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(
                ['name' => $badge['name']],
                $badge
            );
        }
    }
}
