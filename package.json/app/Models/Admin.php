<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guarded = ['id'];
    protected $hidden = ['password', 'remember_token'];

    // Tambahkan ini untuk memastikan field yang bisa diisi
    protected $fillable = [
        'username',
        'password',
    ];
}