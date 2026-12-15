<?php

namespace App\Http\Middleware;

use App\Support\Panel;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'brand' => config('kampus.brand'),
            'panel' => Panel::current($request),
            'flash' => [
                'status' => $request->session()->get('status'),
            ],
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role,
                    'nim' => $user->nim,
                ] : null,
            ],
            'urls' => [
                'public' => Panel::url(Panel::PUBLIC),
                'admin' => Panel::url(Panel::ADMIN),
            ],
        ];
    }
}
