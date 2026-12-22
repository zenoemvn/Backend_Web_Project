<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * V4 - comment route open to guests.
 */
class CommentAuthTest extends TestCase
{
    use RefreshDatabase;

    private function news(): News
    {
        return News::create([
            'title' => 'Test item',
            'content' => 'Body',
            'publication_date' => now()->subDay(),
        ]);
    }

    public function test_guest_cannot_comment(): void
    {
        $news = $this->news();

        $this->post("/news/{$news->id}/comments", ['content' => 'guest comment'])
            ->assertRedirect('/login');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_logged_in_user_can_comment(): void
    {
        $news = $this->news();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post("/news/{$news->id}/comments", ['content' => 'hello'])
            ->assertRedirect();

        $this->assertDatabaseHas('comments', ['user_id' => $user->id, 'content' => 'hello']);
    }
}
