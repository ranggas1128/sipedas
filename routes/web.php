<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminKarcisController;
use App\Http\Controllers\AdminKendaraanController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\DashboardSecurityController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\GuestRegistrationController;
use App\Http\Controllers\Auth\SecurityAuthController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Auth;

// Home route
Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [UserController::class, 'getDashboard'])->name('dashboard');


// User routes

Route::get('/user/status', [UserController::class, 'getStatus'])->name('user.status');
Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
Route::get('/list-riwayat', [RiwayatController::class, 'listRiwayat'])->name('list.riwayat');


// Kendaraan routes
Route::get('/kendaraan/add', [KendaraanController::class, 'create'])->name('kendaraan.add');
Route::post('/kendaraan/add', [KendaraanController::class, 'store'])->name('kendaraan.store');
Route::get('/list-kendaraan', [KendaraanController::class, 'index'])->name('list.kendaraan');
Route::get('/list-kendaraan/search', [KendaraanController::class, 'search'])->name('kendaraan.search');
Route::post('/update-nopol', [KendaraanController::class, 'updateNopol'])->name('update.nopol');
Route::get('/list-kendaraan', [KendaraanController::class, 'listKendaraan'])->name('list.kendaraan');
Route::post('/delete/kendaraan',[KendaraanController::class, 'delete'])->name('delete.kendaraan');
Route::get('/form_pinjam', [KendaraanController::class, 'showFormPinjam'])->name('form_pinjam');
Route::post('/form_pinjam', [KendaraanController::class, 'submitFormPinjam'])->name('submit.form_pinjam');
Route::get('/cek-mahasiswa-user/{npm}', [UserController::class, 'cekMahasiswa']);
Route::post('/fetch-nama-peminjam', [KendaraanController::class, 'fetchNamaPeminjam']);
Route::get('/form_pengembalian', [KendaraanController::class, 'showFormAmbil'])->name('form_pengembalian');
Route::post('/submit_form_pengembalian', [KendaraanController::class, 'submitFormAmbil'])->name('submit.form_pengembalian');
Route::get('/fetch-npm', [KendaraanController::class, 'fetchNpm'])->name('fetch.npm');
Route::get('/form_ambil', [KendaraanController::class, 'showFormAmbil'])->name('form.ambil');

// Logout route
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
// Dashboard route for admin
Route::get('/admin/dashboard', function () {
    if (!Auth::guard('admin')->check()) {
        return redirect()->route('admin.login');
    }
    $adminName = Auth::guard('admin')->user()->nama;
    return view('dashboard_admin', ['adminName' => $adminName]);
})->name('admin.dashboard');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
// Routes for User Management
Route::get('/admin/user', [AdminDashboardController::class, 'users'])->name('admin.user');
Route::post('/admin/user/store', [AdminDashboardController::class, 'storeUser'])->name('admin.user.store');
Route::get('/cek-mahasiswa/{npm}', [AdminDashboardController::class, 'cekMahasiswa']);
Route::post('/admin/user/generate-all', [AdminDashboardController::class, 'generateAllUsers'])->name('admin.user.generate-all');
Route::delete('/admin/user/delete/{id}', [AdminDashboardController::class, 'deleteUser'])->name('admin.user.delete');
Route::get('/admin/user/edit/id={id}', [AdminDashboardController::class, 'editUser'])->name('admin.user.edit');
Route::put('/admin/user/edit/{id}', [AdminDashboardController::class, 'updateUser'])->name('admin.user.update');
Route::get('/admin/user/search', [AdminDashboardController::class, 'usersearch']);
// Routes for Security Management
Route::get('/admin/security', [AdminDashboardController::class, 'security'])->name('admin.security');
Route::post('/admin/security/store', [AdminDashboardController::class, 'storeSecurity'])->name('admin.security.store');
Route::get('/admin/security/search', [AdminDashboardController::class, 'securitysearch']);
Route::delete('/admin/security/delete/{id}', [AdminDashboardController::class, 'deleteSecurity'])->name('admin.security.delete');
Route::get('/admin/user/security/id={id}', [AdminDashboardController::class, 'editSecurity'])->name('admin.security.edit');
Route::put('/admin/security/edit/{id}', [AdminDashboardController::class, 'updateSecurity'])->name('admin.security.update');
// Routes for Kendaraan Management
Route::get('/admin/kendaraan', [AdminKendaraanController::class, 'index'])->name('admin.kendaraan');
Route::post('/admin/kendaraan', [AdminKendaraanController::class, 'store'])->name('admin.kendaraan.store'); 
Route::get('/admin/kendaraan/checkin', [AdminKendaraanController::class, 'listCheckedInKendaraan'])->name('admin.kendaraan.checkin');
Route::delete('/admin/kendaraan/delete/{nopol}', [AdminKendaraanController::class, 'deletekendaraan'])->name('admin.kendaraan.delete');
Route::get('/admin/user/kendaraan/nopol={nopol}', [AdminKendaraanController::class, 'editkendaraan'])->name('admin.kendaraan.edit');
Route::put('/admin/kendaraan/edit/{nopol}', [AdminKendaraanController::class, 'updatekendaraan'])->name('admin.kendaraan.update');
Route::get('/admin/kendaraan/search', [AdminKendaraanController::class, 'search']);


