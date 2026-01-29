<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ClientProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class ClientProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_profile()
    {
        $user = User::factory()->create(['role' => 'client']);
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/clients', [
            'type' => 'particulier'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('clients', [
            'user_id' => $user->id,
            'type_client' => 'particulier'
        ]);
    }

    public function test_client_cannot_create_duplicate_profile()
    {
        $user = User::factory()->create(['role' => 'client']);
        ClientProfile::create(['user_id' => $user->id, 'type_client' => 'particulier']);
        
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/clients', [
            'type' => 'professionnel'
        ]);

        $response->assertStatus(409);
    }

    public function test_client_can_update_own_profile()
    {
        $user = User::factory()->create(['role' => 'client']);
        $profile = ClientProfile::create(['user_id' => $user->id, 'type_client' => 'particulier']);

        Sanctum::actingAs($user, ['*']);

        $response = $this->putJson("/api/clients/{$profile->id}", [
            'type' => 'professionnel'
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('clients', [
            'id' => $profile->id,
            'type_client' => 'professionnel'
        ]);
    }

    public function test_client_cannot_update_others_profile()
    {
        $user1 = User::factory()->create(['role' => 'client']);
        $profile1 = ClientProfile::create(['user_id' => $user1->id, 'type_client' => 'particulier']);

        $user2 = User::factory()->create(['role' => 'client']);
        Sanctum::actingAs($user2, ['*']);

        $response = $this->putJson("/api/clients/{$profile1->id}", [
            'type' => 'professionnel'
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_update_any_profile()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'client']);
        $profile = ClientProfile::create(['user_id' => $user->id, 'type_client' => 'particulier']);

        Sanctum::actingAs($admin, ['*']);

        $response = $this->putJson("/api/clients/{$profile->id}", [
            'type' => 'professionnel'
        ]);

        $response->assertStatus(200);
    }

    public function test_client_cannot_view_others_profile()
    {
        $user1 = User::factory()->create(['role' => 'client']);
        $profile1 = ClientProfile::create(['user_id' => $user1->id, 'type_client' => 'particulier']);

        $user2 = User::factory()->create(['role' => 'client']);
        Sanctum::actingAs($user2, ['*']);

        $response = $this->getJson("/api/clients/{$profile1->id}");

        $response->assertStatus(403);
    }
}
