<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome_page');
});

Route::get('/even-numbers', function () {
    return view('even_numbers');
});

Route::get('/prime-numbers', function () {
    return view('prime_numbers');
});

Route::get('/multiplication-table', function () {
    return view('multiplication_table');
});

// preserve legacy lab2 route
Route::get('/lab2', fn() => view('lab2'));