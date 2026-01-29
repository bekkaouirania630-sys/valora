<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class SoftDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_soft_delete_account()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['*']);

        $response = $this->deleteJson('/api/me');
        $response->assertStatus(200);

        // Check it's deleted from normal queries
        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
            'deleted_at' => null
        ]);

        // Check it's still in the database (soft deleted)
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
        ]);
        
        $user_in_db = User::withTrashed()->find($user->id);
        $this->assertNotNull($user_in_db->deleted_at);
    }
}
