<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard_and_users()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin, ['*']);

        // Dashboard
        $response = $this->getJson('/api/admin/dashboard');
        $response->assertStatus(200)
                 ->assertJsonStructure(['users_count', 'services_completed_count']);

        // Users
        $response = $this->getJson('/api/admin/users');
        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_admin_routes()
    {
        $user = User::factory()->create(['role' => 'client']);
        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/admin/dashboard');
        $response->assertStatus(403);

        $response = $this->postJson('/api/admin/categories', ['name' => 'New', 'slug' => 'new']);
        $response->assertStatus(403);
    }

    public function test_admin_can_manage_categories()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin, ['*']);

        // Create
        $response = $this->postJson('/api/admin/categories', [
            'name' => 'Tech',
            'slug' => 'tech',
            'description' => 'Tech services'
        ]);
        $response->assertStatus(201);

        $catId = $response->json('id');

        // Update
        $response = $this->putJson("/api/admin/categories/{$catId}", [
            'name' => 'Tech Updated'
        ]);
        $response->assertStatus(200);

        // Delete
        $response = $this->deleteJson("/api/admin/categories/{$catId}");
        $response->assertStatus(200);
    }

    public function test_public_can_view_categories()
    {
        CategoryService::create(['name' => 'Public', 'slug' => 'public']);

        $response = $this->getJson('/api/categories');
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Public']);
    }
}
