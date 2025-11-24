<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class security extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'security';  // Specifies the table name
    protected $primaryKey = 'id_security';
    public $timestamps = false;

    protected $fillable = [
        'username', 'password', 'nama',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Additional model logic and relationships can be added here
}
