<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrAccessMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // If user not logged in, let Filament's auth handle login
        if (! $user) {
            return $next($request);
        }

        // If logged in but not HR → force logout + redirect
        if ($user->admin_role !== 'hr') {
            Auth::logout();

            return redirect()
                ->route('filament.hr.auth.login')
                ->withErrors([
                    'email' => 'Unauthorized access. Only HR users can log in here.',
                ]);
        }

        // ✅ If HR user is logged in, continue to dashboard
        return $next($request);
    }
}
