<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraan';
    protected $primaryKey = 'nopol';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nopol',
        'jenis',
        'status',
        'kepemilikan',
        'stts',
        'driver'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'kepemilikan', 'npm');
    }
}
