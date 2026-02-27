<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RemovedPrincipal extends Model
{
    protected $fillable = [
        'principal_name',
        'principal_id',
        'college_name',
        'college_id',
        'email',
        'phone',
        'reason',
        'type'
    ];
}