// Routes for Karcis Management
Route::get('/admin/karcis', [AdminKarcisController::class, 'index'])->name('admin.karcis');
Route::get('/admin/karcis/search', [AdminKarcisController::class, 'search']);
// Admin login routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Security routes
Route::get('/security/dashboard', [DashboardSecurityController::class, 'showDashboard'])->name('security.dashboard');

Route::get('/security/dashboard/checkin', [DashboardSecurityController::class, 'showCheckInDashboard'])->name('dashboard_security_checkin');

Route::get('/security/dashboard/checkout', [DashboardSecurityController::class, 'showCheckOutDashboard'])->name('dashboard_security_checkout');


Route::post('/validate-npm', [DashboardSecurityController::class, 'checkIn'])->name('security.checkin');
Route::post('/check-npm', [DashboardSecurityController::class, 'validateNPMCheckOut'])->name('check-npm');
Route::post('/validate-out', [DashboardSecurityController::class, 'checkOutUser'])->name('validate-out');
Route::get('/security/dashboard-co', [DashboardSecurityController::class, 'dashboardCo'])->name('security.dashboard.co');

Route::post('/security/logout', function () {
    Auth::guard('security')->logout();
    return redirect('/security/login');
})->name('security.logout');

Route::get('/security/login', [SecurityAuthController::class, 'showLoginForm'])->name('security.login');
Route::post('/security/login', [SecurityAuthController::class, 'login']);

// Barcode routes
Route::get('/generate-barcode', [BarcodeController::class, 'generate'])->name('generate.barcode');
Route::post('/generate-barcode', [BarcodeController::class, 'generate']);

// Register Guest routes
Route::get('/register/guest', [GuestRegistrationController::class, 'showForm'])->name('register.guest.form');
Route::post('/register/guest', [GuestRegistrationController::class, 'register'])->name('register.guest');

// Registration routes
Route::get('/register/options', [AuthController::class, 'showRegisterOptions'])->name('register.options');
Route::get('/register/mahasiswa', [RegistrationController::class, 'showMahasiswaRegistrationForm'])->name('register.mahasiswa');
Route::post('/register/mahasiswa', [RegistrationController::class, 'registerMahasiswa'])->name('register.mahasiswa.post');



// Route untuk halaman dashboard Check In
Route::get('/security/dashboard/checkin', [DashboardSecurityController::class, 'showCheckInDashboard'])->name('dashboard_security');
// Route untuk halaman dashboard Check Out
Route::get('/security/dashboard/checkout', [DashboardSecurityController::class, 'showCheckOutDashboard'])->name('dashboard_security_co');

// Login routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');





// Palang routes
Route::get('/api/check-gate-status', [GateController::class, 'checkGateStatus']);
Route::get('/api/check-gate-status', [DashboardSecurityController::class, 'checkGateStatus']);