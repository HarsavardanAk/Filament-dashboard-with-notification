<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DirectorAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Let Filament handle login if not authenticated yet
        if (! $user) {
            return $next($request);
        }

        // If logged in but not Director → logout + redirect
        if ($user->admin_role !== 'director') {
            Auth::logout();

            return redirect()
                ->route('filament.director.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. Only Directors can log in here.',
                ]);
        }

        // ✅ If Director, allow access
        return $next($request);
    }
}
