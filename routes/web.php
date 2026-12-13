<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

Route::get('/about-us', function () {
    return view('about-us');
});

Route::get('/contacts', function () {
    return view('contacts');
});

