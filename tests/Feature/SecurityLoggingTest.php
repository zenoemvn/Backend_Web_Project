<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * V8 - security events are written to the security log.
 */
class SecurityLoggingTest extends TestCase
{
    use RefreshDatabase;

    private string $logFile;

    protected function setUp(): void
    {
        parent::setUp();

        // A unique file per test: on Windows a log file that the previous test
        // still holds open cannot be deleted and recreated immediately.
        $this->logFile = storage_path('logs/security-test-' . uniqid() . '.log');
        config(['logging.channels.security' => [
            'driver' => 'single',
            'path' => $this->logFile,
            'level' => 'info',
        ]]);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        @unlink($this->logFile);
    }

    public function test_failed_login_is_logged(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);

        $this->assertStringContainsString('Login failed', File::get($this->logFile));
    }

    public function test_role_change_is_logged(): void
    {
        $admin = User::factory()->create(['usertype' => 'admin']);
        $user = User::factory()->create(['usertype' => 'user']);

        $this->actingAs($admin)
            ->post("/admin/edit-users/{$user->id}", ['usertype' => 'admin'])
            ->assertRedirect();

        $log = File::get($this->logFile);
        $this->assertStringContainsString('Role changed', $log);
        $this->assertStringContainsString('"target_user_id":' . $user->id, $log);
    }

    public function test_password_is_never_logged(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-attempt-123']);

        $this->assertStringNotContainsString('secret-attempt-123', File::get($this->logFile));
    }
}
