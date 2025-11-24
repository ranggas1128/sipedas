<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Import the Hash facade
use App\Models\Admin;

class AdminLoginController extends Controller
{
    /**
     * Show the admin login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login_admin');
    }

    /**
     * Handle an admin login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
{
    // Validate login data
    $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    // Attempt to retrieve the admin record from the database
    $admin = Admin::where('username', $request->username)->first();

    // Check if admin exists and verify the password
    if ($admin && Hash::check($request->password, $admin->password)) {
        // Authentication passed
        Auth::guard('admin')->login($admin);
        return redirect()->intended('admin/dashboard'); // Redirect to admin dashboard
    }

    // Authentication failed
    return redirect()->back()->withErrors([
        'username' => 'Invalid credentials.',
    ]);
}
}