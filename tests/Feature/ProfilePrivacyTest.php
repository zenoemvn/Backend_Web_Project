<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * V2 - public profile page, V3 - public user search.
 */
class ProfilePrivacyTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_does_not_see_email_or_birthday_on_a_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'private@example.test',
            'birthday' => '2001-02-03',
        ]);

        $this->get("/users/{$user->id}/profile")
            ->assertOk()
            ->assertSee($user->name)
            ->assertDontSee('private@example.test')
            ->assertDontSee('2001-02-03');
    }

    public function test_other_user_does_not_see_the_edit_form(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.test']);
        $visitor = User::factory()->create();

        $this->actingAs($visitor)->get("/users/{$owner->id}/profile")
            ->assertOk()
            ->assertDontSee('owner@example.test')
            ->assertDontSee('name="email"', false);
    }

    public function test_owner_still_sees_the_edit_form(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.test']);

        $this->actingAs($owner)->get("/users/{$owner->id}/profile")
            ->assertOk()
            ->assertSee('owner@example.test');
    }

    public function test_guest_cannot_search_users(): void
    {
        $this->get('/users/search?query=te')->assertRedirect('/login');
    }

    public function test_empty_search_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/users/search?query=')->assertSessionHasErrors('query');
    }

    public function test_search_results_do_not_contain_email_addresses(): void
    {
        $user = User::factory()->create();
        User::factory()->create(['name' => 'Target Person', 'email' => 'target@example.test']);

        $this->actingAs($user)->get('/users/search?query=Target')
            ->assertOk()
            ->assertSee('Target Person')
            ->assertDontSee('target@example.test');
    }
}
