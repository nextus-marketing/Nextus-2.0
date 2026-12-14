<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontendController;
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
})->name('contact');
Route::post('/contact', [FrontendController::class, 'submitContact'])->name('contact.submit');

Route::get('/careers', function () {
    return view('Frontend.careers');
})->name('careers');
Route::post('/careers', [FrontendController::class, 'submitCareer'])->name('careers.submit');

Route::get('/privacy-policy', function () {
    return view('Frontend.privacy-policy');
});

Route::get('/terms-and-condition', function () {
    return view('Frontend.terms-and-condition');
});


Route::get('/disclaimer', function () {
    return view('Frontend.disclaimer');
});

Route::get('/thank-you', function () {
    return view('Frontend.thankyou');
})->name('thankyou');

Route::get('/career-enquiry-received', function () {
    return view('Frontend.career-enquiry-recived');
})->name('career.received');

Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
})->name('csrf.token');

require __DIR__ . '/auth.php';
require __DIR__ . '/backend.php';
require __DIR__ . '/frontend.php';

Route::fallback(function () {
    return response()->view('Frontend.404', [], 404);
});
