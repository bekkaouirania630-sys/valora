<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrestataireProfile;
use App\Models\CategoryService;
use App\Models\OffreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class OfferTest extends TestCase
{
    use RefreshDatabase;

    public function test_prestataire_can_create_offer()
    {
        $user = User::factory()->create(['role' => 'prestataire']);
        $profile = PrestataireProfile::create(['user_id' => $user->id]);
        $category = CategoryService::create(['name' => 'Cleaning', 'slug' => 'cleaning']);

        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/offers', [
            'title' => 'House Cleaning',
            'description' => 'Best cleaning service',
            'category_id' => $category->id,
            'status' => 'ouverte'
        ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['titre' => 'House Cleaning', 'status' => 'ouverte']);

        $this->assertDatabaseHas('offre_services', [
            'titre' => 'House Cleaning',
            'prestataire_id' => $profile->id
        ]);
    }

    public function test_non_prestataire_cannot_create_offer()
    {
        $user = User::factory()->create(['role' => 'client']);
        $category = CategoryService::create(['name' => 'Cleaning', 'slug' => 'cleaning']);
        
        Sanctum::actingAs($user, ['*']);

        $response = $this->postJson('/api/offers', [
            'title' => 'House Cleaning',
            'description' => 'Best cleaning service',
            'category_id' => $category->id
        ]);

        $response->assertStatus(403);
    }

    public function test_filter_offers()
    {
        $category1 = CategoryService::create(['name' => 'Cat1', 'slug' => 'c1']);
        $category2 = CategoryService::create(['name' => 'Cat2', 'slug' => 'c2']);

        $user = User::factory()->create(['role' => 'prestataire']);
        Sanctum::actingAs($user, ['*']);

        $profile = PrestataireProfile::create(['user_id' => $user->id]);

        OffreService::create([
            'prestataire_id' => $profile->id,
            'category_id' => $category1->id,
            'titre' => 'Offer 1',
            'description' => 'Desc 1',
            'status' => 'ouverte'
        ]);

        OffreService::create([
            'prestataire_id' => $profile->id,
            'category_id' => $category2->id,
            'titre' => 'Offer 2',
            'description' => 'Desc 2',
            'status' => 'cloturee'
        ]);

        // Filter by Category
        $response = $this->getJson('/api/offers?category_id=' . $category1->id);
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['titre' => 'Offer 1']);

        // Filter by Status
        $response = $this->getJson('/api/offers?status=cloturee');
        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['titre' => 'Offer 2']);
    }
}
