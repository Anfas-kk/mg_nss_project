<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // ADMIN ONLY
    public function allStudents()
    {
        return User::where('role', 'student')
            ->with('college')
            ->get();
    }

    // STUDENT OWN PROFILE
    public function myProfile()
    {
        return auth()->user();
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $user->update($request->only([
            'roll_number',
            'department',
            'year',
            'phone',
            'address'
        ]));

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }
}
