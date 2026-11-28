<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Guest tried to book a car: explain why they landed on the login page
        if ($request->routeIs('bookings.*')) {
            session()->flash('status', 'Please sign in or create an account to book this car.');
        }

        return route('login');
    }
}
