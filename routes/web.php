<?php

use Illuminate\Support\Facades\Route;

// Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
//     $path = public_path("storage/$folder/$filename");

//     if (!file_exists($path)) {
//         abort(404, 'Image not found.');
//     }

//     return response()->file($path, [
//         'Access-Control-Allow-Origin' => '*',
//         'Access-Control-Allow-Methods' => 'GET, OPTIONS',
//         'Access-Control-Allow-Headers' => 'Origin, Content-Type, Accept',
//     ]);
// });

// use Illuminate\Support\Facades\Route;

// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register web routes for your application. These
// | routes are loaded by the RouteServiceProvider and all of them will
// | be assigned to the "web" middleware group. Make something great!
// |
// */

Route::get('/', function () {
    return view('welcome');
});
