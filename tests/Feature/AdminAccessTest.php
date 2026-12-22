<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * V1 - Broken Access Control on the user-management routes.
 */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_open_user_management(): void
    {
        $user = User::factory()->create(['usertype' => 'user']);

        $this->actingAs($user)->get('/admin/edit-users')->assertForbidden();
    }

    public function test_regular_user_cannot_promote_themselves(): void
    {
        $user = User::factory()->create(['usertype' => 'user']);

        $this->actingAs($user)
            ->post("/admin/edit-users/{$user->id}", ['usertype' => 'admin'])
            ->assertForbidden();

        $this->assertSame('user', $user->fresh()->usertype);
    }

    public function test_regular_user_cannot_create_an_admin(): void
    {
        $user = User::factory()->create(['usertype' => 'user']);

        $this->actingAs($user)->post('/admin/create-user', [
            'name' => 'Intruder',
            'email' => 'intruder@example.test',
            'password' => 'password123',
            'usertype' => 'admin',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'intruder@example.test']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/edit-users')->assertRedirect('/login');
    }

    public function test_admin_can_change_a_role(): void
    {
        $admin = User::factory()->create(['usertype' => 'admin']);
        $user = User::factory()->create(['usertype' => 'user']);

        $this->actingAs($admin)->get('/admin/edit-users')->assertOk();
        $this->actingAs($admin)
            ->post("/admin/edit-users/{$user->id}", ['usertype' => 'admin'])
            ->assertRedirect();

        $this->assertSame('admin', $user->fresh()->usertype);
    }
}
