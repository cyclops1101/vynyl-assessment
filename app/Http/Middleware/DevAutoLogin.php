<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevAutoLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Only bypass in local dev (never in prod)
        if (! app()->isLocal()) {
            return $next($request);
        }

        // Only for admin panel routes (adjust if your panel path differs)
        if (! $request->is('admin*')) {
            return $next($request);
        }

        // If already logged in, do nothing
        if (Auth::check()) {
            return $next($request);
        }

        $email = env('DEV_USER_EMAIL');

        $user = $email
            ? User::where('email', $email)->first()
            : User::orderBy('id')->first();

        if ($user) {
            Auth::login($user, remember: true);
        }

        return $next($request);
    }
}
