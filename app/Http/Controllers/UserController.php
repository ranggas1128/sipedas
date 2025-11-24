<?php

namespace App\Http\Controllers;
use App\Models\Mahasiswa;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Activities;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function cekMahasiswa($npm)
    {
        $mahasiswa = Mahasiswa::where('npm', $npm)->first();
        return response()->json($mahasiswa);
    }
    public function showProfile()
    {
        $user = Auth::user();
        return view('profile_user', ['user' => $user]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
    
        $request->validate([
            'nama' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Max size 2048KB (2MB)
        ]);
    
        $user->nama = $request->input('nama');
    
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }
    
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = 'foto/' . $fileName;
            $file->move(public_path('foto'), $fileName); 
    
            // Delete existing photo if it exists
            if ($user->foto && file_exists(public_path('foto/' . $user->foto))) {
                unlink(public_path('foto/' . $user->foto));
            }
    
            $user->foto = $fileName;
        }
    
        $user->save();
    
        // Refresh the session data
        session(['user' => $user]);
    
        return redirect()->route('profile')->with('success', 'Profile updated successfully');
    }
    public function getDashboard()
    {
        // Cek apakah pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login'); // Jika belum login, redirect ke halaman login
        }

        try {
            // Mendapatkan riwayat terbaru yang berkaitan dengan pengguna
            $activities = Activities::orderBy('created_at', 'desc')->take(5)->get();

            $user = Auth::user();
            $user = session('user');

            return view('dashboard', [
                'user' => $user,
                'activities' => $activities,
                
            ]);
        } catch (\Exception $e) {
            // Tangani kesalahan jika terjadi
            Log::error('Error in getDashboard: ' . $e->getMessage());
            return view('errors.custom_error_page'); 
        }
    }
    public function getRecentActivities()
    {
        $user = Auth::user();
        try {
            $activities = Activities::where('npm_masuk', $user->npm)
                                    ->orWhere('npm_keluar', $user->npm)
                                    ->orWhere('nopol', $user->nopol)
                                    ->orderBy('created_at', 'desc')
                                    ->take(5)
                                    ->get();
    
            return view('dashboard', ['activities' => $activities]);
        } catch (\Exception $e) {
            Log::error('Error in getRecentActivities: ' . $e->getMessage());
            return redirect()->back()->withErrors('Terjadi kesalahan saat mengambil data aktivitas.');
        }
    }
    

    
}
