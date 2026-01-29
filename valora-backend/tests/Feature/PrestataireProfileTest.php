<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrestataireProfile;
use App\Models\CategoryService;
use App\Models\Badge;
use App\Models\Disponibilite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class PrestataireProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_prestataire_search_filters()
    {
        $category = CategoryService::create(['name' => 'Plomberie', 'slug' => 'plomberie']);
        $badge = Badge::create(['nom' => 'Certifié', 'image' => 'cert.png']);

        $user1 = User::factory()->create(['role' => 'prestataire']);
        $profile1 = PrestataireProfile::create(['user_id' => $user1->id, 'description' => 'Plombier expert']);
        $profile1->categories()->attach($category);
        $profile1->badges()->attach($badge);
        
        // Add availability
        $profile1->disponibilites()->create([
            'date' => '2024-02-01',
            'start_time' => '08:00',
            'end_time' => '17:00',
            'status' => 'disponible'
        ]);

        $user2 = User::factory()->create(['role' => 'client']); // Authentication user
        Sanctum::actingAs($user2, ['*']);

        $user_prestataire_2 = User::factory()->create(['role' => 'prestataire']);
        $profile2 = PrestataireProfile::create(['user_id' => $user_prestataire_2->id, 'description' => 'Menuisier']);
        // No category/badge/availability matches

        // Filter by Category
        $response = $this->getJson('/api/prestataires?category_id=' . $category->id);
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['description' => 'Plombier expert']);

        // Filter by Badge
        $response = $this->getJson('/api/prestataires?badge_id=' . $badge->id);
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['description' => 'Plombier expert']);
                 
        // Filter by Availability
        $response = $this->getJson('/api/prestataires?available_date=2024-02-01');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['description' => 'Plombier expert']);
    }

    public function test_create_profile_with_badges_and_categories()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        Sanctum::actingAs($user, ['*']);

        $category = CategoryService::create(['name' => 'Plomberie', 'slug' => 'plomberie']);
        $badge = Badge::create(['nom' => 'Certifié', 'image' => 'cert.png']);

        $response = $this->postJson('/api/prestataires', [
            'description' => 'New Profile',
            'categories' => [$category->id],
            'badges' => [$badge->id],
        ]);

        $response->assertStatus(201);
        
        $this->assertDatabaseHas('category_service_prestataire', [
            'category_service_id' => $category->id
        ]);
        
        $this->assertDatabaseHas('badge_prestataire', [
            'badge_id' => $badge->id
        ]);
    }
}
