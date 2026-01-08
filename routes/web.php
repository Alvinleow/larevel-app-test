<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('styling.home');
});

Route::view('/styling/theme', 'styling.theme');
Route::view('/styling/layout', 'styling.layout');
Route::view('/styling/container', 'styling.container');
Route::view('/styling/text', 'styling.text');
Route::view('/styling/button', 'styling.button');
Route::view('/styling/card', 'styling.card');
Route::view('/styling/form', 'styling.form');
