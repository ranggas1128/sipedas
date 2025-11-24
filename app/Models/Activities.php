<?php
// app/Models/Activity.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activities extends Model
{
    use HasFactory;

    protected $table = 'activities'; // Nama tabel yang sesuai

    protected $fillable = [
        'aktivitas', // Jenis aktivitas (misal: check-in, check-out, dll.)
        'waktu', // Waktu aktivitas terjadi
        'npm_masuk', // Nomor Pokok Mahasiswa (NPM) terkait (jika ada)
        'npm_keluar', // Nomor Pokok Mahasiswa (NPM) terkait (jika ada)
        'nopol',
        'created_at', // Nomor polisi kendaraan terkait (jika ada)
        // Tambahkan kolom lain yang diperlukan sesuai kebutuhan
    ];
    
    public function user() {
        return $this->belongsTo(User::class, 'npm', 'npm');
    }
   
}
