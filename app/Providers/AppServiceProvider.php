<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        RateLimiter::for('kampus-login', fn (Request $request) => Limit::perMinute(config('kampus.throttle.login'))->by($request->ip()));
        RateLimiter::for('kampus-checkout', fn (Request $request) => Limit::perMinute(config('kampus.throttle.checkout'))->by($request->user()?->id ?: $request->ip()));
    }
}
