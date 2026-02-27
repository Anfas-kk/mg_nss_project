<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrincipalRequest extends Model
{
    protected $fillable = [
        'principal_name',
        'principal_id',
        'college_name',
        'college_id',
        'location',
        'phone',
        'email',
        'password',
        'status',
        'rejection_reason'
    ];
}