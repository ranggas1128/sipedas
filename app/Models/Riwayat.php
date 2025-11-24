<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Riwayat extends Model
{
    use HasFactory;

    protected $table = 'riwayat';

    protected $fillable = [
        'waktu_checkin',
        'waktu_checkout',
        'id_security',
        'npm_masuk',
        'npm_out',
        'nopol',
    ];
    protected $primaryKey = 'id_history'; 
    public $timestamps = false;

    public function security()
    {
        return $this->belongsTo(Security::class, 'id_security');
    }
    public function kendaraan()
    {
        return $this->hasOne(Kendaraan::class, 'nopol', 'nopol');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'npm_masuk', 'npm');
    }
    
    public function userOut()
    {
        return $this->belongsTo(User::class, 'npm_out', 'npm');
    }
    public function user_masuk()
    {
        return $this->belongsTo(User::class, 'npm_masuk', 'npm');
    }

    public function user_out()
    {
        return $this->belongsTo(User::class, 'npm_out', 'npm');
    }
    

}
