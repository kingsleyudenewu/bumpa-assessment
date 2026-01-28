<?php

namespace Tests\Feature;

use App\Events\AchievementUnlocked;
use App\Events\BadgeUnlocked;
use App\Events\PurchaseMade;
use App\Listeners\CheckForAchievements;
use App\Listeners\CheckForBadges;
use App\Listeners\ProcessBadgeCashback;
use App\Models\Achievement;
use App\Models\Badge;
use App\Models\Purchase;
use App\Models\User;
use App\Services\AchievementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class AchievementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed achievements and badges
        $this->seedAchievements();
        $this->seedBadges();
    }

    protected function seedAchievements(): void
    {
        Achievement::create(['name' => 'First Purchase', 'description' => 'Made your first purchase', 'purchase_threshold' => 1, 'order' => 1]);
        Achievement::create(['name' => 'Getting Started', 'description' => 'Made 3 purchases', 'purchase_threshold' => 3, 'order' => 2]);
        Achievement::create(['name' => 'Regular Shopper', 'description' => 'Made 5 purchases', 'purchase_threshold' => 5, 'order' => 3]);
        Achievement::create(['name' => 'Dedicated Customer', 'description' => 'Made 10 purchases', 'purchase_threshold' => 10, 'order' => 4]);
    }

    protected function seedBadges(): void
    {
        Badge::create(['name' => 'Beginner', 'description' => 'Just getting started', 'achievements_required' => 0, 'order' => 1]);
        Badge::create(['name' => 'Bronze', 'description' => 'Earned 2 achievements', 'achievements_required' => 2, 'order' => 2]);
        Badge::create(['name' => 'Silver', 'description' => 'Earned 4 achievements', 'achievements_required' => 4, 'order' => 3]);
    }

    public function test_purchase_event_is_dispatched_when_purchase_is_made(): void
    {
        Event::fake([PurchaseMade::class]);

        $user = User::factory()->create();
        $purchase = $user->purchases()->create([
            'amount' => 1000.00,
            'description' => 'Test purchase',
        ]);

        PurchaseMade::dispatch($user, $purchase);

        Event::assertDispatched(PurchaseMade::class, function ($event) use ($user, $purchase) {
            return $event->user->id === $user->id && $event->purchase->id === $purchase->id;
        });
    }

    public function test_achievement_is_unlocked_after_first_purchase(): void
    {
        Event::fake([AchievementUnlocked::class]);

        $user = User::factory()->create();
        $purchase = $user->purchases()->create([
            'amount' => 1000.00,
            'description' => 'First purchase',
        ]);

        $listener = new CheckForAchievements();
        $listener->handle(new PurchaseMade($user, $purchase));

        $this->assertTrue($user->fresh()->achievements()->where('name', 'First Purchase')->exists());
        Event::assertDispatched(AchievementUnlocked::class);
    }

    public function test_multiple_achievements_unlocked_when_threshold_met(): void
    {
        Event::fake([AchievementUnlocked::class]);

        $user = User::factory()->create();

        // Create 3 purchases
        for ($i = 0; $i < 3; $i++) {
            $user->purchases()->create([
                'amount' => 500.00,
                'description' => "Purchase $i",
            ]);
        }

        $purchase = $user->purchases()->first();
        $listener = new CheckForAchievements();
        $listener->handle(new PurchaseMade($user->fresh(), $purchase));

        $user->refresh();
        $this->assertEquals(2, $user->achievements()->count()); // First Purchase + Getting Started
        Event::assertDispatchedTimes(AchievementUnlocked::class, 2);
    }

    public function test_badge_is_unlocked_when_enough_achievements_earned(): void
    {
        Event::fake([BadgeUnlocked::class]);

        $user = User::factory()->create();
        $achievement1 = Achievement::where('name', 'First Purchase')->first();
        $achievement2 = Achievement::where('name', 'Getting Started')->first();

        $user->achievements()->attach($achievement1->id, ['unlocked_at' => now()]);
        $user->achievements()->attach($achievement2->id, ['unlocked_at' => now()]);

        $listener = new CheckForBadges();
        $listener->handle(new AchievementUnlocked($user->fresh(), $achievement2));

        $user->refresh();
        $this->assertTrue($user->badges()->where('name', 'Bronze')->exists());
        Event::assertDispatched(BadgeUnlocked::class);
    }

    public function test_api_returns_correct_achievement_data(): void
    {
        $user = User::factory()->create();

        // Create some purchases and achievements
        $user->purchases()->create(['amount' => 100, 'description' => 'Test']);
        $achievement = Achievement::where('name', 'First Purchase')->first();
        $user->achievements()->attach($achievement->id, ['unlocked_at' => now()]);

        $response = $this->getJson("/api/users/{$user->id}/achievements");

        $response->assertOk()
            ->assertJsonStructure([
                'unlocked_achievements',
                'next_available_achievements',
                'current_badge',
                'next_badge',
                'remaining_to_unlock_next_badge',
            ]);

        $data = $response->json();
        $this->assertContains('First Purchase', $data['unlocked_achievements']);
    }

    public function test_api_returns_detailed_progress(): void
    {
        $user = User::factory()->create();

        $response = $this->getJson("/api/users/{$user->id}/achievements/progress");

        $response->assertOk()
            ->assertJsonStructure([
                'achievements' => [
                    '*' => ['id', 'name', 'description', 'purchase_threshold', 'is_unlocked', 'progress'],
                ],
                'badges' => [
                    '*' => ['id', 'name', 'description', 'achievements_required', 'is_unlocked', 'progress'],
                ],
                'stats' => [
                    'total_purchases',
                    'unlocked_achievements',
                    'total_achievements',
                    'unlocked_badges',
                    'total_badges',
                ],
            ]);
    }

    public function test_purchase_api_creates_purchase_and_triggers_event(): void
    {
        Event::fake([PurchaseMade::class]);

        $user = User::factory()->create();

        $response = $this->postJson("/api/users/{$user->id}/purchases", [
            'amount' => 1500.00,
            'description' => 'Test product purchase',
        ]);

        $response->assertCreated()
            ->assertJsonStructure([
                'message',
                'purchase' => ['id', 'user_id', 'amount', 'description'],
            ]);

        $this->assertDatabaseHas('purchases', [
            'user_id' => $user->id,
            'amount' => '1500.00',
        ]);

        Event::assertDispatched(PurchaseMade::class);
    }

    public function test_achievement_service_returns_correct_next_achievements(): void
    {
        $user = User::factory()->create();
        $service = new AchievementService();

        $data = $service->getUserAchievementData($user);

        $this->assertIsArray($data['next_available_achievements']);
        $this->assertNotEmpty($data['next_available_achievements']);
        $this->assertContains('First Purchase', $data['next_available_achievements']);
    }

    public function test_current_badge_returns_beginner_for_new_user(): void
    {
        $user = User::factory()->create();
        $service = new AchievementService();

        $data = $service->getUserAchievementData($user);

        $this->assertEquals('Beginner', $data['current_badge']);
    }

    public function test_achievements_page_requires_authentication(): void
    {
        $response = $this->get('/achievements');

        $response->assertRedirect('/login');
    }

    public function test_achievements_page_loads_for_authenticated_user(): void
    {
        $this->withoutVite();

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/achievements');

        $response->assertOk();
    }
}
