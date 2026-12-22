<?php

namespace App\Http\Controllers;

use App\Domain\Audit\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($d + ['active' => true])) {
            Audit::record('login.failed', 'session');
            throw ValidationException::withMessages(['email' => 'The sign-in details are incorrect or the account is inactive.']);
        }$r->session()->regenerate();
        Audit::record('login.success', 'user', Auth::id());

        return redirect('/');

        }

    public function logout(Request $r)
    {
        Audit::record('logout', 'user', Auth::id());
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}
