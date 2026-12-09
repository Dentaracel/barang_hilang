<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Events\MessagesRead;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_chat(): void
    {
        $this->get('/chat')->assertRedirect('/login');
        $this->get('/chat/someone')->assertRedirect('/login');
    }

    public function test_user_can_open_direct_chat_and_send_message(): void
    {
        Event::fake([MessageSent::class]);

        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);

        $this->actingAs($alice)
            ->get('/chat/bob')
            ->assertOk()
            ->assertSee('@bob');

        $conversation = Conversation::firstOrFail();

        $this->actingAs($alice)
            ->postJson("/chat/{$conversation->id}/messages", [
                'body' => 'Halo, barangnya masih ada?',
            ])
            ->assertCreated()
            ->assertJsonPath('message.body', 'Halo, barangnya masih ada?');

        Event::assertDispatched(MessageSent::class);
        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $alice->id,
            'body' => 'Halo, barangnya masih ada?',
        ]);
    }

    public function test_expired_messages_are_hidden_but_conversation_history_remains(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);

        $conversation = Conversation::findOrCreateBetween($alice->id, $bob->id);
        $conversation->update(['last_message_at' => now()->subHours(25)]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $alice->id,
            'body' => 'Pesan lama yang harus hilang',
            'expires_at' => now()->subHour(),
        ]);

        $this->actingAs($alice)
            ->get('/chat')
            ->assertOk()
            ->assertSee('@bob')
            ->assertSee('Riwayat pesan telah kedaluwarsa')
            ->assertDontSee('Pesan lama yang harus hilang');

        $this->actingAs($alice)
            ->get('/chat/bob')
            ->assertOk()
            ->assertDontSee('Pesan lama yang harus hilang');
    }

    public function test_non_participant_cannot_send_message_to_conversation(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);
        $eve = User::factory()->create(['username' => 'eve']);

        $conversation = Conversation::findOrCreateBetween($alice->id, $bob->id);

        $this->actingAs($eve)
            ->postJson("/chat/{$conversation->id}/messages", [
                'body' => 'Menyusup',
            ])
            ->assertForbidden();
    }

    public function test_navbar_unread_dot_appears_and_clears_when_read(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);

        $conversation = Conversation::findOrCreateBetween($alice->id, $bob->id);
        $conversation->update(['last_message_at' => now()]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $alice->id,
            'body' => 'Ada pesan baru',
            'expires_at' => now()->addHours(24),
        ]);

        $this->actingAs($bob)
            ->get('/beranda')
            ->assertOk()
            ->assertSee('nav-dot show', false)
            ->assertSee('nav-toggle-dot show', false);

        $this->actingAs($bob)
            ->get('/chat')
            ->assertOk()
            ->assertDontSee('nav-dot show', false);

        Event::fake([MessagesRead::class]);

        $this->actingAs($bob)
            ->get('/chat/alice')
            ->assertOk()
            ->assertDontSee('nav-dot show', false);

        Event::assertDispatched(MessagesRead::class);

        $this->actingAs($alice)
            ->get('/chat/bob')
            ->assertOk()
            ->assertSee('chat-tick read', false);
    }

    public function test_visiting_chat_inbox_prunes_expired_messages(): void
    {
        $alice = User::factory()->create(['username' => 'alice']);
        $bob = User::factory()->create(['username' => 'bob']);

        $conversation = Conversation::findOrCreateBetween($alice->id, $bob->id);
        $conversation->update(['last_message_at' => now()->subHours(25)]);

        $expired = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $alice->id,
            'body' => 'Sudah kedaluwarsa',
            'expires_at' => now()->subMinute(),
        ]);

        $this->actingAs($alice)->get('/chat')->assertOk();

        $this->assertDatabaseMissing('messages', ['id' => $expired->id]);
    }
}
