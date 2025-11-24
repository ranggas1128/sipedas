<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    public function showRegisterOptions()
    {
        return view('register_options');
    }
    
    public function login(Request $request)
{   
    // Validate the form data
    $credentials = $request->validate([
        'npm' => 'required',
        'password' => 'required',
    ]);

    // Attempt to authenticate the user
    if (Auth::attempt($credentials)) {
        // Authentication successful, retrieve user data and store in session
        $user = Auth::user();
        session(['user' => $user]);
        
        // Redirect to dashboard or other authenticated page
        return redirect()->intended('/dashboard');
    } else {
        // Authentication failed, redirect back with error message
        return redirect()->back()->withErrors(['login' => 'Username/Password anda SALAH. Silahkan coba lagi']);
    }
}

    public function logout()
    {
        // Clear user data from session
        session()->forget('user');
        
        // Logout using Laravel's built-in method
        Auth::logout();
        
        // Redirect to login page
        return redirect('/login');
    }
}
