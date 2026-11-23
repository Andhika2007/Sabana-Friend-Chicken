
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

// Halaman Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Menu - Data dari MySQL
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');

// Halaman Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
