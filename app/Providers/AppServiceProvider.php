<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::define('schedules', fn ($u) => $u->active && in_array($u->role, ['admin', 'maker']));
        Gate::define('admin', fn ($u) => $u->active && $u->role === 'admin');
        Gate::define('audit', fn ($u) => $u->active && in_array($u->role, ['admin', 'approver']));
        RateLimiter::for('login', fn (Request $r) => [Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip()), Limit::perMinute(30)->by($r->ip())]);
    }
}
