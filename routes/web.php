<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ejercicio1', function () {
    return view('ejercicio1');
});

Route::get('/ejercicio2', function () {
    return view('ejercicio2');
});

Route::get('/ejercicio3', function () {
    return view('ejercicio3');
});
