<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrestataireProfile;
use App\Models\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class PrestataireCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_provider_can_update_their_categories()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        $profile = PrestataireProfile::create(['user_id' => $user->id]);

        $cat1 = CategoryService::create(['name' => 'Plomberie', 'slug' => 'plomberie']);
        $cat2 = CategoryService::create(['name' => 'Électricité', 'slug' => 'electricite']);

        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson("/api/prestataires/{$profile->id}/categories", [
            'categories' => [$cat1->id, $cat2->id]
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('category_service_prestataire', [
            'prestataire_id' => $profile->id,
            'category_service_id' => $cat1->id
        ]);
    }

    public function test_provider_can_get_their_categories()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        $profile = PrestataireProfile::create(['user_id' => $user->id]);
        $cat = CategoryService::create(['name' => 'Test Cat', 'slug' => 'test-cat']);
        $profile->categories()->attach($cat->id);

        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson("/api/prestataires/{$profile->id}/categories");
        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Test Cat']);
    }

    public function test_other_user_cannot_update_categories()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        $profile = PrestataireProfile::create(['user_id' => $user->id]);

        $other = User::factory()->create(['role' => 'prestataire']);
        
        Sanctum::actingAs($other, ['*']);

        $response = $this->postJson("/api/prestataires/{$profile->id}/categories", [
            'categories' => []
        ]);
        $response->assertStatus(403);
    }
}
