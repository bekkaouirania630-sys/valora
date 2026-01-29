<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewMessageNotification;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_send_message_and_notification_is_sent()
    {
        Notification::fake();

        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        Sanctum::actingAs($sender, ['*']);

        $response = $this->postJson('/api/messages', [
            'receiver_id' => $receiver->id,
            'message' => 'Hello World'
        ]);

        $response->assertStatus(201);
        
        $this->assertDatabaseHas('messages', [
            'sender_id' => $sender->id,
            'receiver_id' => $receiver->id,
            'message' => 'Hello World'
        ]);

        Notification::assertSentTo(
            [$receiver], NewMessageNotification::class
        );
    }

    public function test_user_can_only_see_own_messages()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $user3 = User::factory()->create();

        // Message between 1 and 2
        Message::create(['sender_id' => $user1->id, 'receiver_id' => $user2->id, 'message' => 'Secret 1-2']);
        
        // Message between 2 and 3
        Message::create(['sender_id' => $user2->id, 'receiver_id' => $user3->id, 'message' => 'Secret 2-3']);

        Sanctum::actingAs($user1, ['*']);

        $response = $this->getJson('/api/messages');

        $response->assertStatus(200)
                 ->assertJsonCount(1) // Only the one between 1 and 2
                 ->assertJsonFragment(['message' => 'Secret 1-2'])
                 ->assertJsonMissing(['message' => 'Secret 2-3']);
    }

    public function test_user_cannot_delete_others_message()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $user3 = User::factory()->create();

        $msg = Message::create(['sender_id' => $user2->id, 'receiver_id' => $user3->id, 'message' => 'Not yours']);

        Sanctum::actingAs($user1, ['*']); // User 1 tries to delete message between 2 and 3

        $response = $this->deleteJson("/api/messages/{$msg->id}");

        $response->assertStatus(403);
        $this->assertDatabaseHas('messages', ['id' => $msg->id]);
    }
}
