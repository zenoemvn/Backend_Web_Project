<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

/**
 * V6 - unvalidated receiver, V9 - contact form.
 */
class InputValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_message_to_unknown_user_returns_404(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/profile/999/message', ['content' => 'hello'])
            ->assertNotFound();

        $this->assertDatabaseCount('profile_messages', 0);
    }

    public function test_contact_mail_uses_application_sender_and_visitor_as_reply_to(): void
    {
        $sent = null;
        Event::listen(MessageSending::class, function (MessageSending $e) use (&$sent) {
            $sent = $e->message;
        });

        $this->post('/contact', [
            'name' => 'Visitor',
            'email' => 'visitor@example.test',
            'message' => 'Hello',
        ])->assertRedirect();

        $this->assertNotNull($sent);
        $this->assertSame(config('mail.from.address'), $sent->getFrom()[0]->getAddress());
        $this->assertSame('visitor@example.test', $sent->getReplyTo()[0]->getAddress());
    }

    public function test_contact_rejects_line_breaks_in_name_and_long_messages(): void
    {
        $this->post('/contact', [
            'name' => "Visitor\r\nBcc: victim@example.test",
            'email' => 'visitor@example.test',
            'message' => str_repeat('a', 2001),
        ])->assertSessionHasErrors(['name', 'message']);
    }

    public function test_contact_form_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', ['name' => 'V', 'email' => 'v@example.test', 'message' => 'm']);
        }

        $this->post('/contact', ['name' => 'V', 'email' => 'v@example.test', 'message' => 'm'])
            ->assertStatus(429);
    }
}
