<?php

// use Illuminate\Support\Facades\Route;

// Route::get('/{any}', function () {
//     return view('index');
// })->where('any', '.*');

// Route::get('/{any}', function () {
//     return file_get_contents(public_path('index.html'));
// })->where('any', '.*');


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Laravel Web Routes Working'
    ]);
});

