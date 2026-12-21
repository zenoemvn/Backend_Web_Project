<?php

namespace App\Providers;

use App\Support\SecurityLog;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        // Register custom Admin middleware
        Route::middleware('admin', \App\Http\Middleware\Admin::class);

        // Security event logging (V8)
        Event::listen(Login::class, fn (Login $e) => SecurityLog::record('Login succeeded', ['user_id' => $e->user->id]));
        Event::listen(Logout::class, fn (Logout $e) => SecurityLog::record('Logout', ['user_id' => $e->user?->id]));
        Event::listen(Failed::class, fn (Failed $e) => SecurityLog::record('Login failed', ['email' => $e->credentials['email'] ?? null], 'warning'));
        Event::listen(Lockout::class, fn (Lockout $e) => SecurityLog::record('Login locked out', ['email' => $e->request->input('email')], 'warning'));
    }
}
