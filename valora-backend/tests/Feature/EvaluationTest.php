<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ClientProfile;
use App\Models\PrestataireProfile;
use App\Models\CategoryService;
use App\Models\OffreService;
use App\Models\DemandeService;
use App\Models\Evaluation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class EvaluationTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_evaluate_completed_request()
    {
        // 1. Setup Prestataire & Offer
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);
        $category = CategoryService::create(['name' => 'Test Cat', 'slug' => 'test-cat']);
        $offer = OffreService::create([
            'prestataire_id' => $providerProfile->id,
            'category_id' => $category->id,
            'titre' => 'Service Offer',
            'description' => 'Desc',
            'status' => 'ouverte'
        ]);

        // 2. Setup Client & Demande
        $clientUser = User::factory()->create(['role' => 'client']);
        $clientProfile = ClientProfile::create(['user_id' => $clientUser->id, 'type_client' => 'particulier']);
        
        $demande = DemandeService::create([
            'client_id' => $clientProfile->id,
            'offre_service_id' => $offer->id,
            'status' => 'terminee' // Must be completed
        ]);

        // 3. Act
        Sanctum::actingAs($clientUser, ['*']);

        $response = $this->postJson('/api/evaluations', [
            'demande_service_id' => $demande->id,
            'note' => 4,
            'comment' => 'Good service'
        ]);

        // 4. Assert
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('evaluations', [
            'note' => 4,
            'demande_service_id' => $demande->id,
            'prestataire_id' => $providerProfile->id
        ]);

        // Verify Average Rating Updated
        $providerProfile->refresh();
        $this->assertEquals(4.0, $providerProfile->average_rating);
    }

    public function test_cannot_evaluate_incomplete_request()
    {
        // Setup same as above but status 'envoyee'
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);
        $offer = OffreService::create([
            'prestataire_id' => $providerProfile->id,
            'titre' => 'Offer', 'description' => 'Desc', 'status' => 'ouverte'
        ]);

        $clientUser = User::factory()->create(['role' => 'client']);
        $clientProfile = ClientProfile::create(['user_id' => $clientUser->id, 'type_client' => 'particulier']);
        
        $demande = DemandeService::create([
            'client_id' => $clientProfile->id,
            'offre_service_id' => $offer->id,
            'status' => 'envoyee' // Not completed
        ]);

        Sanctum::actingAs($clientUser, ['*']);

        $response = $this->postJson('/api/evaluations', [
            'demande_service_id' => $demande->id,
            'note' => 5,
        ]);

        $response->assertStatus(400);
    }

    public function test_average_rating_calculation()
    {
        // Setup provider
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);
        $offer = OffreService::create(['prestataire_id' => $providerProfile->id, 'titre' => 'T', 'description' => 'D']);

        // Evaluation 1 (Note 3)
        $client1 = User::factory()->create(['role' => 'client']);
        $cp1 = ClientProfile::create(['user_id' => $client1->id, 'type_client' => 'particulier']);
        $d1 = DemandeService::create(['client_id' => $cp1->id, 'offre_service_id' => $offer->id, 'status' => 'terminee']);
        
        Sanctum::actingAs($client1, ['*']);
        $this->postJson('/api/evaluations', ['demande_service_id' => $d1->id, 'note' => 3]);

        // Evaluation 2 (Note 5)
        $client2 = User::factory()->create(['role' => 'client']);
        $cp2 = ClientProfile::create(['user_id' => $client2->id, 'type_client' => 'particulier']);
        $d2 = DemandeService::create(['client_id' => $cp2->id, 'offre_service_id' => $offer->id, 'status' => 'terminee']);
        
        Sanctum::actingAs($client2, ['*']);
        $this->postJson('/api/evaluations', ['demande_service_id' => $d2->id, 'note' => 5]);

        // Assert Average = 4
        $providerProfile->refresh();
        $this->assertEquals(4.0, $providerProfile->average_rating);
    }
}
