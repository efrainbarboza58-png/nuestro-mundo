<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/menu', function () {
    return view('menu');
});

Route::get('/historia', function () {
    return view('historia');
});

Route::get('/amor', function () {
    return view('amor');
});

Route::get('/razones', function () {
    return view('razones');
});

Route::get('/infinito', function () {
    return view('infinito');
});

Route::view('/tiempo', 'tiempo');

Route::view('/triste', 'triste');

Route::view('/galeria', 'galeria');

Route::view('/musica', 'musica');

Route::view('/sorpresa', 'sorpresa');