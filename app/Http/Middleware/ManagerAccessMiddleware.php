<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Let Filament handle login if not authenticated yet
        if (! $user) {
            return $next($request);
        }

        // If logged in but not Manager → logout + redirect
        if ($user->admin_role !== 'manager') {
            Auth::logout();

            return redirect()
                ->route('filament.manager.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. Only Managers can log in here.',
                ]);
        }

        // ✅ If Manager, allow access
        return $next($request);
    }
}
