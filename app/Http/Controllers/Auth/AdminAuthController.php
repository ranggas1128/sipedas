<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login_admin');
    }

    public function login(Request $request)
    {   
        // Validate the form data
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Attempt to authenticate the admin
        if (Auth::guard('admin')->attempt($credentials)) {
            // Authentication successful, redirect to admin dashboard or other authenticated page
            return redirect()->intended('/admin/dashboard');
        } else {
            // Authentication failed, redirect back with error message
            return redirect()->back()->withErrors(['login' => 'Username/Password anda SALAH. Silahkan coba lagi']);
        }
    }
    public function logout()
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }
}
