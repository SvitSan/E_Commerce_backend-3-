<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Allow only admin users to continue.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $request->expectsJson()
                ? response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated.',
                ], 401)
                : redirect()->route('login');
        }

        $allowedAdminEmails = ['vakhim@pnc.org', 'admin@pnc.org'];

        if (! $user->isAdmin() || ! in_array($user->email, $allowedAdminEmails)) {
            return $request->expectsJson()
                ? response()->json([
                    'success' => false,
                    'message' => 'Admin access required.',
                ], 403)
                : abort(403, 'Admin access required.');
        }

        return $next($request);
    }
}
