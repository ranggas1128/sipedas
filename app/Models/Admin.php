<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin';  // Specifies the table name
    protected $primaryKey = 'admin_id';
    public $timestamps = false;

    protected $fillable = [
        'username', 'password', 'nama',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Additional model logic and relationships can be added here
}
