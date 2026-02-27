<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Principal extends Model
{
    protected $fillable = [
        'principal_name',
        'principal_id',
        'college_name',
        'college_id',
        'location',
        'email',
        'phone'
    ];
}
