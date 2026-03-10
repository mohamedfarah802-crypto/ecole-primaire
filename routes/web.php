<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
});

Route::get('/resultats', function () {
    return view('resultats');
});

Route::get('/contact', function () {
    return view('contact');
});
