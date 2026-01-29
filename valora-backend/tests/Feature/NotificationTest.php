<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\PrestataireProfile;
use App\Models\ClientProfile;
use App\Models\OffreService;
use App\Models\DemandeService;
use App\Models\CategoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ServiceAcceptedNotification;
use App\Notifications\ServiceRefusedNotification;
use App\Notifications\ServiceCompletedNotification;
use App\Notifications\BadgeEarnedNotification;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_accepted_notification()
    {
        Notification::fake();

        $provider = User::factory()->create(['role' => 'prestataire']);
        $pProfile = PrestataireProfile::create(['user_id' => $provider->id]);
        $cat = CategoryService::create(['name' => 'Cat', 'slug' => 'cat']);
        $offer = OffreService::create(['prestataire_id' => $pProfile->id, 'category_id' => $cat->id, 'titre' => 'Offer', 'status' => 'ouverte', 'description' => 'desc']);

        $client = User::factory()->create(['role' => 'client']);
        $cProfile = ClientProfile::create(['user_id' => $client->id, 'type_client' => 'particulier']);
        $demande = DemandeService::create(['client_id' => $cProfile->id, 'offre_service_id' => $offer->id, 'status' => 'envoyee']);

        $provider->refresh();
        Sanctum::actingAs($provider, ['*']);

        $response = $this->postJson("/api/service-requests/{$demande->id}/accept");
        $response->assertStatus(200);

        Notification::assertSentTo($client, ServiceAcceptedNotification::class);
    }

    public function test_service_refused_notification()
    {
        Notification::fake();

        $provider = User::factory()->create(['role' => 'prestataire']);
        $pProfile = PrestataireProfile::create(['user_id' => $provider->id]);
        $cat = CategoryService::create(['name' => 'Cat', 'slug' => 'cat']);
        $offer = OffreService::create(['prestataire_id' => $pProfile->id, 'category_id' => $cat->id, 'titre' => 'Offer', 'status' => 'ouverte', 'description' => 'desc']);

        $client = User::factory()->create(['role' => 'client']);
        $cProfile = ClientProfile::create(['user_id' => $client->id, 'type_client' => 'particulier']);
        $demande = DemandeService::create(['client_id' => $cProfile->id, 'offre_service_id' => $offer->id, 'status' => 'envoyee']);

        $provider->refresh();
        Sanctum::actingAs($provider, ['*']);

        $response = $this->postJson("/api/service-requests/{$demande->id}/refuse");
        $response->assertStatus(200);

        Notification::assertSentTo($client, ServiceRefusedNotification::class);
    }

    public function test_service_completed_notification_and_badge()
    {
        Notification::fake();

        $provider = User::factory()->create(['role' => 'prestataire']);
        $pProfile = PrestataireProfile::create(['user_id' => $provider->id, 'average_rating' => 5.0]); // Eligible for badge on check? Need context.
        // Actually badge service checks ratings or job count. Let's trigger Top Rated by having rating 5.0 immediately (checkAndAward calls for it).

        $cat = CategoryService::create(['name' => 'Cat', 'slug' => 'cat']);
        $offer = OffreService::create(['prestataire_id' => $pProfile->id, 'category_id' => $cat->id, 'titre' => 'Offer', 'status' => 'ouverte', 'description' => 'desc']);

        $client = User::factory()->create(['role' => 'client']);
        $cProfile = ClientProfile::create(['user_id' => $client->id, 'type_client' => 'particulier']);
        $demande = DemandeService::create(['client_id' => $cProfile->id, 'offre_service_id' => $offer->id, 'status' => 'acceptee']);

        $provider->refresh();
        Sanctum::actingAs($provider, ['*']); // Or client? Usually provider updates to terminated?
        // Let's assume provider marks as done (authorized by policy? need to check policy but usually provider finishes work)
        // Adjust policy if needed, but assuming provider can update to 'terminee'.
        
        $response = $this->putJson("/api/service-requests/{$demande->id}", ['status' => 'terminee']);
        $response->assertStatus(200);

        Notification::assertSentTo($client, ServiceCompletedNotification::class);
        
        // Check Badge Notification (Top Rated)
        Notification::assertSentTo($provider, BadgeEarnedNotification::class);
    }
}
