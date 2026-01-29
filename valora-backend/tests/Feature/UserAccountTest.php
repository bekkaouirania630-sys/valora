<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class UserAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_profile()
    {
        $user = User::factory()->create([
            'role' => 'client',
            'name' => 'Old Name'
        ]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->putJson('/api/me', [
            'name' => 'New Name',
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('user.name', 'New Name');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name'
        ]);
    }

    public function test_user_can_delete_account()
    {
        $user = User::factory()->create(['role' => 'client']);

        Sanctum::actingAs($user, ['*']);

        $response = $this->deleteJson('/api/me');

        $response->assertStatus(200);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_admin_route_rejected_for_non_admin()
    {
        $client = User::factory()->create(['role' => 'client']);
        Sanctum::actingAs($client, ['*']);
        
        // Try accessing admin index
        $response = $this->getJson('/api/admin');
        
        $response->assertStatus(403);
    }
}
