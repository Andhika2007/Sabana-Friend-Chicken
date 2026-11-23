
<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IngredientController;

// HALAMAN YANG BELUM LOGIN
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.authenticate');

});

// HALAMAN YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // REGISTER STAFF
    Route::get('/register', [AuthController::class, 'register'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'store'])
        ->name('register.store');

    // CRUD BAHAN BAKU
    // Masukkan route ingredients yang sudah dibuat sebelumnya di sini.

});
=======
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
>>>>>>> ec3bc61fee61ea1cdbce8a691343186257f38a42
