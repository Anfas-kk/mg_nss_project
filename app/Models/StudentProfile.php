<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'roll_number',
        'college',
        'department',
        'year',
        'phone',
        'address'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
