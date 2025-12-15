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
        if (! $request->expectsJson()) {
            // Check which guard is being used and redirect accordingly
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }

            // Default redirect - return null if no customer login route exists
            if (\Illuminate\Support\Facades\Route::has('customer.login')) {
                return route('customer.login');
            }
        }

        return null;
    }
}
