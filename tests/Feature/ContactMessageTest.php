<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Alex Visitor',
            'email' => 'alex@example.com',
            'message' => 'Hello, I like your portfolio.',
        ], $overrides);
    }

    private function owner(): User
    {
        return User::factory()->owner()->create();
    }

    public function test_a_guest_can_send_a_message(): void
    {
        $this->postJson(route('messages.store'), $this->validData())
            ->assertCreated()
            ->assertJsonPath('message', 'Thank you! Your message was sent.');

        $this->assertDatabaseHas('messages', [
            'name' => 'Alex Visitor',
            'email' => 'alex@example.com',
            'read_at' => null,
        ]);
    }

    public function test_each_field_is_required_and_nothing_is_saved(): void
    {
        foreach (['name', 'email', 'message'] as $field) {
            $this->postJson(route('messages.store'), $this->validData([$field => '   ']))
                ->assertUnprocessable()
                ->assertJsonValidationErrors($field);
        }

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_the_email_must_be_valid(): void
    {
        $this->postJson(route('messages.store'), $this->validData(['email' => 'not-an-email']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email' => 'Please enter a valid email address.']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_a_visitor_cannot_mark_their_own_message_as_read(): void
    {
        $this->postJson(route('messages.store'), $this->validData(['read_at' => now()->toDateTimeString()]))
            ->assertCreated();

        $this->assertNull(Message::first()->read_at);
    }

    public function test_sending_is_limited_to_five_messages_a_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('messages.store'), $this->validData())->assertCreated();
        }

        $this->postJson(route('messages.store'), $this->validData())->assertTooManyRequests();

        $this->assertDatabaseCount('messages', 5);
    }

    public function test_guests_cannot_open_or_change_the_inbox(): void
    {
        $message = Message::factory()->create();

        $this->get(route('messages.index'))->assertRedirect(route('login'));
        $this->patchJson(route('messages.read', $message))->assertUnauthorized();

        $this->assertNull($message->fresh()->read_at);
    }

    public function test_signed_in_non_owners_are_denied_the_inbox(): void
    {
        $message = Message::factory()->create();
        $this->actingAs(User::factory()->create());

        $this->get(route('messages.index'))->assertForbidden();
        $this->patchJson(route('messages.read', $message))->assertForbidden();

        $this->assertNull($message->fresh()->read_at);
    }

    public function test_the_owner_sees_messages_newest_first(): void
    {
        $older = Message::factory()->create(['created_at' => now()->subDay()]);
        $newer = Message::factory()->create(['created_at' => now()]);

        $this->actingAs($this->owner())
            ->get(route('messages.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Messages/Inbox')
                ->has('messages', 2)
                ->where('messages.0.id', $newer->id)
                ->where('messages.1.id', $older->id));
    }

    public function test_the_owner_can_mark_a_message_as_read(): void
    {
        $message = Message::factory()->create();

        $this->actingAs($this->owner())
            ->patchJson(route('messages.read', $message))
            ->assertOk()
            ->assertJsonPath('id', $message->id);

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_marking_read_twice_keeps_the_first_read_time(): void
    {
        $message = Message::factory()->read()->create(['read_at' => now()->subHour()]);
        $first = $message->read_at;

        $this->actingAs($this->owner())->patchJson(route('messages.read', $message))->assertOk();

        $this->assertTrue($message->fresh()->read_at->equalTo($first));
    }

    public function test_the_unread_count_is_shared_with_the_owner_only(): void
    {
        Message::factory()->count(2)->create();
        Message::factory()->read()->create();

        $this->actingAs($this->owner())
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page->where('unreadMessages', 2));

        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page->where('unreadMessages', 0));
    }
}
