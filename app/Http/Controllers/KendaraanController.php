<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kendaraan;

use App\Models\User;

class KendaraanController extends Controller
{
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/login'); // Jika belum login, redirect ke halaman login
        }
        return view('add_kendaraan');
    }

    public function listKendaraan(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login'); // Jika belum login, redirect ke halaman login
        }
        $search = $request->input('search');
        $user = Auth::user();
        $query = Kendaraan::where('kepemilikan', $user->npm)
                            ->orWhere('driver', $user->npm); 
    
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nopol', 'LIKE', "%$search%")
                  ->orWhere('jenis', 'LIKE', "%$search%");
            });
        }
    
        // Paginate the query result
        $kendaraan = $query->paginate(10);
    
        $userNopol = $user->nopol;
    
        return view('list_kendaraan', compact('kendaraan', 'userNopol'));
    }
    

public function store(Request $request)
{
    $request->validate([
        'nopol' => 'required|string|max:255|unique:kendaraan,nopol',
        'merk' => 'required|string',
        'model' => 'required|string',
        'warna' => 'required|string',
    ]);

    $jenis = $request->merk . ' ' . $request->model . ' ' . $request->warna;

    $user = Auth::user();

    // Save the new kendaraan
    $kendaraan = new Kendaraan();
    $kendaraan->nopol = $request->input('nopol');
    $kendaraan->jenis = $jenis;
    $kendaraan->status = 'tidak sedang dipinjam';
    $kendaraan->kepemilikan = $user->npm;
    $kendaraan->save();

    return redirect()->route('kendaraan.add')->with('success', 'Kendaraan added successfully');
}


    public function updateNopol(Request $request)
    {
        $user = Auth::user();
        $user->nopol = $request->input('nopol');
        $user->save();

        return response()->json(['success' => true]);
    }

    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login'); // Jika belum login, redirect ke halaman login
        }
        // Get the current user
        $user = Auth::user();

        // Initialize query
        $query = Kendaraan::where('kepemilikan', $user->npm);

        // Check for search input
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('nopol', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%");
            });
        }

        // Paginate results
        $kendaraan = $query->paginate(5);

        // Pass the fetched kendaraan to the view
        return view('list_kendaraan', ['kendaraan' => $kendaraan]);
    }
    public function showFormPinjam()
{
    $user = Auth::user();
    $kendaraan = Kendaraan::where('kepemilikan', $user->npm)->get();
    $userNopol = $user->nopol; // Get the user's nopol
    $npm_peminjam = request()->input('npm_peminjam');
    $peminjam = null; // Define $peminjam variable
    if ($npm_peminjam) {
        $peminjam = User::where('npm',  $npm_peminjam)->first();
    }

    return view('form_pinjam', compact('kendaraan', 'userNopol', 'peminjam'));
}

    

public function submitFormPinjam(Request $request)
{
    $request->validate([
        'nopol' => 'required|string|max:255',
        'npm_peminjam' => 'required|numeric|exists:user,npm', 
    ]);

    $user = Auth::user();
    $nopol = $request->input('nopol');
    $npm_peminjam = $request->input('npm_peminjam');
    $peminjam = User::where('npm', $npm_peminjam)->first();

    if ($peminjam) {
        // Set the value of nopol of logged-in user as NULL
        $user->nopol = null;
        $user->save();

        // Update the nopol of the user inputted their NPM
        $peminjam->nopol = $nopol;
        $peminjam->save();

        // Update the kendaraan status
        $kendaraan = Kendaraan::where('nopol', $nopol)->first();
        if ($kendaraan) {
            $kendaraan->status = 'sedang dipinjam';
            $kendaraan->driver = $npm_peminjam;
            $kendaraan->save();
        }

        return redirect()->route('form_pinjam')->with('success', "Kendaraan berhasil dipinjamkan ke {$peminjam->nama}");
    }

    // If NPM peminjam is not found, show error alert
    return redirect()->route('form_pinjam')->with('error', 'NPM peminjam tidak ditemukan.');
}

    public function showFormAmbil()
{
    $user = Auth::user();
    $kendaraan = Kendaraan::where('kepemilikan', $user->npm)
        ->where('status', 'sedang dipinjam')
        ->get();
    $userNpm = $user->npm;

    $namaPeminjam = null;
    $selectedNpmPeminjam = request()->input('npm_peminjam');
    if ($selectedNpmPeminjam) {
        $namaPeminjam = User::where('npm', $selectedNpmPeminjam)->value('nama');
    }
    return view('form_ambil', compact('kendaraan', 'userNpm', 'namaPeminjam'));
}
    public function submitFormAmbil(Request $request)
    {
        $request->validate([
            'nopol' => 'required|string|max:255',
        ]);
    
        $user = Auth::user();
        $nopol = $request->input('nopol');
    
        $kendaraan = Kendaraan::where('nopol', $nopol)->first();
    
        if ($kendaraan) {
            $kendaraan->status = 'tidak sedang dipinjam';
            $kendaraan->driver = null;
            $kendaraan->save();
    
            $peminjam = User::where('nopol', $nopol)->first();
    
            if ($peminjam) {
                $npmPeminjam = $peminjam->npm;
                $namaPeminjam = $peminjam->nama; 
                $peminjam->nopol = '-';
                $peminjam->save();
            } else {
                $npmPeminjam = '';
                $namaPeminjam = '';
            }
    
            return redirect()->route('form.ambil')->with([
                'success' => 'Kendaraan berhasil diambil dan status berhasil diperbarui',
                'npmPeminjam' => $npmPeminjam,
                'namaPeminjam' => $namaPeminjam
            ]);
        } else {
            return redirect()->route('form_ambil')->with('error', 'Kendaraan tidak ditemukan');
        }
    }
    

    public function fetchNpm(Request $request) {
        $nopol = $request->input('nopol');
        $user = User::where('nopol', $nopol)->first();
        if ($user) {
            return response()->json(['npm' => $user->npm]);
        }
        return response()->json(['npm' => '']);
    }
    
    public function delete(Request $request)
{
    // Ambil data nopol yang dikirim dari request
    $nopol = $request->nopol;

    // Hapus kendaraan dengan nopol yang sesuai
    // Misalnya:
    Kendaraan::where('nopol', $nopol)->delete();

    // Respon berhasil
    return response()->json(['message' => 'Kendaraan berhasil dihapus']);
}

public function fetchNamaPeminjam(Request $request)
{
    $npm = $request->input('npm');
    $user = User::where('npm', $npm)->first();
    if ($user) {
        return response()->json(['nama' => $user->nama]);
    }
    return response()->json(['nama' => '']);
}

}
