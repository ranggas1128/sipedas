<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SecurityAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login_security');
    }

    public function login(Request $request)
    {
        // Validate the form data
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Attempt to authenticate the security user
        if (Auth::guard('security')->attempt($credentials)) {
            // Authentication successful, redirect to security dashboard or other authenticated page
            return redirect()->intended('/security/dashboard');
        } else {
            // Authentication failed, redirect back with error message
            return redirect()->back()->withErrors(['login' => 'Username/Password anda SALAH. Silahkan coba lagi']);
        }
    }
}
