<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
| Halaman yang bisa diakses tanpa login.
*/

// Halaman Home
Route::view('/', 'home')->name('home');

// Halaman Menu - Data dari MySQL
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu');


/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
| Hanya dapat diakses pengguna yang belum login.
*/

Route::middleware('guest')->group(function () {

    // Halaman Login
    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    // Proses Login
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    // Proses Login
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

    // Halaman Registrasi Staff
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    // Proses Registrasi Staff
    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');

});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
| Hanya dapat diakses pengguna yang sudah login.
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

});
