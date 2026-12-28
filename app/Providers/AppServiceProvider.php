<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('admin', fn (User $user) => $user->isAdmin());

        $busy = fn () => response()->json(['error' => 'Too many requests. Please wait a minute and try again.'], 429);
        RateLimiter::for('slots', fn (Request $r) => Limit::perMinute(120)->by($r->ip())->response($busy));
        RateLimiter::for('book', fn (Request $r) => Limit::perMinute(30)->by($r->ip())->response($busy));
    }
}
