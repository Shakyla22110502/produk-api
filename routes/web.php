<?php

use Illuminate\Support\Facades\Route;

// Route default ke halaman welcome
Route::get('/', function () {
    return view('welcome');
});

// Tambahan halaman dashboard, about, dan contact
Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/spa', function () {
    return view('spa');
});

