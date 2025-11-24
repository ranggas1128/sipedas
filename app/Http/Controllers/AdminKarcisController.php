<?php

namespace App\Http\Controllers;

use App\Models\Riwayat;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminKarcisController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login'); // Redirect to admin login page if not logged in
        }
        
        // Load riwayat with relations
        $riwayats = Riwayat::with('security', 'user', 'userOut', 'kendaraan')->paginate(10);
        
        return view('admin_karcis', compact('riwayats'));
    }
    

    public function search(Request $request)
    {
        if ($request->has('search')) {
            $search = $request->search;

            // Query untuk mencari data berdasarkan $search
            $riwayats = Riwayat::where('nopol', 'like', '%' . $search . '%')
                ->orWhere('npm_masuk', 'like', '%' . $search . '%')
                ->orWhere('npm_out', 'like', '%' . $search . '%')
                ->orWhere('waktu_checkin', 'like', '%' . $search . '%')
                ->orWhere('waktu_checkout', 'like', '%' . $search . '%')
                ->orWhere('id_history', 'like', '%' . $search . '%')
                ->orWhere('id_security', 'like', '%' . $search . '%')
                ->orWhereHas('user', function($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->orWhereHas('userOut', function($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })
                ->paginate(10);
        } else {
            $riwayats = Riwayat::paginate(10);
        }

        return view('admin_karcis', ['riwayats' => $riwayats]);
    }
}
