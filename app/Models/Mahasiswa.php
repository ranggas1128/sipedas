<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa'; // Nama tabel dalam database

    protected $fillable = [
        'nama', 'npm', 'jurusan',
    ];

    // Disarankan untuk menonaktifkan timestamps jika tabel tidak memiliki kolom created_at dan updated_at
    public $timestamps = false;
}
