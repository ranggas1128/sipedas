<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Riwayat;

class RiwayatController extends Controller
{
    public function listRiwayat()
    {
        if (!Auth::check()) {
            return redirect('/login'); // Jika belum login, redirect ke halaman login
        }
        
        $npm = Auth::user()->npm;
        
        // Ambil riwayat dengan relasi user_masuk dan user_out
        $riwayat = Riwayat::with(['user_masuk', 'user_out'])
            ->where('npm_masuk', $npm)
            ->orWhere('npm_out', $npm)
            ->paginate(10);

        return view('riwayat_user', compact('riwayat'));
    }
}
