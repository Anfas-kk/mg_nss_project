<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Officer;

class OfficerController extends Controller
{
    // Get all officers
    public function index()
    {
        return response()->json(
            Officer::all()->map(function ($officer) {
                $officer->image_url = $officer->image
                    ? asset($officer->image)   // changed here
                    : null;
                return $officer;
            })
        );
    }

    // Update officer
    public function update(Request $request, $designation)
    {
        $officer = Officer::where('designation', $designation)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // Save image to public/uploads/officers
        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $fileName = strtolower(str_replace(' ', '_', $designation))
                        . '.' . $file->getClientOriginalExtension();

            // Make sure folder exists
            $destinationPath = public_path('uploads/officers');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);

            $officer->image = 'uploads/officers/' . $fileName;
        }

        $officer->name = $request->name;
        $officer->details = $request->details;
        $officer->save();

        return response()->json([
            'message' => 'Officer updated successfully'
        ]);
    }
}