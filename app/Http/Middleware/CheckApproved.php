<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        // Always let admins through
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Block unapproved regular users
        if (Auth::check() && !Auth::user()->isApproved()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->with('error', 'Your account is pending admin approval. Please wait for approval before logging in.');
        }

        return $next($request);
    }
}