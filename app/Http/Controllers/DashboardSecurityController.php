<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Riwayat;
use App\Models\Kendaraan;
use App\Models\Activities;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class DashboardSecurityController extends Controller
{
    protected $esp32Ip = 'http://18.18.18.20'; 

    public function showDashboard()
    {
        if (!Auth::guard('security')->check()) {
            return redirect()->route('security.login');
        }
        $activities = Activities::orderBy('created_at', 'desc')->take(10)->get();
        return view('dashboard_security', ['activities' => $activities]);
    }

    public function showCheckInDashboard()
    {
        if (!Auth::guard('security')->check()) {
            return redirect()->route('security.login');
        }
        $activities = Activities::orderBy('created_at', 'desc')->take(10)->get();
        return view('dashboard_security', ['activities' => $activities]);
    }

    public function showCheckOutDashboard()
    {
        if (!Auth::guard('security')->check()) {
            return redirect()->route('security.login');
        }
        $activities = Activities::orderBy('created_at', 'desc')->take(10)->get();
        return view('dashboard_security_co', ['activities' => $activities]);
    }

public function dashboardCo()
{
    if (!Auth::guard('security')->check()) {
        return redirect()->route('security.login');
    }
    $activities = Activities::orderBy('created_at', 'desc')->take(10)->get();
    return view('dashboard_security_co', ['activities' => $activities]);
}
    public function checkIn(Request $request)
    {
        try {
            $request->validate(['npm' => 'required|numeric']);

            $user = User::where('npm', $request->npm)->first();

            if ($user) {
                $kendaraan = Kendaraan::where('nopol', $user->nopol)->first();

                if ($kendaraan) {
                    $kendaraan->stts = 'Checked In';
                    $kendaraan->save();
                }

                Riwayat::create([
                    'waktu_checkin' => now(),
                    'id_security' => Auth::guard('security')->id(),
                    'npm_masuk' => $user->npm,
                    'nopol' => $user->nopol,
                    'waktu_checkout' => null
                ]);

                Activities::create([
                    'aktivitas' => 'check-in',
                    'waktu' => now(),
                    'npm_masuk' => $user->npm,
                    'npm_keluar' => null,
                    'nopol' => $user->nopol,
                ]);

                $response = Http::get($this->esp32Ip . '/open');
                if ($response->successful()) {
                    Log::info('Gate opened successfully.');
                    $response = Http::post($this->esp32Ip . '/response', ['message' => 'Check-in successful']);
                    return response()->json(['message' => 'VALID', 'data' => $user]);
                } else {
                    Log::error('Failed to open gate.');
                    $response = Http::post($this->esp32Ip . '/response', ['message' => 'Failed to open gate']);
                    return response()->json(['message' => 'ERROR', 'error' => 'Failed to open gate.']);
                }
            } else {
                return response()->json(['message' => 'INVALID']);
            }
        } catch (\Exception $e) {
            Log::error('Error in checkIn: ' . $e->getMessage());
            return response()->json(['message' => 'ERROR', 'error' => $e->getMessage()]);
        }
    }

    public function validateNPMCheckOut(Request $request)
    {
        try {
            $request->validate(['number' => 'required|numeric']);

            $user = User::where('npm', $request->number)->first();

            if (!$user) {
                return response()->json(['message' => 'INVALID'], 404);
            }

            $kendaraan = Kendaraan::where('nopol', $user->nopol)->first();

            $userData = [
                'nama' => $user->nama,
                'role' => $user->status,
                'npm' => $user->npm,
                'jurusan' => $user->jurusan,
                'nopol' => $user->nopol,
                'jenis' => $kendaraan ? $kendaraan->jenis : null,
                'stts' => $kendaraan->stts,
                'foto' => $user->foto,
            ];

            return response()->json(['message' => 'VALID', 'data' => $userData], 200);
        } catch (\Exception $e) {
            Log::error('Error in validateNPMCheckOut: ' . $e->getMessage());
            return response()->json(['message' => 'ERROR', 'error' => $e->getMessage()]);
        }
    }

    public function checkOutUser(Request $request)
    {
        try {
            $user = User::where('npm', $request->npm)->first();

            if (!$user) {
                return response()->json(['message' => 'ERROR', 'error' => 'User not found.']);
            }

            $nopol = $user->nopol;

            $riwayatCheckIn = Riwayat::where('nopol', $nopol)
                ->whereNull('waktu_checkout')
                ->orderBy('waktu_checkin', 'desc')
                ->first();

            if (!$riwayatCheckIn) {
                return response()->json(['message' => 'ERROR', 'error' => 'Belum melakukan check-in.']);
            }

            Activities::create([
                'aktivitas' => 'check-out',
                'waktu' => now(),
                'npm_masuk' => null,
                'npm_keluar' => $user->npm,
                'nopol' => $user->nopol,
            ]);

            $riwayatCheckIn->waktu_checkout = now();
            $riwayatCheckIn->npm_out = $request->npm;
            $riwayatCheckIn->save();

            $kendaraan = Kendaraan::where('nopol', $nopol)->first();
            if ($kendaraan) {
                $kendaraan->stts = 'Checked-Out';
                $kendaraan->save();
            }

            $response = Http::get($this->esp32Ip . '/open');
            if ($response->successful()) {
                $response = Http::post($this->esp32Ip . '/response', ['message' => 'Check-out berhasil']);
                return response()->json(['message' => 'VALID']);
            } else {
                Log::error('Gagal membuka gerbang.');
                $response = Http::post($this->esp32Ip . '/response', ['message' => 'Gagal membuka gerbang']);
                return response()->json(['message' => 'ERROR', 'error' => 'Gagal membuka gerbang.']);
            }
        } catch (\Exception $e) {
            Log::error('Error in checkOutUser: ' . $e->getMessage());
            return response()->json(['message' => 'ERROR', 'error' => $e->getMessage()]);
        }
    }
}
