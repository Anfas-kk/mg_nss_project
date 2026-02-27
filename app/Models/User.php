<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'college_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }
}
