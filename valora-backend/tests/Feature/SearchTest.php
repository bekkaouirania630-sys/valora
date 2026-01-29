<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrestataireProfile;
use App\Models\CategoryService;
use App\Models\OffreService;
use App\Models\Badge;
use App\Models\Disponibilite;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_prestataires_filters()
    {
        // Provider 1: Good Rating, Has Badge, Available
        $u1 = User::factory()->create(['role' => 'prestataire']);
        $p1 = PrestataireProfile::create(['user_id' => $u1->id, 'average_rating' => 5.0]);
        $cat = CategoryService::create(['name' => 'Plum', 'slug' => 'plum']);
        $p1->categories()->attach($cat->id);
        $badge = Badge::create(['nom' => 'Gold', 'image' => 'g.png']);
        $p1->badges()->attach($badge->id);
        Disponibilite::create([
            'prestataire_id' => $p1->id,
            'date' => '2026-03-01',
            'start_time' => '10:00',
            'end_time' => '12:00',
            'status' => 'disponible'
        ]);

        // Provider 2: Poor Rating, No Badge
        $u2 = User::factory()->create(['role' => 'prestataire']);
        $p2 = PrestataireProfile::create(['user_id' => $u2->id, 'average_rating' => 2.0]);
        
        // Search by Min Rating
        $response = $this->getJson('/api/search/prestataires?min_rating=4.0');
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonFragment(['user_id' => $u1->id]);

        // Search by Category
        $response = $this->getJson("/api/search/prestataires?category_id={$cat->id}");
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
                 
        // Search by Badge
        $response = $this->getJson("/api/search/prestataires?badge_id={$badge->id}");
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');

        // Search by Availability
        $response = $this->getJson("/api/search/prestataires?available_date=2026-03-01");
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }

    public function test_search_offers_filters()
    {
        // Provider: Available, High Rating
        $u1 = User::factory()->create(['role' => 'prestataire']);
        $p1 = PrestataireProfile::create(['user_id' => $u1->id, 'average_rating' => 5.0]);
        Disponibilite::create([
            'prestataire_id' => $p1->id,
            'date' => '2026-03-05',
            'start_time' => '10:00', 'end_time' => '12:00', 'status' => 'disponible'
        ]);

        $cat = CategoryService::create(['name' => 'Tech', 'slug' => 'tech']);
        $offer = OffreService::create([
            'prestataire_id' => $p1->id,
            'category_id' => $cat->id,
            'titre' => 'Fix PC',
            'description' => 'Fixing', 
            'status' => 'ouverte'
        ]);

        // Search Offer by Provider Availability
        $response = $this->getJson('/api/search/offers?available_date=2026-03-05');
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonFragment(['titre' => 'Fix PC']);
        
        // Search Offer by Min Rating of Provider
        $response = $this->getJson('/api/search/offers?min_rating=4.5');
        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data');
    }
}
