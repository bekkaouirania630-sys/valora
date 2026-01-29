<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrestataireProfile;
use App\Models\Disponibilite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_can_create_availability()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        $profile = PrestataireProfile::create(['user_id' => $user->id]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/availabilities', [
            'date' => '2026-02-01',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'status' => 'disponible'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('disponibilites', [
            'prestataire_id' => $profile->id,
            'date' => '2026-02-01',
        ]);
    }

    public function test_provider_can_update_own_availability()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        $profile = PrestataireProfile::create(['user_id' => $user->id]);
        $avail = Disponibilite::create([
            'prestataire_id' => $profile->id,
            'date' => '2026-02-01',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'status' => 'disponible'
        ]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->putJson("/api/availabilities/{$avail->id}", [
            'status' => 'reserve'
        ]);

        $response->assertStatus(200);
        $this->assertEquals('reserve', $avail->refresh()->status);
    }

    public function test_provider_cannot_update_others_availability()
    {
        $user1 = User::factory()->create(['role' => 'prestataire']);
        $profile1 = PrestataireProfile::create(['user_id' => $user1->id]);
        
        $user2 = User::factory()->create(['role' => 'prestataire']);
        $profile2 = PrestataireProfile::create(['user_id' => $user2->id]);

        $avail = Disponibilite::create([
            'prestataire_id' => $profile2->id,
            'date' => '2026-02-01',
            'start_time' => '10:00',
            'end_time' => '12:00'
        ]);

        Sanctum::actingAs($user1, ['*']);

        $response = $this->putJson("/api/availabilities/{$avail->id}", [
            'status' => 'reserve'
        ]);

        $response->assertStatus(403);
    }

    public function test_client_can_view_provider_availability()
    {
        $providerUser = User::factory()->create(['role' => 'prestataire']);
        $providerProfile = PrestataireProfile::create(['user_id' => $providerUser->id]);
        
        Disponibilite::create([
            'prestataire_id' => $providerProfile->id,
            'date' => '2026-02-05',
            'start_time' => '14:00',
            'end_time' => '16:00'
        ]);

        $clientUser = User::factory()->create(['role' => 'client']);
        
        Sanctum::actingAs($clientUser, ['*']);

        // Filter by provider ID
        $response = $this->getJson("/api/availabilities?prestataire_id={$providerProfile->id}");

        $response->assertStatus(200)
                 ->assertJsonCount(1);
    }
}
