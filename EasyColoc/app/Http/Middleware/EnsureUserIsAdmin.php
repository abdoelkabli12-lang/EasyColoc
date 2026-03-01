<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response|RedirectResponse
    {
        $user = $request->user();
        if (! $user || strtolower((string) $user->role) !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Admin access required.');
        }

        return $next($request);
    }
}
