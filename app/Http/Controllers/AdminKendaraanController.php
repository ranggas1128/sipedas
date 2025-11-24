<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminKendaraanController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login'); // Jika belum login, redirect ke halaman login admin
        }
        $kendaraan = Kendaraan::paginate(10);
        $users = User::all(); // Ambil semua data pengguna

        return view('admin_kendaraan', [
            'kendaraan' => $kendaraan,
            'users' => $users, // Teruskan daftar pengguna ke tampilan
        ]);
    }
    public function listCheckedInKendaraan()
{
    if (!Auth::guard('admin')->check()) {
        return redirect('/admin/login'); // Jika belum login, redirect ke halaman login admin
    }
    // Ambil kendaraan yang memiliki status 'Checked-In'
    $kendaraan = Kendaraan::where('stts', 'Checked-In')->paginate(10); // Sesuaikan dengan jumlah data per halaman yang diinginkan
    $users = User::all(); // Ambil semua data pengguna
    return view('admin_kendaraan_checkin', [
        'kendaraan' => $kendaraan,
        'users' => $users, // Teruskan daftar pengguna ke tampilan
    ]);;
}
public function editkendaraan($nopol)
{
    $kendaraan = Kendaraan::findOrFail($nopol);
    return view('admin_kendaraan_edit', ['kendaraan' => $kendaraan]);
}
public function store(Request $request)
{
    $request->validate([
        'nopol' => 'required|string|max:255|unique:kendaraan',
        'jenis' => 'required|string|max:255',
        'kepemilikan' => 'required|string|max:255',
    ]);

    // Buat instansiasi kendaraan baru
    $kendaraan = new Kendaraan();
    $kendaraan->nopol = $request->input('nopol');
    $kendaraan->jenis = $request->input('jenis');
    $kendaraan->status = 'tidak sedang dipinjam	';
    $kendaraan->kepemilikan = $request->input('kepemilikan');
    $kendaraan->save();

    return redirect()->route('admin.kendaraan')->with('success', 'Kendaraan added successfully.');
}

public function updatekendaraan(Request $request, $nopol)
{
    $request->validate([
        'nopol' => 'string|max:255',
        'jenis' => 'string|max:255',
        'kepemilikan' => 'string|max:255',
    ]);

    $kendaraan = Kendaraan::findOrFail($nopol);
    $kendaraan->nopol = $request->input('nopol');
    $kendaraan->jenis = $request->input('jenis');
    $kendaraan->kepemilikan = $request->input('kepemilikan');

    $kendaraan->save();

    return redirect()->route('admin.kendaraan')->with('success', 'kendaraan updated successfully.');
}

public function deletekendaraan($nopol)
{
    $kendaraan = Kendaraan::findOrFail($nopol);
    $kendaraan->delete();
    return redirect()->route('admin.kendaraan')->with('success', 'kendaraan deleted successfully.');
}
public function search(Request $request)
{
    $users = User::all();
    if($request->has('search')){
    // Query untuk mencari data Security berdasarkan $search
    $kendaraan = kendaraan::where('nopol', 'like', '%' . $request->search . '%')
            ->orWhere('jenis', 'like', '%' .$request->search . '%')
            ->orWhere('kepemilikan', 'like', '%' .$request->search . '%')
            ->orWhere('status', 'like', '%' .$request->search . '%')
            ->orWhere('stts', 'like', '%' .$request->search . '%')
            ->paginate(20);
    }
    else{
        $kendaraan = kendaraan::paginate(20);
        $users = User::all();
        return view('admin_kendaraan', [
            'kendaraan' => $kendaraan,
            'users' => $users, // Teruskan daftar pengguna ke tampilan
        ]);;
    }
    return view('admin_kendaraan', [
        'kendaraan' => $kendaraan,
        'users' => $users, // Teruskan daftar pengguna ke tampilan
    ]);;
   
}
}
