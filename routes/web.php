<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard/resident', function () {
    return view('resident');
});

Route::get('/dashboard/security', function () {
    return view('security');
});

Route::get('/dashboard/admin', function () {
    return view('admin');
});
