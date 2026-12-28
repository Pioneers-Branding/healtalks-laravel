<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    public function show()
    {
        return view('admin.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['email' => 'required|string|max:190', 'password' => 'required|string']);
        $email = strtolower(trim($data['email']));

        // attempts allowed in 15 minutes: this person, this connection, this account from anywhere
        $limits = ['login:'.sha1($email.'|'.$request->ip()) => 5, 'login-ip:'.$request->ip() => 20, 'login-acct:'.sha1($email) => 50];
        foreach ($limits as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return back()->withInput(['email' => $email])->with('error', 'Too many attempts. Please wait 15 minutes and try again.');
            }
        }

        if (! Auth::attempt(['email' => $email, 'password' => $data['password']])) {
            foreach ($limits as $key => $max) {
                RateLimiter::hit($key, 900);
            }

            return back()->withInput(['email' => $email])->with('error', 'That email and password don\'t match.');
        }

        RateLimiter::clear(array_key_first($limits));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.overview'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
