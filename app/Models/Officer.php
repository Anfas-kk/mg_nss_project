<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $fillable = [
        'designation',
        'name',
        'details',
        'image'
    ];
}
