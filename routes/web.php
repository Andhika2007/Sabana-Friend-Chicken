<?php

use Illuminate\Support\Facades\Route;

// halamam home
Route::get('/', function () {
    return view('home');
});

// Halaman Dashboard 
Route::get('/dashboard', function () {
    return view('dashboard');
});