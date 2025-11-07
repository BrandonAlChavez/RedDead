<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/animales', function () {
    return view('animales');
})->name('animales');


Route::get('/misiones', function () {
    return view('misiones');
})->name('misiones');