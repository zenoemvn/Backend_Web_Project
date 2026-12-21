<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

/**
 * Writes security-relevant events to the dedicated "security" log channel (V8).
 * Never pass passwords, tokens or message content in $context.
 */
class SecurityLog
{
    public static function record(string $event, array $context = [], string $level = 'info'): void
    {
        $request = request();

        Log::channel('security')->log($level, $event, $context + [
            'actor_id' => $request->user()?->id,
            'ip' => $request->ip(),
        ]);
    }
}
