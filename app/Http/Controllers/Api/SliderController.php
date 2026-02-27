<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    public function getImages()
    {
        $images = [];

        for ($i = 1; $i <= 4; $i++) {
            $images[] = asset("uploads/slider/{$i}.jpg");
        }

        return response()->json($images);
    }

    public function updateImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image'
        ]);

        if ($id < 1 || $id > 4) {
            return response()->json(['error' => 'Invalid slider ID'], 400);
        }

        $path = public_path("uploads/slider/{$id}.jpg");

        $request->file('image')->move(
            public_path("uploads/slider"),
            "{$id}.jpg"
        );

        return response()->json([
            'message' => 'Slider image updated successfully'
        ]);
    }
}
