<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Homepage');
});

Route::get('/pagina1', function () {
    return view('Pagina1');
});

Route::get('/pagina2', function () {
    return view('Pagina2');
});