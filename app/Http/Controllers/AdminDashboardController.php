<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kendaraan;
use App\Models\Mahasiswa;
use App\Models\Security;
use App\Models\Riwayat;
use App\Models\Activities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login'); 
        }
        $totalUsers = User::count();
        $totalKendaraan = Kendaraan::where('stts', 'Checked-In')->count();
        $totalSecurity = Security::count();
        $totalKarcis = Riwayat::count();
        $activities = Activities::orderBy('created_at', 'desc') 
                          ->take(10) 
                          ->get();

        return view('dashboard_admin', [
            'totalUsers' => $totalUsers,
            'totalKendaraan' => $totalKendaraan,
            'totalSecurity' => $totalSecurity,
            'totalKarcis' => $totalKarcis,
            'activities' => $activities,
        ]);
    }

    public function users()
    {
        if (!Auth::guard('admin')->check()) {
            return redirect('/admin/login'); 
        }
        $users = User::paginate(10);
        return view('admin_user', [
            'users' => $users,
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.user')->with('success', 'User deleted successfully');
    }
    public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('admin_user_edit', ['user' => $user]);
}
    public function updateUser(Request $request, $id)
{
    $request->validate([
        'nama' => 'string|max:255',
        'npm' => 'integer',
        'jurusan' => 'required|string|max:255',
        'password' => 'nullable|string|max:255',
    ]);

    $user = User::findOrFail($id);
    $user->nama = $request->nama;
    $user->npm = $request->npm;
    $user->jurusan = $request->jurusan;
    if ($request->password) {
        $user->password = Hash::make($request->password);
    }
    $user->save();

    return redirect()->route('admin.user')->with('success', 'User updated successfully.');
}
    public function storeUser(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|integer',
            'jurusan' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        // Lakukan pengecekan untuk memastikan npm belum terdaftar
        $existingUser = User::where('npm', $request->npm)->first();
        if ($existingUser) {
            return redirect()->back()->with('error', 'NPM sudah ada dalam database.');
        }

        // Simpan user baru ke database
        $user = new User();
        $user->nama = $request->nama;
        $user->npm = $request->npm;
        $user->jurusan = $request->jurusan;
        $user->status = 'mahasiswa';
        $user->password = Hash::make($request->password); // Hashing password
        $user->save();

        return redirect()->route('admin.user')->with('success', 'User berhasil ditambahkan.');
    }

    public function cekMahasiswa($npm)
    {
        $mahasiswa = Mahasiswa::where('npm', $npm)->first();
        return response()->json($mahasiswa);
    }
    public function generateAllUsers()
{
    // Ambil semua data mahasiswa
    $mahasiswas = Mahasiswa::all();

    // Loop melalui setiap entri mahasiswa
    foreach ($mahasiswas as $mahasiswa) {
        // Cek apakah npm sudah ada dalam tabel users
        $existingUser = User::where('npm', $mahasiswa->npm)->first();
        
        // Jika npm belum ada, tambahkan user baru
        if (!$existingUser) {
            $user = new User();
            $user->nama = $mahasiswa->nama;
            $user->npm = $mahasiswa->npm;
            $user->jurusan = $mahasiswa->jurusan;
            $user->status = 'mahasiswa';
            $user->password = Hash::make('upnsuksesselalu'); // Menggunakan password default
            $user->save();
        }
    }

    // Redirect kembali ke halaman admin user
    return redirect()->route('admin.user')->with('success', 'Generated all users successfully.');
}

public function usersearch(Request $request)
{
    if($request->has('search')){
    // Query untuk mencari data Security berdasarkan $search
    $users = User::where('nama', 'like', '%' . $request->search . '%')
            ->orWhere('npm', 'like', '%' .$request->search . '%')
            ->paginate(20);
    }
    else{
        $users = User::paginate(20);
        return view('admin_user', [
            'users' => $users,
        ]);
    }
    return view('admin_user', ['users'=>$users]);
   
}

    public function security()
{
    if (!Auth::guard('admin')->check()) {
        return redirect('/admin/login'); // Jika belum login, redirect ke halaman login admin
    }
    $securities = Security::paginate(20);
    return view('admin_security', [
        'securities' => $securities,
    ]);
}
public function securitysearch(Request $request)
{
    if($request->has('search')){

    // Query untuk mencari data Security berdasarkan $search
    $securities = Security::where('nama', 'like', '%' . $request->search . '%')
                     ->orWhere('username', 'like', '%' . $request->search . '%')
                     ->paginate(20);
    }
    else {
        $securities = Security::paginate(20);    
    }
    return view('admin_security', ['securities'=>$securities]);
}

public function storeSecurity(Request $request)
{
    $request->validate([
        'username' => 'required|string|max:255',
        'nama' => 'required|string|max:255',
        'password' => 'required|string|max:255',
    ]);

    $existingSecurity = Security::where('username', $request->username)->first();
    if ($existingSecurity) {
        return redirect()->back()->with('error', 'Username already exists.');
    }

    // Buat instance baru dari model Security tanpa menyertakan id_security
    $security = new Security();
    $security->username = $request->username;
    $security->nama = $request->nama;
    $security->password = Hash::make($request->password);
    $security->save();

    return redirect()->route('admin.security')->with('success', 'Security added successfully.');
}


public function editSecurity($id)
{
    $security = Security::findOrFail($id);
    return view('admin_security_edit', ['security' => $security]);
}

public function updateSecurity(Request $request, $id)
{
    $request->validate([
        'username' => 'string|max:255',
        'nama' => 'string|max:255',
        'password' => 'string|max:255',
    ]);

    $security = Security::findOrFail($id);
    $security->username = $request->input('username');
    $security->nama = $request->input('nama');
    $security->password = Hash::make($request->input('password'));
    $security->save();

    return redirect()->route('admin.security')->with('success', 'Security updated successfully.');
}

public function deleteSecurity($id)
{
    $security = Security::findOrFail($id);
    $security->delete();
    return redirect()->route('admin.security')->with('success', 'Security deleted successfully.');
}


public function kendaraan()
{
    if (!Auth::guard('admin')->check()) {
        return redirect('/admin/login'); // Jika belum login, redirect ke halaman login admin
    }
    $kendaraan = Kendaraan::paginate(20);
    return view('admin_kendaraan', [
        'kendaraan' => $kendaraan,
    ]);
}
}