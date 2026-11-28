<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('Frontend.home');
});

Route::get('/about', function () {
    return view('Frontend.about');
});

Route::get('/services', function () {
    return view('Frontend.services');
});

Route::get('/contact', function () {
    return view('Frontend.contact');
});

Route::get('/careers', function () {
    return view('Frontend.careers');
});

Route::get('/privacy-policy', function () {
    return view('Frontend.privacy-policy');
});

Route::get('/terms-and-condition', function () {
    return view('Frontend.terms-and-condition');
});


Route::get('/disclaimer', function () {
    return view('Frontend.disclaimer');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/backend.php';
require __DIR__ . '/frontend.php';
