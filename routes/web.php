<?php

use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPageController::class)->name('landing');

// Placeholder for Login route until Auth module is implemented
Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');
