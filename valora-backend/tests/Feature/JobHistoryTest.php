<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ClientProfile;
use App\Models\PrestataireProfile;
use App\Models\JobHistory;
use App\Models\DemandeService;
use App\Models\OffreService;
use App\Models\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class JobHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_sees_own_history()
    {
        // Setup Client
        $clientUser = User::factory()->create(['role' => 'client']);
        $clientProfile = ClientProfile::create(['user_id' => $clientUser->id, 'type_client' => 'particulier']);

        // Setup Provider
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);

        // Setup records
        $this->createJob($clientProfile, $providerProfile);

        // Other client record
        $otherClientUser = User::factory()->create(['role' => 'client']);
        $otherClientProfile = ClientProfile::create(['user_id' => $otherClientUser->id, 'type_client' => 'particulier']);
        $this->createJob($otherClientProfile, $providerProfile);

        Sanctum::actingAs($clientUser, ['*']);

        $response = $this->getJson('/api/jobs');

        $response->assertStatus(200)
                 ->assertJsonCount(1);
    }

    public function test_provider_sees_own_history()
    {
        // Setup Client
        $clientUser = User::factory()->create(['role' => 'client']);
        $clientProfile = ClientProfile::create(['user_id' => $clientUser->id, 'type_client' => 'particulier']);

        // Setup Provider 1
        $providerUser1 = User::factory()->create(['role' => 'prestataire']);
        $providerProfile1 = PrestataireProfile::create(['user_id' => $providerUser1->id]);
        $this->createJob($clientProfile, $providerProfile1);

        // Setup Provider 2
        $providerUser2 = User::factory()->create(['role' => 'prestataire']);
        $providerProfile2 = PrestataireProfile::create(['user_id' => $providerUser2->id]);
        $this->createJob($clientProfile, $providerProfile2);

        Sanctum::actingAs($providerUser1, ['*']);

        $response = $this->getJson('/api/jobs');

        $response->assertStatus(200)
                 ->assertJsonCount(1);
    }

    public function test_secure_show_method()
    {
        $clientUser = User::factory()->create(['role' => 'client']);
        $clientProfile = ClientProfile::create(['user_id' => $clientUser->id, 'type_client' => 'particulier']);
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);

        $job = $this->createJob($clientProfile, $providerProfile);

        $otherUser = User::factory()->create(['role' => 'client']);
        ClientProfile::create(['user_id' => $otherUser->id, 'type_client' => 'particulier']);
        
        Sanctum::actingAs($otherUser, ['*']);
        
        $response = $this->getJson("/api/jobs/{$job->id}");
        $response->assertStatus(403);

        Sanctum::actingAs($clientUser, ['*']);
        $response = $this->getJson("/api/jobs/{$job->id}");
        $response->assertStatus(200);
    }

    private function createJob($clientProfile, $providerProfile)
    {
        // Need Category, Offer, Demande
        $category = CategoryService::firstOrCreate(['slug' => 'cat'], ['name' => 'Cat']);
        $offer = OffreService::create([
            'prestataire_id' => $providerProfile->id,
            'category_id' => $category->id,
            'titre' => 'Offer', 'description' => 'D', 'status' => 'ouverte'
        ]);
        $demande = DemandeService::create([
            'client_id' => $clientProfile->id,
            'offre_service_id' => $offer->id,
            'status' => 'terminee'
        ]);
        
        return JobHistory::create([
            'client_id' => $clientProfile->id,
            'prestataire_id' => $providerProfile->id,
            'demande_service_id' => $demande->id,
            'completed_at' => now(),
        ]);
    }
}
