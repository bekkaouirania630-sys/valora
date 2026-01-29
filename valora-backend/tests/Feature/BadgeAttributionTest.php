<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ClientProfile;
use App\Models\PrestataireProfile;
use App\Models\OffreService;
use App\Models\DemandeService;
use App\Models\JobHistory;
use App\Services\BadgeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class BadgeAttributionTest extends TestCase
{
    use RefreshDatabase;

    public function test_expert_badge_awarded_after_10_jobs()
    {
        // Setup Provider
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);

        // Setup Client
        $clientUser = User::factory()->create(['role' => 'client']);
        $clientProfile = ClientProfile::create(['user_id' => $clientUser->id, 'type_client' => 'particulier']);

        // Setup Offer for Demande
        $category = \App\Models\CategoryService::create(['name' => 'Cat', 'slug' => 'cat']);
        $offer = OffreService::create([
            'prestataire_id' => $providerProfile->id,
            'category_id' => $category->id,
            'titre' => 'Offer',
            'description' => 'Desc',
            'status' => 'ouverte'
        ]);

        // Simulate 10 completed jobs
        for ($i = 0; $i < 10; $i++) {
            $demande = DemandeService::create([
                'client_id' => $clientProfile->id,
                'offre_service_id' => $offer->id,
                'status' => 'terminee'
            ]);

            JobHistory::create([
                'client_id' => $clientProfile->id, 
                'prestataire_id' => $providerProfile->id,
                'demande_service_id' => $demande->id,
                'completed_at' => now(),
            ]);
        }

        // Trigger Service Check 
        $badgeService = new BadgeService();
        $badgeService->checkAndAwardBadges($providerProfile);

        // Assert Badge
        $this->assertTrue(
            $providerProfile->badges()->where('nom', 'Expert')->exists(),
            'Expert badge should be awarded after 10 jobs'
        );
    }

    public function test_top_rated_badge_awarded_high_rating()
    {
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id, 'average_rating' => 4.8]);

        $badgeService = new BadgeService();
        $badgeService->checkAndAwardBadges($providerProfile);

        $this->assertTrue(
            $providerProfile->badges()->where('nom', 'Top Rated')->exists(),
            'Top Rated badge should be awarded for 4.8 rating'
        );
    }

    public function test_ancien_badge_awarded_seniority()
    {
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        
        // Manually create profile with old date
        $providerProfile = new PrestataireProfile();
        $providerProfile->user_id = $providerUser->id;
        $providerProfile->description = 'Old Descr';
        $providerProfile->competences = [];
        $providerProfile->anciennete = '1 year';
        $providerProfile->setCreatedAt(now()->subYears(2));
        $providerProfile->setUpdatedAt(now()->subYears(2));
        $providerProfile->save();

        $badgeService = new BadgeService();
        $badgeService->checkAndAwardBadges($providerProfile);

        $this->assertTrue(
            $providerProfile->badges()->where('nom', 'Ancien')->exists(),
            'Ancien badge should be awarded for >1 year seniority'
        );
    }
}
