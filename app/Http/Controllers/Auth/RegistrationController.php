<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class RegistrationController extends Controller
{
    public function showMahasiswaRegistrationForm()
    {
        return view('auth.register_mahasiswa');
    }

    public function registerMahasiswa(Request $request)
    {
        // Validation
        $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|integer',
            'jurusan' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        // Check if NPM already exists
        $existingUser = User::where('npm', $request->npm)->first();
        if ($existingUser) {
            return redirect()->back()->withInput()->withErrors(['npm' => 'NPM sudah terdaftar. Jika ini pertama kali Anda mendaftar akun, silakan hubungi admin di admin@webparkir.mail.com menggunakan email UPN']);
        }

        // Create new user
        $user = new User();
        $user->nama = $request->nama;
        $user->npm = $request->npm;
        $user->jurusan = $request->jurusan;
        $user->password = Hash::make($request->password); // Hashing password
        
        $user->save();

        // Redirect or do something else
        return Redirect::route('login')->with('success', 'Akun Berhasil dibuat, silahkan login menggunakan data yang barusaja didaftarkan');
    }
}
