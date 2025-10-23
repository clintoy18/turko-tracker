<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // If user is not authenticated, redirect to login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $authUserRole = Auth::user()->role;

        // Check if user role matches the required role
        if ($authUserRole === $role) {
            return $next($request);
        }

        // If role doesn't match, redirect to the appropriate dashboard
        switch ($authUserRole) {
            // case 'admin':
            //     return redirect()->route('dashboard'); // Admin general dashboard
            case 'lender':
                return redirect()->route('lender.dashboard'); // Lender dashboard
            case 'borrower':
                return redirect()->route('borrower.dashboard'); // Borrower dashboard
        }

        // Default fallback
        return redirect()->route('login');
    }
}
