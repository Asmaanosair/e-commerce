<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'customer';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Determine the root view based on the request.
     */
    public function rootView(Request $request): string
    {
        return ($request->is('admin') || $request->is('admin/*')) ? 'admin' : 'customer';
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        // Determine which guard to use based on the route
        $guard = ($request->is('admin') || $request->is('admin/*')) ? 'admin' : 'customer';

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user($guard) ? [
                    'id' => $request->user($guard)->id,
                    'name' => $request->user($guard)->name,
                    'email' => $request->user($guard)->email,
                    'roles' => method_exists($request->user($guard), 'getRoleNames')
                        ? $request->user($guard)->getRoleNames()
                        : [],
                    'permissions' => method_exists($request->user($guard), 'getAllPermissions')
                        ? $request->user($guard)->getAllPermissions()->pluck('name')
                        : [],
                ] : null,
            ],
            'locale' => app()->getLocale(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'warning' => fn () => $request->session()->get('warning'),
                'info' => fn () => $request->session()->get('info'),
            ],
        ];
    }
}
