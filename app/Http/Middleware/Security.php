<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Security
{
    public function handle(Request $r, Closure $next)
    {
        $r->attributes->set('request_id', (string) Str::uuid());
        if (Auth::check() && (! Auth::user()->active || time() - (int) $r->session()->get('last_activity', time()) > 1800)) {
            Auth::logout();
            $r->session()->invalidate();
            $r->session()->regenerateToken();

            return redirect('/login');
        }
        if (Auth::check()) {
            $r->session()->put('last_activity', time());
        }
        $response = $next($r);
        $response->headers->set('X-Request-ID', $r->attributes->get('request_id'));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'same-origin');
        $response->headers->set('Content-Security-Policy', "default-src 'self'; style-src 'self' 'unsafe-inline' https://googleapis.com; font-src 'self' https://gstatic.com; script-src 'self' 'unsafe-inline'; img-src 'self' data:;");
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }
}
