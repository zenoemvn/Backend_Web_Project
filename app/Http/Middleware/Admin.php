<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Allow the request only for authenticated users with usertype "admin".
     * Every other request is refused with 403 and logged.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->usertype !== 'admin') {
            Log::warning('Admin access denied', [
                'user_id' => $user?->id,
                'ip' => $request->ip(),
                'method' => $request->method(),
                'path' => $request->path(),
            ]);

            abort(403);
        }

        return $next($request);
    }
}
